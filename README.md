# Junior Market Bot

Application Laravel de préparation et de validation d'annonces avant publication sur une Page Facebook.

## Fonctionnement prévu
1. Ajouter une annonce manuellement ou importer un contenu depuis une source autorisée.
2. Ajouter une ou plusieurs photos, un titre, une description, un prix et une catégorie.
3. Vérifier l'annonce dans le tableau de bord.
4. Approuver ou refuser l'annonce.
5. Après configuration de l'API Meta et des autorisations nécessaires, publier sur une Page Facebook.

> Important : l'API WhatsApp ne permet pas de lire automatiquement n'importe quel groupe WhatsApp existant. Cette première version ne collecte donc pas les messages d'un groupe et ne conserve pas les coordonnées des vendeurs. L'intégration Meta sera activée uniquement avec les accès autorisés. La publication sur une Page Facebook est différente de la publication sur Facebook Marketplace.

## Prérequis
- PHP 8.2 ou supérieur
- Composer
- MySQL ou MariaDB
- Node.js et npm (facultatifs pour les assets)

## Installation
```bash
composer install
copy .env.example .env
php artisan key:generate
```
Configure ensuite les paramètres MySQL dans `.env`, puis :
```bash
php artisan migrate
php artisan serve
```

Ouvre http://127.0.0.1:8000.

## État
Socle initial du projet. L'authentification, la gestion complète des annonces, les téléversements sécurisés et la connexion Meta restent à développer/configurer.
