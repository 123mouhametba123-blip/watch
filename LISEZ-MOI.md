# Maison Aurum — Boutique de montres (Vue 3 + Laravel)

Le projet a deux parties :

- la boutique Vue 3 à la racine (interface, panier, thème) ;
- l'API Laravel dans `backend/` (catalogue, comptes, commandes, paiement PayDunya).

## 1. Lancer le frontend

    npm install
    npm run dev

L'interface est servie sur http://localhost:5173. Elle appelle l'API sur
`http://localhost:8001/api/v1` par défaut.

Pour changer l'adresse de l'API, crée un fichier `.env` à la racine :

    VITE_API_URL=http://localhost:8000/api/v1

## 2. Lancer le backend

    cd backend
    composer install
    cp .env.example .env
    php artisan key:generate
    touch database/database.sqlite
    php artisan migrate --seed
    php artisan serve --port=8001

### Avec Docker

    cd backend
    cp -n .env.example .env # si .env n'existe pas encore (pense à définir APP_KEY)
    docker compose up -d --build

L'API est alors accessible sur `http://localhost:8001/api/v1` (variable
`BACKEND_PORT` modifiable, `8001` par défaut). Les migrations et le seeder
s'exécutent automatiquement au premier démarrage, et la base SQLite est
persistée dans le volume `backend_storage`.

> Le port 8001 est utilisé par défaut car le port 8000 est souvent déjà pris
> (par Coolify par exemple). Si 8000 est libre, lance
> `php artisan serve` et mets `VITE_API_URL=http://localhost:8000/api/v1`.

La base est SQLite (`backend/database/database.sqlite`) : aucun serveur MySQL
n'est nécessaire.

Le seeder crée aussi le compte administrateur à partir de `backend/.env` :

    ADMIN_NAME="Administrateur Maison Aurum"
    ADMIN_EMAIL=admin@maisonaurum.sn
    ADMIN_PASSWORD=ChangeMoi2026!

Le mot de passe par défaut doit être changé avant toute mise en ligne :
modifie `ADMIN_PASSWORD`, puis relance `php artisan db:seed --class=AdminSeeder`
ou `php artisan migrate:fresh --seed`.

## 3. Comptes et rôles

Il existe trois profils :

- **Visiteur** : peut consulter le catalogue et les fiches produits. S'il
  ajoute au panier ou passe commande, la fenêtre de connexion/inscription
  s'ouvre automatiquement.
- **Client** : créé par l'inscription. Il peut commander, payer et retrouver
  ses commandes dans « Mes commandes ».
- **Administrateur** : ne s'inscrit pas depuis le site. Il se connecte avec le
  compte seedé, puis gère les produits et les commandes depuis « Espace admin ».

L'authentification utilise les jetons Bearer de Laravel Sanctum. Le frontend
garde le jeton dans `localStorage`; toute réponse `401` déconnecte
automatiquement l'utilisateur. Le champ `role` n'est jamais accepté à
l'inscription : un nouveau compte est toujours un client.

## 4. Catalogue et photos

Le catalogue source reste `src/montres.js`. Le seeder lit
`backend/database/seeders/montres.json`. Après avoir modifié `src/montres.js`,
régénère le JSON puis recharge la base :

    node -e "import('./src/montres.js').then(async ({ montres }) => { const fs = await import('node:fs'); fs.writeFileSync('backend/database/seeders/montres.json', JSON.stringify(montres, null, 2) + '\n') })"
    cd backend && php artisan migrate:fresh --seed

Pour tes propres photos, mets-les dans `public/montres/` et utilise
`image: '/montres/ma-photo.jpg'`.

## 5. Paiement

Par défaut le paiement est simulé (sandbox) : à la validation d'une commande
Wave ou Orange Money, une page locale permet de cliquer sur « Payer » ou
« Annuler ». Aucun argent n'est débité.

Pour passer en réel avec PayDunya, renseigne dans `backend/.env` :

    PAYDUNYA_SANDBOX=false
    PAYDUNYA_MASTER_KEY=...
    PAYDUNYA_PUBLIC_KEY=...
    PAYDUNYA_PRIVATE_KEY=...
    PAYDUNYA_TOKEN=...

et rends `APP_URL` accessible depuis Internet (les notifications PayDunya
appellent `/api/v1/paiements/ipn`). Le retour de paiement ramène sur
`FRONTEND_URL` (http://localhost:5173 par défaut).

Le mode « À la livraison » enregistre la commande immédiatement sans passer par
PayDunya. Une commande en ligne reste `en_attente` jusqu'à la confirmation du
paiement, puis passe à `payee`.

## 6. API

Toutes les routes protégées attendent l'en-tête
`Authorization: Bearer <jeton>`.

Authentification :

- `POST /api/v1/auth/inscription` (client uniquement)
- `POST /api/v1/auth/connexion` (client ou admin)
- `GET  /api/v1/auth/moi`
- `POST /api/v1/auth/deconnexion`

Catalogue (public) :

- `GET  /api/v1/produits` (filtres : `q`, `categorie`, `prix_min`, `prix_max`, `tri`, `page`, `per_page`)
- `GET  /api/v1/produits/{id}`

Commandes (client connecté) :

- `POST /api/v1/commandes`
- `GET  /api/v1/mes-commandes`
- `GET  /api/v1/commandes/{numero}`
- `POST /api/v1/commandes/{numero}/paiement`

Administration (rôle admin) :

- `GET    /api/v1/admin/produits`
- `POST   /api/v1/admin/produits`
- `PUT/PATCH /api/v1/admin/produits/{id}`
- `DELETE /api/v1/admin/produits/{id}`
- `GET    /api/v1/admin/commandes`
- `PATCH  /api/v1/admin/commandes/{numero}/statut`

Paiement :

- `GET  /api/v1/paiements/retour`
- `POST /api/v1/paiements/ipn`
- `GET  /api/v1/paiements/sandbox/{token}` (page de simulation)

## 7. Tests et formatage

    cd backend
    php artisan test
    vendor/bin/pint

La suite couvre l'inscription, la connexion, les rôles, le CRUD admin, les
commandes, le stock et le paiement sandbox.

## 8. Fichiers importants

- `src/api.js` : client HTTP de l'API (jeton Bearer, auth, commandes, admin)
- `src/auth.js` : session, rôle, persistance et fenêtre de connexion
- `src/panier.js` : logique du panier (ajouter, retirer, total, sauvegarde)
- `src/components/AuthModal.vue` : connexion et inscription
- `src/components/MesCommandes.vue` : historique du client
- `src/components/AdminPanel.vue` : produits et commandes côté admin
- `src/components/` : en-tête, hero, cartes, panier, formulaire de commande
- `src/style.css` : couleurs et design (thème clair/sombre)
- `backend/app/Http/Controllers/AuthController.php` : inscription, connexion, session
- `backend/app/Http/Controllers/Admin/` : CRUD produits et statuts de commande
- `backend/app/Services/PayDunyaService.php` : création de facture et confirmation
- `backend/app/Services/OrderService.php` : stock et statuts de commande
