<div align="center">

# 📚 MédiathèqueConnect

**Application web de gestion de médiathèque — catalogue d'ouvrages et suivi des prêts.**

[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)](https://developer.mozilla.org/fr/docs/Web/JavaScript)

</div>

---

## Table des matières

- [Présentation du projet](#présentation-du-projet)
- [Fonctionnalités principales](#fonctionnalités-principales)
- [Technologies utilisées](#technologies-utilisées)
- [Structure du projet](#structure-du-projet)
- [Prérequis](#prérequis)
- [Installation et configuration](#installation-et-configuration)
- [Configuration de la base de données MySQL](#configuration-de-la-base-de-données-mysql)
- [Lancement du projet en local](#lancement-du-projet-en-local)
- [Identifiants de démonstration](#identifiants-de-démonstration)
- [Sécurité](#sécurité)
- [Auteur](#auteur)

---

## Présentation du projet

**MédiathèqueConnect** est une application web de gestion de médiathèque développée en **PHP** et **MySQL**. Elle permet à un administrateur de gérer le catalogue d'ouvrages (ajout, modification, suppression, recherche et filtrage) ainsi que les prêts et retours des ouvrages.

L'application propose une page de connexion, un tableau de bord avec le catalogue et les derniers prêts, ainsi qu'une page dédiée à la gestion des emprunts. L'interface est construite avec **Tailwind CSS** et des modales en **JavaScript**.

---

## Fonctionnalités principales

### 🔐 Authentification

- Connexion par email et mot de passe vérifié avec `password_verify()`.
- Session PHP avec régénération de l'identifiant à la connexion.
- Déconnexion et redirection vers la page de connexion pour les pages protégées.

### 📚 Catalogue des ouvrages

- Liste paginée (10 ouvrages par page) avec titre, auteur, catégorie(s), année et nombre d'exemplaires.
- Recherche par titre ou auteur et filtre par catégorie.
- Catégories disponibles : `Roman`, `Science`, `Histoire`, `Informatique`, `Jeunesse`, `Policier`, `Biographie`, `Philosophie`.
- Ajout, modification et suppression d'ouvrages via des modales.
- Gestion des catégories multiples (table d'association `ouvrage_categories`) avec transactions SQL pour l'ajout et la modification.

### 🔄 Gestion des prêts

- Liste paginée (10 prêts par page) et recherche par adhérent (nom/prénom) ou titre d'ouvrage.
- Statuts calculés automatiquement : `En cours`, `En retard`, `Retourné`.
- Création d'un prêt avec contrôles : adhérent existant et `actif`, ouvrage existant, exemplaire disponible.
- Date de sortie = date du jour ; date de retour prévue = date du jour + 10 jours.
- Enregistrement du retour d'un ouvrage (date de retour réelle = date du jour).
- Affichage des 7 derniers prêts dans le tableau de bord.

### 🎨 Interface

- Interface responsive construite avec Tailwind CSS.
- Modales en JavaScript (fermeture par bouton, clic à l'extérieur ou touche `Échap`).
- Messages de succès et d'erreur après les actions.

> ℹ️ **Remarque :** les utilisateurs et les adhérents sont gérés directement dans la base de données ; aucune interface CRUD ne leur est dédiée.

---

## Technologies utilisées

| Catégorie | Technologie | Utilisation |
| --- | --- | --- |
| Backend | PHP, PDO | Pages, sessions, logique métier, accès aux données |
| Base de données | MySQL | Base `bibliotech` |
| Frontend | HTML5, Tailwind CSS 4 (`tailwindcss` et `@tailwindcss/cli` `^4.3.5`) | Interface responsive, CSS compilé dans `assets/css/output.css` |
| Interactions | JavaScript vanilla | Modales et confirmations (scripts intégrés aux pages) |
| Icônes | Font Awesome 6.5.2 (CDN), SVG inline | Page de connexion et navigation |
| Outils | Node.js, npm | Recompilation du CSS Tailwind |

---

## Structure du projet

```text
MediathequeConnect/
├── assets/
│   ├── css/
│   │   ├── style.css              # Source Tailwind CSS
│   │   └── output.css             # CSS compilé utilisé par les pages
│   ├── img/
│   │   └── Gemini_Generated_Image_18f16fe925fbb83d.jpeg  # Fond de la page de connexion
│   └── script.js                  # Fichier vide (placeholder)
├── config/
│   └── database.php               # Connexion PDO à MySQL (base bibliotech)
├── database/
│   └── bibliotech.sql             # Vide (0 octet) — aucun dump fourni
├── ouvrage/
│   ├── ajouter_ouvrage.php        # Ajout d'un ouvrage et de ses catégories
│   ├── delete_ouvrage.php         # Suppression d'un ouvrage (POST)
│   ├── filter.php                 # Recherche, filtre par catégorie et pagination du catalogue
│   └── modifier_ouvrage.php       # Modification d'un ouvrage et de ses catégories
├── prets/
│   ├── ajouter_prets.php          # Enregistrement d'un prêt avec contrôles de disponibilité
│   ├── prets.php                  # Page de gestion des prêts
│   ├── recherche_pret.php         # Recherche et pagination des prêts
│   └── retourner_pret.php         # Enregistrement du retour d'un prêt
├── .gitignore
├── auth.php                       # Vérification des identifiants et ouverture de session
├── dashboard.php                  # Tableau de bord : catalogue, filtres, CRUD, prêts récents
├── login.php                      # Page de connexion
├── logout.php                     # Déconnexion
├── ouvrage_prets_pagination.php   # Helpers : pagination du catalogue et 7 derniers prêts
├── package.json
├── package-lock.json
└── README.md
```

---

## Prérequis

| Outil | Requis |
| --- | --- |
| PHP | PHP 8+ avec les extensions `pdo` et `pdo_mysql` |
| MySQL | MySQL (ou MariaDB) |
| Serveur local | Apache (XAMPP, WAMP, MAMP…) ou le serveur intégré PHP |
| Node.js / npm | Uniquement pour recompiler le CSS Tailwind (optionnel) |
| Git | Pour cloner le dépôt (optionnel) |

---

## Installation et configuration

### 1. Cloner le dépôt

```bash
git clone https://github.com/HSassouma/M-diath-queConnect.git
cd M-diath-queConnect
```

### 2. Installer les dépendances CSS (optionnel)

Le fichier `assets/css/output.css` est déjà compilé et inclus dans le projet. Pour modifier les styles Tailwind :

```bash
npm install
npm run dev
```

`npm run dev` lance la compilation en mode watch (`assets/css/style.css` → `assets/css/output.css`).

### 3. Configurer la base de données

La connexion MySQL se fait dans `config/database.php`. Adaptez les paramètres à votre serveur, puis créez la base et les tables en suivant la section [Configuration de la base de données MySQL](#configuration-de-la-base-de-données-mysql).

---

## Configuration de la base de données MySQL

La connexion PDO est définie dans `config/database.php` avec le jeu de caractères `utf8mb4`. Utilisez uniquement des placeholders et remplacez-les par vos propres identifiants :

```dotenv
DB_HOST=localhost
DB_NAME=bibliotech
DB_USER=your_username
DB_PASSWORD=your_password
```

> 🔐 Dans `config/database.php`, reportez ces valeurs dans les variables PHP `$host`, `$db`, `$username` et `$password`. Ne publiez jamais vos identifiants réels.

### 1. Créer la base de données

```sql
CREATE DATABASE bibliotech CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Créer les tables

> ⚠️ Le fichier `database/bibliotech.sql` présent dans le dépôt est **vide (0 octet)** : aucun dump ni jeu de données n'est fourni.

Le code attend les tables et colonnes suivantes :

| Table | Colonnes utilisées | Rôle |
| --- | --- | --- |
| `users` | `id_user`, `nom`, `prenom`, `email`, `password`, `role` | Comptes autorisés à se connecter |
| `ouvrage` | `id_ouvrage`, `titre`, `auteur`, `annee_publication`, `isbn`, `nombre_exemplaires` | Catalogue des ouvrages |
| `categories` | `id_categorie`, `libelle` | Catégories des ouvrages |
| `ouvrage_categories` | `id_ouvrage`, `id_categorie` | Association ouvrage ↔ catégorie |
| `adherents` | `id_adherent`, `nom`, `prenom`, `statut` | Adhérents (`statut` = `actif` pour emprunter) |
| `prets` | `id_pret`, `id_adherent`, `id_ouvrage`, `date_sortie`, `date_retour_prevue`, `date_retour_reelle` | Prêts et retours (`date_retour_reelle` vaut `NULL` tant que l'ouvrage n'est pas retourné) |

Si vous disposez d'un dump compatible, importez-le avec :

```bash
mysql -u your_username -p bibliotech < database/bibliotech.sql
```

<details>
<summary>Exemple de schéma minimal compatible avec le code (à adapter)</summary>

```sql
CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(50) NOT NULL DEFAULT 'admin'
);

CREATE TABLE ouvrage (
  id_ouvrage INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(100) NOT NULL,
  auteur VARCHAR(50) NOT NULL,
  annee_publication INT NOT NULL,
  isbn VARCHAR(15) NOT NULL,
  nombre_exemplaires INT NOT NULL DEFAULT 1
);

CREATE TABLE categories (
  id_categorie INT AUTO_INCREMENT PRIMARY KEY,
  libelle VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE ouvrage_categories (
  id_ouvrage INT NOT NULL,
  id_categorie INT NOT NULL,
  PRIMARY KEY (id_ouvrage, id_categorie),
  FOREIGN KEY (id_ouvrage) REFERENCES ouvrage(id_ouvrage) ON DELETE CASCADE,
  FOREIGN KEY (id_categorie) REFERENCES categories(id_categorie)
);

CREATE TABLE adherents (
  id_adherent INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  statut VARCHAR(20) NOT NULL DEFAULT 'actif'
);

CREATE TABLE prets (
  id_pret INT AUTO_INCREMENT PRIMARY KEY,
  id_adherent INT NOT NULL,
  id_ouvrage INT NOT NULL,
  date_sortie DATE NOT NULL,
  date_retour_prevue DATE NOT NULL,
  date_retour_reelle DATE NULL,
  FOREIGN KEY (id_adherent) REFERENCES adherents(id_adherent),
  FOREIGN KEY (id_ouvrage) REFERENCES ouvrage(id_ouvrage)
);
```

</details>

### 3. Insérer les catégories

Le formulaire d'ajout associe les catégories par leur `libelle` ; les 8 catégories suivantes doivent être présentes :

```sql
INSERT INTO categories (libelle) VALUES
  ('Roman'), ('Science'), ('Histoire'), ('Informatique'),
  ('Jeunesse'), ('Policier'), ('Biographie'), ('Philosophie');
```

---

## Lancement du projet en local

### Avec le serveur intégré PHP

Depuis la racine du projet :

```bash
php -S localhost:8000
```

Puis ouvrez : [http://localhost:8000/login.php](http://localhost:8000/login.php)

### Avec Apache (XAMPP, WAMP, MAMP…)

Placez le dossier du projet dans le répertoire web (`htdocs` pour XAMPP), démarrez Apache et MySQL, puis ouvrez :

```text
http://localhost/MediathequeConnect/login.php
```

> Adaptez l'URL au nom du dossier dans lequel vous avez placé le projet.

---

## Identifiants de démonstration

❌ **Aucun identifiant de démonstration n'est fourni dans le dépôt.** Aucun compte n'est créé automatiquement et le fichier SQL est vide.

Pour créer un compte administrateur manuellement :

1. Générer un hash de mot de passe :

```bash
php -r "echo password_hash('VotreMotDePasse', PASSWORD_DEFAULT), PHP_EOL;"
```

2. Insérer l'utilisateur dans la table `users` (remplacez l'email et le hash) :

```sql
INSERT INTO users (nom, prenom, email, password, role)
VALUES ('Admin', 'Demo', 'admin@example.com', 'HASH_A_REMPLACER', 'admin');
```

3. Se connecter sur `login.php` avec l'email et le mot de passe choisis.

---

## Sécurité

### Mesures présentes

- Mots de passe vérifiés via `password_verify()` (hash attendu dans `users.password`).
- Régénération de l'identifiant de session à la connexion (`session_regenerate_id(true)`) et destruction de la session à la déconnexion.
- Requêtes PDO préparées et transactions pour l'ajout et la modification d'ouvrages.
- Échappement HTML avec `htmlspecialchars()` dans les vues.
- Contrôle de session sur `dashboard.php`, `prets.php` et `retourner_pret.php`.

### Points de vigilance

- Les identifiants MySQL sont codés en dur dans `config/database.php` : utilisez des identifiants dédiés et ne versionnez pas de secrets.
- Les endpoints d'écriture (`ajouter_ouvrage.php`, `modifier_ouvrage.php`, `delete_ouvrage.php`, `ajouter_prets.php`) ne vérifient pas la session et ne comportent pas de jeton CSRF : à protéger avant une mise en production.
- Le rôle de l'utilisateur est affiché mais n'engendre aucune restriction d'accès.
- En production, désactivez l'affichage détaillé des erreurs et servez l'application en HTTPS.

---

## Auteur

**HSassouma**

- GitHub : [@HSassouma](https://github.com/HSassouma)
- Dépôt : [HSassouma/M-diath-queConnect](https://github.com/HSassouma/M-diath-queConnect)

---

<p align="center">MédiathèqueConnect — Lire · Apprendre · Découvrir</p>
