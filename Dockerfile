# Choix de l'image de départ (PHP 8.5 avec Apache intégré)
FROM php:8.5-apache

# Choix du dossier de travail de l'image
WORKDIR /var/www/html/

# Permet d'installer l'extension PDO_MYSQL (permet à PHP de se connecter à MySQL)
RUN docker-php-ext-install pdo_mysql

# Déclare une variable contenant le chemin dans lequel le conteneur doit s'ouvrir
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# Remplace le chemin par défaut par celui de la variable d'environnement
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Copie les fichiers du projet dans l'image, sauf ceux notés dans le .dockerignore
COPY ./ .

# Indique le port sur lequel le conteneur écoute
EXPOSE 80