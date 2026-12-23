# Gestion universitaire

Site web en PHP et MySQL pour gérer les étudiants d'une université. L'administrateur gère les étudiants, les notes et l'emploi du temps. L'étudiant consulte ses notes et son planning, et modifie ses informations.

Projet individuel réalisé à l'IA Institut en décembre 2024.

## Fonctionnalités

**Administrateur**
- Ajouter, modifier et supprimer un étudiant
- Ajouter et modifier des notes
- Ajouter et supprimer des créneaux dans l'emploi du temps

**Étudiant**
- Consulter ses notes et son emploi du temps
- Modifier ses informations et son mot de passe

La page de connexion est la même pour tous : le site redirige vers le bon tableau de bord selon le rôle.

## Technologies

PHP, MySQL (mysqli), HTML, CSS

## Base de données

| Table | Contenu |
|---|---|
| `users` | Administrateurs et étudiants, différenciés par la colonne `role` |
| `notes` | Notes par matière, reliées à un étudiant |
| `schedule` | Créneaux de l'emploi du temps, reliés à un étudiant |

## Sécurité

- Requêtes préparées contre les injections SQL
- Mots de passe hachés avec `password_hash` et vérifiés avec `password_verify`
- Vérification de la session et du rôle sur chaque page protégée

## Lancer le projet

Il faut PHP 8 et MySQL (ou MariaDB).

1. Créer la base de données et les tables :

```bash
mysql -u root -p < schema.sql
```

2. Copier `connection.example.php` sous le nom `connection.php` et y mettre ses identifiants MySQL.

3. Créer un compte administrateur. Cette commande affiche le hash du mot de passe choisi :

```bash
php -r 'echo password_hash("votre_mot_de_passe", PASSWORD_DEFAULT);'
```

Puis, dans MySQL, coller ce hash :

```sql
USE universite;
INSERT INTO users (username, password, role) VALUES ('admin', 'hash_obtenu', 'admin');
```

4. Démarrer le site :

```bash
php -S localhost:8000
```

Le site est disponible sur http://localhost:8000/login.html.

## Limites

- Le mot de passe par défaut d'un étudiant est simple (nom d'utilisateur suivi de `1234`), il doit le changer après sa première connexion.
- Les formulaires n'ont pas de protection CSRF.
