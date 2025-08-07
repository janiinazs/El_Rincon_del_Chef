#!/bin/bash

# Ruta del proyecto Laravel
PROJECT_PATH="/home/usuario/proyecto/Sistema-de-Recetario"

echo "==== El Rincón del Chef - Deploy Backend ===="
echo "Ruta del proyecto: $PROJECT_PATH"

# Paso 1: Entrar al proyecto
cd $PROJECT_PATH || { echo "No se encontró la carpeta del backend"; exit 1; }

# Paso 2: Limpiar caché de Laravel
echo ">> Limpiando caché de Laravel..."
php artisan config:clear
php artisan route:clear
php artisan cache:clear
php artisan view:clear

# Paso 3: Actualizar dependencias (opcional)
# echo ">> Actualizando dependencias..."
# composer install --no-dev --optimize-autoloader

# Paso 4: Dar permisos correctos
echo ">> Ajustando permisos en storage y cache..."
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# Paso 5: Reiniciar Apache
echo ">> Reiniciando Apache..."
sudo systemctl restart apache2

echo "==== Backend Deploy completado correctamente ===="
