# Arissala

Ce projet est une plateforme eLearning complète combinant un backend en **Laravel 12** et un frontend en **React** avec **Tailwind CSS**.

## 🚀 Fonctionnalités principales

* Authentification et gestion des utilisateurs (apprenants, tuteurs, administrateurs).
* Gestion des cours, packs et abonnements.
* Importation de données via fichiers Excel.
* Intégration de paiements en ligne avec PayPal et virement bancaire.
* Génération automatique de reçus en PDF.
* Interface utilisateur responsive et moderne.

## 🛠️ Technologies utilisées

### Backend

* [Laravel 12](https://laravel.com/)
* API REST sécurisée avec Sanctum
* MySQL pour la base de données
* DomPDF pour la génération des PDF

### Frontend

* [React](https://react.dev/)
* [Vite](https://vitejs.dev/) pour le bundling
* [Tailwind CSS](https://tailwindcss.com/) pour le design
* Axios pour les appels API

## 📦 Installation

### Prérequis

* PHP 8.2+
* Composer
* Node.js et npm
* MySQL ou MariaDB
* Un serveur local (ex: Valet, XAMPP, Laragon)

### Backend (Laravel)

1. Cloner le dépôt :

   ```bash
   git clone https://github.com/votre-utilisateur/votre-repo.git
   cd backend
   ```

2. Installer les dépendances PHP :

   ```bash
   composer install
   ```

3. Configurer l’environnement :

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Créer la base de données et mettre à jour `.env` :

   ```
   DB_DATABASE=elearning
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Lancer les migrations :

   ```bash
   php artisan migrate
   ```

6. Démarrer le serveur :

   ```bash
   php artisan serve
   ```

### Frontend (React)

1. Aller dans le dossier frontend :

   ```bash
   cd ../frontend-elearning
   ```

2. Installer les dépendances :

   ```bash
   npm install
   ```

3. Lancer le serveur de développement :

   ```bash
   npm run dev
   ```

## 📂 Structure du projet

```
/backend                # Laravel Backend
/frontend-elearning      # React Frontend
```

## 🔒 Sécurité

* Les informations sensibles sont stockées dans le fichier `.env`.
* Authentification via tokens sécurisés avec Laravel Sanctum.
* Validation rigoureuse des formulaires côté serveur et client.

## 📝 Scripts utiles

### Backend

* Lancer les tests :

  ```bash
  php artisan test
  ```

### Frontend

* Lancer le build de production :

  ```bash
  npm run build
  ```

## ✨ Auteurs
