#!/bin/bash

# === CONFIGURACIÓN ===
BACKEND_PATH="$HOME/proyecto/Sistema-de-Recetario"
NGROK_API="http://127.0.0.1:4040/api/tunnels"

# === OBTENER NUEVA URL DE NGROK ===
NGROK_URL=$(curl -s $NGROK_API | grep -oP '(?<=public_url":")[^"]*' | grep https | head -n 1)

if [ -z "$NGROK_URL" ]; then
  echo "❌ No se pudo obtener la URL de ngrok. ¿Está ngrok corriendo?"
  exit 1
fi

echo "✅ Nueva URL de NGROK detectada: $NGROK_URL"

# === ACTUALIZAR .env DEL BACKEND ===
sed -i "s|^APP_URL=.*|APP_URL=$NGROK_URL|g" "$BACKEND_PATH/.env"

echo "🔄 APP_URL en el backend actualizado a: $NGROK_URL"

# === LIMPIAR CACHÉ DE LARAVEL ===
cd "$BACKEND_PATH" || exit
php artisan config:clear
php artisan route:clear
php artisan cache:clear

# === REINICIAR APACHE ===
echo "🔄 Reiniciando Apache..."
sudo systemctl restart apache2

echo "🎉 Backend actualizado y corriendo en: $NGROK_URL"
