#!/bin/bash

set -e

echo "🚀 Démarrage de Laravel..."

cd /var/www/html

echo "📦 Vérification de Laravel..."

php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo "🗄️ Migration de la base de données..."

php artisan migrate --force

echo "⚡ Optimisation Laravel..."

php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "🌐 Démarrage d'Apache sur le port ${PORT:-80}..."

sed -i "s/Listen 80/Listen ${PORT:-80}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT:-80}>/g" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground