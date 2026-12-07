<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paiement sandbox — {{ config('paydunya.store.name') }}</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            font-family: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #f7f1e6, #efe3cf);
            color: #2b2118;
        }
        .carte {
            width: min(520px, 100%);
            background: #fff;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 24px 60px rgba(70, 50, 20, .18);
        }
        .badge {
            display: inline-block;
            font-size: 12px;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #9a6b1f;
            background: #f7ecd6;
            border-radius: 999px;
            padding: 6px 12px;
            margin-bottom: 18px;
        }
        h1 { font-size: 24px; margin: 0 0 6px; }
        .sous-titre { margin: 0 0 24px; color: #7a6a58; font-size: 14px; }
        .ligne { display: flex; justify-content: space-between; gap: 16px; padding: 9px 0; border-bottom: 1px solid #f0e9de; font-size: 14px; }
        .ligne:last-of-type { border-bottom: 0; }
        .ligne strong { font-weight: 600; }
        .total { font-size: 18px; font-weight: 700; border-top: 2px solid #2b2118; margin-top: 10px; padding-top: 14px; }
        .actions { display: grid; gap: 10px; margin-top: 26px; }
        button {
            font: inherit;
            border: 0;
            border-radius: 12px;
            padding: 14px;
            cursor: pointer;
            transition: transform .15s ease, opacity .15s ease;
        }
        button:hover { transform: translateY(-1px); }
        .payer { background: #2b2118; color: #fff; font-weight: 600; }
        .annuler { background: #f3ece2; color: #6b5a48; }
        .note { margin-top: 18px; font-size: 12px; color: #9a8b78; text-align: center; }
    </style>
</head>
<body>
    <main class="carte">
        <span class="badge">Mode sandbox</span>
        <h1>Simulation de paiement</h1>
        <p class="sous-titre">Aucun argent réel ne sera prélevé. Commande {{ $transaction->order->numero }}.</p>

        <div class="ligne"><span>Client</span><strong>{{ $transaction->order->nom_client }}</strong></div>
        <div class="ligne"><span>Téléphone</span><strong>{{ $transaction->order->telephone }}</strong></div>
        <div class="ligne"><span>Ville</span><strong>{{ $transaction->order->ville }}</strong></div>
        <div class="ligne"><span>Mode choisi</span><strong>{{ ucfirst($transaction->order->paiement) }}</strong></div>

        @foreach ($transaction->order->items as $article)
            <div class="ligne">
                <span>{{ $article->nom }} × {{ $article->quantite }}</span>
                <strong>{{ number_format($article->prix * $article->quantite, 0, ',', ' ') }} FCFA</strong>
            </div>
        @endforeach

        <div class="ligne total">
            <span>Total</span>
            <span>{{ number_format($transaction->montant, 0, ',', ' ') }} FCFA</span>
        </div>

        <div class="actions">
            <form method="POST" action="{{ route('paiements.sandbox.payer', ['token' => $transaction->token]) }}">
                <button class="payer" type="submit">Payer maintenant</button>
            </form>
            <form method="POST" action="{{ route('paiements.sandbox.annuler', ['token' => $transaction->token]) }}">
                <button class="annuler" type="submit">Annuler le paiement</button>
            </form>
        </div>

        <p class="note">Page de démonstration — remplacez PAYDUNYA_SANDBOX par false et renseignez vos clés pour un paiement réel.</p>
    </main>
</body>
</html>
