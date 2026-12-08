<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Statuts pour lesquels le stock de la commande est réservé.
     *
     * @var list<string>
     */
    private const STATUTS_RESERVES = [
        Order::STATUT_EN_ATTENTE,
        Order::STATUT_PAYEE,
        Order::STATUT_CONFIRMEE,
    ];

    /**
     * Crée une commande, réserve le stock et ses lignes à partir du panier validé.
     *
     * @param  array{nom: string, telephone: string, ville: string, adresse: string}  $client
     * @param  list<array{product_id: int, quantite: int}>  $articles
     */
    public function creer(int $utilisateurId, array $client, string $paiement, array $articles, ?string $codePromo = null): Order
    {
        return DB::transaction(function () use ($utilisateurId, $client, $paiement, $articles, $codePromo): Order {
            $quantites = [];

            foreach ($articles as $article) {
                $identifiant = (int) $article['product_id'];
                $quantite = (int) $article['quantite'];

                if ($quantite < 1) {
                    throw ValidationException::withMessages([
                        'articles' => 'La quantité doit être supérieure à zéro.',
                    ]);
                }

                $quantites[$identifiant] = ($quantites[$identifiant] ?? 0) + $quantite;
            }

            $produits = Product::query()
                ->whereIn('id', array_keys($quantites))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lignes = [];
            $total = 0;

            foreach ($quantites as $identifiant => $quantite) {
                $produit = $produits->get($identifiant);

                if ($produit === null) {
                    throw ValidationException::withMessages([
                        'articles' => "Un des produits sélectionnés n'existe plus.",
                    ]);
                }

                if ($produit->stock < $quantite) {
                    throw ValidationException::withMessages([
                        'articles' => "Stock insuffisant pour « {$produit->nom} ».",
                    ]);
                }

                $prixUnitaire = $produit->prixEffectif();

                $lignes[] = [
                    'product_id' => $produit->id,
                    'nom' => $produit->nom,
                    'prix' => $prixUnitaire,
                    'quantite' => $quantite,
                ];

                $total += $prixUnitaire * $quantite;
            }

            $sousTotal = $total;
            $promotion = Promotion::trouverActif($codePromo);
            $remise = $promotion?->remisePour($sousTotal) ?? 0;
            $fraisLivraison = $this->fraisLivraison($client['ville'], $sousTotal);

            $commande = Order::create([
                'user_id' => $utilisateurId,
                'numero' => $this->genererNumero(),
                'nom_client' => $client['nom'],
                'telephone' => $client['telephone'],
                'ville' => $client['ville'],
                'adresse' => $client['adresse'],
                'paiement' => $paiement,
                'statut' => Order::STATUT_EN_ATTENTE,
                'stock_reserve' => false,
                'sous_total' => $sousTotal,
                'remise' => $remise,
                'frais_livraison' => $fraisLivraison,
                'code_promo' => $promotion?->code,
                'total' => max(0, $sousTotal - $remise) + $fraisLivraison,
                'devise' => 'FCFA',
            ]);

            $commande->items()->createMany($lignes);
            $this->reserverStock($commande);

            return $commande->load('items');
        });
    }

    /**
     * Confirme une commande payée en ligne sans toucher une seconde fois au stock.
     *
     * @param  array<string, mixed>  $payload
     */
    public function confirmerPaiement(Order $commande, ?string $reference = null, array $payload = []): Order
    {
        return DB::transaction(function () use ($commande, $reference, $payload): Order {
            $commande = Order::query()->whereKey($commande->getKey())->lockForUpdate()->firstOrFail();

            if (in_array($commande->statut, [Order::STATUT_PAYEE, Order::STATUT_CONFIRMEE], true)) {
                return $commande->load('items');
            }

            $this->reserverStock($commande);

            $commande->update([
                'statut' => Order::STATUT_PAYEE,
                'reference_paiement' => $reference,
                'payload' => $payload === [] ? $commande->payload : $payload,
            ]);

            return $commande->load('items');
        });
    }

    /**
     * Confirme une commande payée à la livraison sans toucher une seconde fois au stock.
     */
    public function confirmerALaLivraison(Order $commande): Order
    {
        return DB::transaction(function () use ($commande): Order {
            $commande = Order::query()->whereKey($commande->getKey())->lockForUpdate()->firstOrFail();

            if ($commande->statut !== Order::STATUT_EN_ATTENTE) {
                return $commande->load('items');
            }

            $this->reserverStock($commande);

            $commande->update(['statut' => Order::STATUT_CONFIRMEE]);

            return $commande->load('items');
        });
    }

    /**
     * Annule une commande et libère le stock réservé.
     *
     * @param  array<string, mixed>  $payload
     */
    public function annuler(Order $commande, ?string $reference = null, array $payload = []): Order
    {
        return DB::transaction(function () use ($commande, $reference, $payload): Order {
            $commande = Order::query()->whereKey($commande->getKey())->lockForUpdate()->firstOrFail();

            if ($commande->statut === Order::STATUT_ANNULEE && ! $commande->stock_reserve) {
                return $commande->load('items');
            }

            $this->restaurerStock($commande);

            $commande->update([
                'statut' => Order::STATUT_ANNULEE,
                'reference_paiement' => $reference,
                'payload' => $payload === [] ? $commande->payload : $payload,
            ]);

            return $commande->load('items');
        });
    }

    /**
     * Change manuellement le statut d'une commande depuis l'espace admin,
     * en réservant ou libérant le stock selon le nouveau statut.
     */
    public function changerStatut(Order $commande, string $statut): Order
    {
        return DB::transaction(function () use ($commande, $statut): Order {
            $commande = Order::query()->whereKey($commande->getKey())->lockForUpdate()->firstOrFail();

            $stockDoitEtreReserve = in_array($statut, self::STATUTS_RESERVES, true);

            if ($stockDoitEtreReserve) {
                $this->reserverStock($commande);
            } else {
                $this->restaurerStock($commande);
            }

            $commande->update(['statut' => $statut]);

            return $commande->load('items');
        });
    }

    /**
     * Réserve le stock de façon atomique et refuse la commande si un produit manque.
     */
    private function reserverStock(Order $commande): void
    {
        if ($commande->stock_reserve) {
            return;
        }

        foreach ($commande->items->groupBy('product_id') as $identifiant => $lignes) {
            if ($identifiant === null || $identifiant === '') {
                continue;
            }

            $quantite = (int) $lignes->sum('quantite');

            if ($quantite < 1) {
                continue;
            }

            $produit = Product::query()->whereKey($identifiant)->first();

            if ($produit === null) {
                throw ValidationException::withMessages([
                    'articles' => "Un des produits sélectionnés n'existe plus.",
                ]);
            }

            $misAJour = Product::query()
                ->whereKey($identifiant)
                ->where('stock', '>=', $quantite)
                ->decrement('stock', $quantite);

            if ($misAJour !== 1) {
                throw ValidationException::withMessages([
                    'articles' => "Stock insuffisant pour « {$produit->nom} ».",
                ]);
            }
        }

        $commande->update(['stock_reserve' => true]);
    }

    /**
     * Libère le stock réservé, une seule fois.
     */
    private function restaurerStock(Order $commande): void
    {
        if (! $commande->stock_reserve) {
            return;
        }

        foreach ($commande->items->groupBy('product_id') as $identifiant => $lignes) {
            if ($identifiant === null || $identifiant === '') {
                continue;
            }

            $quantite = (int) $lignes->sum('quantite');

            if ($quantite < 1) {
                continue;
            }

            Product::query()->whereKey($identifiant)->increment('stock', $quantite);
        }

        $commande->update(['stock_reserve' => false]);
    }

    /**
     * Frais de livraison selon la ville, offerts au-delà du seuil configuré.
     */
    private function fraisLivraison(string $ville, int $sousTotal): int
    {
        $seuil = (int) config('boutique.livraison_offerte_seuil', 150000);

        if ($sousTotal >= $seuil) {
            return 0;
        }

        $tarifs = config('boutique.frais_livraison', []);
        $normalisee = mb_strtolower(trim($ville));

        foreach ($tarifs as $nom => $montant) {
            if (mb_strtolower($nom) === $normalisee) {
                return (int) $montant;
            }
        }

        return (int) config('boutique.frais_livraison_defaut', 3000);
    }

    private function genererNumero(): string
    {
        do {
            $numero = 'CMD-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (Order::query()->where('numero', $numero)->exists());

        return $numero;
    }
}
