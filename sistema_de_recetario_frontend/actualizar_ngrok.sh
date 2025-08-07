#!/bin/bash

# === CONFIGURACIÓN ===
FRONTEND_PATH="$HOME/proyecto/sistema_de_recetario_frontend"
DEPLOY_PATH="/var/www/html/FRecetario"
NGROK_API="http://127.0.0.1:4040/api/tunnels"

# === OBTENER NUEVA URL DE NGROK ===
NGROK_URL=$(curl -s $NGROK_API | grep -oP '(?<=public_url":")[^"]*' | grep https | head -n 1)

if [ -z "$NGROK_URL" ]; then
  echo "❌ No se pudo obtener la URL de ngrok. ¿Está ngrok corriendo?"
  exit 1
fi

echo "✅ Nueva URL de NGROK detectada: $NGROK_URL"

# === ACTUALIZAR .env DEL FRONTEND ===
sed -i "s|^VITE_API_BASE=.*|VITE_API_BASE=$NGROK_URL|g" "$FRONTEND_PATH/.env"
echo "🔄 Variable VITE_API_BASE actualizada en $FRONTEND_PATH/.env"

# === RECONSTRUIR FRONTEND ===
cd "$FRONTEND_PATH" || exit
echo "🏗️ Construyendo proyecto Vue..."
npm run build || { echo "❌ Error al construir el frontend"; exit 1; }

# === COPIAR ARCHIVOS AL SERVIDOR ===
echo "🚀 Desplegando en $DEPLOY_PATH ..."
sudo rm -rf "$DEPLOY_PATH/*"
sudo cp -r dist/* "$DEPLOY_PATH/"

# === REINICIAR APACHE ===
echo "🔄 Reiniciando Apache..."
sudo systemctl restart apache2

echo "🎉 ¡Despliegue completado! Ahora tu frontend apunta a: $NGROK_URL"
