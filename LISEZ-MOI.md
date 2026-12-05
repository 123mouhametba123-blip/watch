# Maison Aurum — Boutique de montres (Vue 3)

## Lancer le projet
    npm install
    npm run dev
Puis ouvre l'adresse affichée (http://localhost:5173).

## Changer les montres / photos / prix
Tout est dans `src/montres.js`. Pour utiliser tes propres photos :
mets-les dans `public/montres/` et écris `image: '/montres/ma-photo.jpg'`.

## Fichiers importants
- `src/panier.js` : logique du panier (ajouter, retirer, total, sauvegarde)
- `src/components/` : En-tête, Hero, cartes, panier, formulaire de commande
- `src/style.css` : couleurs et design
