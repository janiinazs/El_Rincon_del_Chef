#!/bin/bash

# Variables
API_URL="http://192.168.18.53/BRecetario/api"
DEPLOY_PATH="/var/www/html/FRecetario"

echo "==== El Rincón del Chef - Deploy Script ===="
echo "Usando API_URL: $API_URL"
echo "Directorio de despliegue: $DEPLOY_PATH"

# Paso 1: Eliminar carpeta dist anterior
echo ">> Limpiando carpeta dist..."
rm -rf dist

# Paso 2: Build del frontend con URL correcta
echo ">> Ejecutando build con API_URL..."
VITE_API_BASE=$API_URL npm run build

# Paso 3: Limpiar destino en el servidor web
echo ">> Limpiando contenido anterior en $DEPLOY_PATH ..."
sudo rm -rf $DEPLOY_PATH/*

# Paso 4: Copiar nuevo build
echo ">> Copiando nuevo build..."
sudo cp -r dist/* $DEPLOY_PATH/

echo "==== Deploy completado correctamente ===="
