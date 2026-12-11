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

2. Ensuite, dans phpMyAdmin, créez une base de données `coursportfolio`, puis importez le fichier : `coursportfolio.sql` présent à la racine du projet.

3. Vérifiez les identifiants de connexion à la base dans `Core/DbConnect.php`, pour une installation locale sans Docker, il faut mettre `'localhost'` pour `SERVER` et `''` pour `PASSWORD`.

4. Accédez au site depuis votre navigateur, en pointant sur le dossier `public/` :

```
http://localhost/portfolio-ECF4/public/
```

> Pour lancer le projet avec Docker, voir la section [Docker](#docker).

## Modifications réalisées

### Modifications après clonage

- Ajout de l'import manquant de l'entité `Creation` dans `HomeController.php` (erreur « Class not found »).
- Remplacement de la constante PDO dépréciée `MYSQL_ATTR_INIT_COMMAND` par le paramètre `charset=utf8mb4` directement dans la chaîne de connexion (`DbConnect.php`).
- Correction de la valeur par défaut du routeur (`Core/Router.php`) : `'home'` remplacé par `'Home'`. Sous Linux, les noms de fichiers sont sensibles à la casse, et l'autoloader ne trouvait pas `HomeController.php`.

### Réorganisation

- Les fichiers du projet ont été remontés à la racine du dépôt.

### Ajout de la page contact

- **Controller** : `Controllers/ContactController.php`
- **Vue** : `Views/contact/index.php` (coordonnées, lien GitHub, formulaire de contact)
- **Menu** : ajout du lien « Contact » dans `Views/base.php`
- **Sécurité du formulaire**, avec 3 vérifications côté serveur :
  - tous les champs doivent être remplis ;
  - l'email doit avoir un format valide (`filter_var`) ;
  - le sujet doit faire partie d'une liste de valeurs autorisées (`in_array`).
- Les données saisies sont nettoyées (`htmlspecialchars`, `trim`) avant d'être réaffichées.
- Un message de succès ou d'erreur s'affiche selon le résultat.

> L'envoi du message est simulé : aucun email n'est réellement envoyé.

## Docker

Le projet utilise deux conteneurs :

- **web** : PHP 8.5 + Apache (construit à partir du `Dockerfile`)
- **db** : MySQL 8.4 (image officielle), qui importe automatiquement `coursportfolio.sql` au premier démarrage

### Processus de dockerisation

1. **Dockerfile** : part de l'image `php:8.5-apache`, installe l'extension `pdo_mysql` (connexion à MySQL), redirige la racine d'Apache vers `public/` et copie le code du projet dans l'image.
2. **.dockerignore** : exclut les fichiers inutiles dans l'image (`.git`, README, fichiers Docker...).
3. **compose.yml** : déclare les services `web` et `db`, relie le port 80, configure MySQL (base `coursportfolio`, mot de passe root) et monte le fichier SQL pour initialiser la base.
4. **Adaptation du code** : dans `Core/DbConnect.php`, le serveur devient `db` (nom du service MySQL) et le mot de passe `root`. Correction du routeur (`'Home'`) car Linux est sensible à la casse.

### Lancer le projet

Prérequis : Docker Desktop lancé, et le port 80 libre (fermer WAMP).

Dans un terminal, depuis la racine du projet :

```bash
docker compose up -d --build
```

Le site est ensuite accessible sur `http://localhost/`.

Pour arrêter les conteneurs :

```bash
docker compose down
```

### Envoyer l'image sur Docker Hub

```bash
docker login
docker push nicolash34/portfolio-ecf4
```

Image disponible sur : https://hub.docker.com/r/nicolash34/portfolio-ecf4

## Auteur

Nicolas Hardy, en formation Développeur Web et Web Mobile au CEFii.
