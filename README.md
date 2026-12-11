# Portfolio de l'ECF4

Il s'agit d'une évaluation faite lors de ma formation "TP Développeur Web et Web Mobile", au sein du CEFii.
C'est un projet de portfolio en PHP, avec une architecture MVC, cloné à partir du dépôt de mon formateur. J'ai dû y ajouter une page contact, puis le dockeriser.

## Technologies

- PHP (architecture MVC)
- MySQL
- Bootstrap 5
- Font Awesome
- Git / GitHub
- Docker

## Installation en local

Il est nécessaire de faire tourner le projet sur un serveur local avec PHP et MySQL (Wamp par exemple) :

1. Clonez le dépôt dans le dossier web de votre serveur (`www` pour WAMP) :

```bash
git clone https://github.com/Nicolas-Hardy-Dev/portfolio-ECF4.git
```

2. Ensuite, dans PhpMyAdmin importez le fichier : 'coursportfolio.sql' présent à la racine du projet.

3. Vérifiez les identifiants de connexion à la base dans `Core/DbConnect.php` (serveur, utilisateur, mot de passe, nom de la base) et adaptez-les si besoin.

4. Accédez au site depuis votre navigateur, en pointant sur le dossier `public/` :

> Pour lancer le projet avec Docker, voir la section [Docker](#docker).

## Modifications réalisées

### Modifications après clonage

- Ajout de l'import manquant de l'entité `Creation` dans `HomeController.php` (erreur « Class not found »).
- Remplacement de la constante PDO dépréciée `MYSQL_ATTR_INIT_COMMAND` par le paramètre `charset=utf8mb4` directement dans la chaîne de connexion (`DbConnect.php`).

### Réorganisation

- Les fichiers du projet ont été remontés à la racine du dépôt.

### Ajout de la page contact

- **Controller** : `Controllers/ContactController.php`
- **Vue** : `Views/contact/index.php` (coordonnées, liens GitHub / LinkedIn, formulaire de contact)
- **Menu** : ajout du lien « Contact » dans `Views/base.php`
- **Sécurité du formulaire**, avec 3 vérifications côté serveur :
  - tous les champs doivent être remplis ;
  - l'email doit avoir un format valide (`filter_var`) ;
  - le sujet doit faire partie d'une liste de valeurs autorisées (`in_array`).
- Les données saisies sont nettoyées (`htmlspecialchars`, `trim`) avant d'être réaffichées.
- Un message de succès ou d'erreur s'affiche selon le résultat.

> L'envoi du message est simulé : aucun email n'est réellement envoyé.

## Docker

_(Section à compléter après la dockerisation.)_

## Auteur

Nicolas Hardy, en formation Développeur Web et Web Mobile au CEFii.
