#
# Multi-stage Dockerfile for Laravel 12
# Image finale minimale basée sur PHP 8.3 Alpine.
#

# Étape 1 : build des dépendances PHP avec Composer
FROM composer:2 AS vendor

WORKDIR /app

# Optimise Composer pour l'exécution en root dans le conteneur
ENV COMPOSER_ALLOW_SUPERUSER=1

# Installer les dépendances PHP du projet (sans dépendances de dev)
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-scripts \
    --prefer-dist \
    --no-interaction \
    --no-progress

# Copier le reste de l'application
COPY . .


# Étape 2 : image d'exécution minimale
FROM php:8.3-cli-alpine AS app

WORKDIR /var/www/html

# Dépendances système minimales et extensions PHP nécessaires
RUN apk add --no-cache \
        icu-dev \
        oniguruma-dev \
    && docker-php-ext-install \
        intl \
        pdo_mysql \
    && apk del icu-dev oniguruma-dev

# Copier l'application et le dossier vendor depuis l'étape de build
COPY --from=vendor /app /var/www/html

# Supprimer les fichiers de cache Laravel générés en local
# (ils peuvent contenir des providers de dépendances de dev comme Laravel Boost)
RUN rm -f bootstrap/cache/*.php

# Variables d'environnement de base (à surcharger en prod si besoin)
ENV APP_ENV=production \
    APP_DEBUG=false \
    APP_URL=http://localhost

# Port HTTP exposé
EXPOSE 8000

# Lancer le serveur PHP intégré en pointant sur public/index.php
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public", "public/index.php"]
