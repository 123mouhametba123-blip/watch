<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'categorie',
        'marque',
        'genre',
        'prix',
        'prix_promo',
        'materiau',
        'bracelet',
        'diametre',
        'mouvement',
        'etancheite',
        'verre',
        'garantie',
        'stock',
        'nouveau',
        'couleurs',
        'description',
        'image',
        'images',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'prix' => 'integer',
            'prix_promo' => 'integer',
            'diametre' => 'integer',
            'etancheite' => 'integer',
            'stock' => 'integer',
            'nouveau' => 'boolean',
            'couleurs' => 'array',
            'images' => 'array',
        ];
    }

    /**
     * Retourne le prix réellement appliqué au panier et à la commande.
     */
    public function prixEffectif(): int
    {
        if ($this->aPromo()) {
            return (int) $this->prix_promo;
        }

        return $this->prix;
    }

    public function aPromo(): bool
    {
        return $this->prix_promo !== null
            && $this->prix_promo > 0
            && $this->prix_promo < $this->prix;
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * @return HasMany<Review, $this>
     */
    public function avisApprouves(): HasMany
    {
        return $this->reviews()->where('approuve', true);
    }

    #[Scope]
    protected function recherche(Builder $query, ?string $terme): Builder
    {
        $terme = trim((string) $terme);

        if ($terme === '') {
            return $query;
        }

        $motif = '%'.addcslashes(mb_strtolower($terme), '%_\\').'%';

        return $query->where(function (Builder $sousRequete) use ($motif): void {
            $sousRequete
                ->whereRaw('LOWER(nom) LIKE ?', [$motif])
                ->orWhereRaw('LOWER(marque) LIKE ?', [$motif])
                ->orWhereRaw('LOWER(categorie) LIKE ?', [$motif])
                ->orWhereRaw('LOWER(materiau) LIKE ?', [$motif])
                ->orWhereRaw('LOWER(bracelet) LIKE ?', [$motif])
                ->orWhereRaw('LOWER(description) LIKE ?', [$motif]);
        });
    }

    #[Scope]
    protected function categorie(Builder $query, ?string $categorie): Builder
    {
        if ($categorie === null || $categorie === '' || $categorie === 'Tous') {
            return $query;
        }

        return $query->where('categorie', $categorie);
    }

    #[Scope]
    protected function prixEntre(Builder $query, ?int $minimum, ?int $maximum): Builder
    {
        $expression = $this->expressionPrixEffectif();

        return $query
            ->when($minimum !== null, fn (Builder $q): Builder => $q->whereRaw("{$expression} >= ?", [$minimum]))
            ->when($maximum !== null, fn (Builder $q): Builder => $q->whereRaw("{$expression} <= ?", [$maximum]));
    }

    #[Scope]
    protected function trier(Builder $query, ?string $tri): Builder
    {
        $expression = $this->expressionPrixEffectif();

        return match ($tri) {
            'prix-asc' => $query->orderByRaw("{$expression} ASC"),
            'prix-desc' => $query->orderByRaw("{$expression} DESC"),
            'nouveau' => $query->orderByDesc('nouveau')->orderByDesc('id'),
            default => $query->orderBy('id'),
        };
    }

    private function expressionPrixEffectif(): string
    {
        return 'CASE WHEN prix_promo IS NOT NULL AND prix_promo > 0 AND prix_promo < prix THEN prix_promo ELSE prix END';
    }
}
