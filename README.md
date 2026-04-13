# Stage Manager

Un système de gestion des candidatures d'emploi en PHP.

## Fonctionnalités

- Inscription et connexion des utilisateurs
- Ajout, modification, suppression des candidatures
- Suivi du statut des candidatures (envoyée, en attente, acceptée, refusée)
- Upload de documents (CV, lettre de motivation)
- Tableau de bord avec statistiques
- Rappels pour les candidatures sans réponse

## Installation

1. Cloner le repository dans le dossier htdocs de XAMPP
2. Créer la base de données MySQL `stage_manager`
3. Importer le schéma de base de données :

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    company VARCHAR(255) NOT NULL,
    position VARCHAR(255) NOT NULL,
    status ENUM('envoyée', 'en attente', 'acceptée', 'refusée') NOT NULL,
    apply_date DATE NOT NULL,
    followup_date DATE NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    type ENUM('cv', 'lettre') NOT NULL,
    filename VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
);
```

4. Configurer la connexion à la base de données :
   - Copier `db.example.php` vers `db.php`
   - Modifier les variables d'environnement ou les valeurs dans `db.php` selon votre configuration
   - Ou définir les variables d'environnement : DB_HOST, DB_NAME, DB_USER, DB_PASS
5. S'assurer que le dossier `uploads/` est accessible en écriture

## Sécurité

- Mots de passe hashés avec password_hash()
- Protection CSRF sur les formulaires
- Validation des entrées utilisateur
- Vérification des types de fichiers uploadés
- Limitation de la taille des fichiers (5MB)

## Technologies utilisées

- PHP 7+
- MySQL
- PDO pour l'accès à la base de données
- HTML/CSS/JavaScript
- Chart.js pour les graphiques