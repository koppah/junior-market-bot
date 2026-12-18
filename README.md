# Junior Market Bot

Application Laravel de gestion d'annonces avec validation humaine avant toute diffusion.

## MVP disponible
- Connexion administrateur protégée par un mot de passe défini dans ADMIN_PASSWORD.
- Tableau de bord avec compteurs par statut.
- Création, consultation, validation, refus et suppression d'annonces.
- Coordonnées vendeur facultatives.
- Base PostgreSQL via DATABASE_URL (Neon recommandé).

## Déploiement Render
Le dépôt contient un Dockerfile. Sur Render, créer un Web Service depuis ce dépôt, choisir Docker, la branche main, et le plan Free.

Variables à configurer dans Render (ne jamais les écrire dans le dépôt) :
- APP_ENV=production
- APP_DEBUG=false
- APP_URL=https://TON-SERVICE.onrender.com après création du service
- ADMIN_PASSWORD : un mot de passe long et unique
- DATABASE_URL : URL PostgreSQL fournie par Neon
- DB_CONNECTION=pgsql
- DB_SSLMODE=require
- RUN_MIGRATIONS=true

Le démarrage génère une clé Laravel si APP_KEY n'est pas fournie. Les migrations sont exécutées au démarrage uniquement si RUN_MIGRATIONS=true.

## Installation locale
1. Installer les dépendances avec Composer.
2. Copier .env.example vers .env et configurer PostgreSQL.
3. Exécuter php artisan key:generate puis php artisan migrate.
4. Lancer php artisan serve.

## Limites de cette version
- La validation humaine est opérationnelle ; l'approbation ne publie pas automatiquement.
- La publication Facebook Page nécessitera une application Meta, les permissions et un jeton d'accès valides.
- L'import depuis WhatsApp n'est pas inclus : l'application ne lit pas automatiquement les groupes WhatsApp.
- Le stockage local des fichiers sur une instance Render gratuite n'est pas durable ; les photos seront ajoutées après choix d'un stockage externe.
- Le service Render gratuit peut se mettre en veille après inactivité.
