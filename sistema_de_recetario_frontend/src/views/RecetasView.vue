<template>
  <div class="recetas-container">
    <h2 class="titulo-seccion">📖 Recetas disponibles</h2>

    <div v-if="recetas.length === 0" class="mensaje-carga">Cargando recetas...</div>

    <div class="grid-recetas">
      <div v-for="receta in recetas" :key="receta.id_receta" class="card-receta">
        <img
          v-if="receta.imagen_url"
          :src="receta.imagen_url"
          alt="Imagen de la receta"
          class="imagen-receta"
        />

        <h3 class="titulo-receta">{{ receta.titulo }}</h3>
        <p class="descripcion">{{ receta.descripcion }}</p>

        <!-- 👤 Información del autor -->
        <div v-if="receta.usuario" class="autor-receta">
          <img
            v-if="receta.usuario.foto_url"
            :src="receta.usuario.foto_url"
            alt="Foto de perfil"
            class="avatar-autor"
          />
          <div class="info-autor">
            <strong>{{ receta.usuario.nombre }}</strong>
            <p>{{ receta.usuario.correo }}</p>
          </div>
        </div>

        <router-link :to="`/receta/${receta.id_receta}`" class="boton-ver">
          Ver receta
        </router-link>

        <!-- Mostrar solo si es la receta del usuario actual -->
        <div
          v-if="usuario && usuario.id_usuario === receta.usuario?.id_usuario"
          class="acciones-receta"
        >
          <router-link :to="`/editar-receta/${receta.id_receta}`" class="btn-accion editar">
            🖊️ Editar
          </router-link>
          <button @click="eliminarReceta(receta.id_receta)" class="btn-accion eliminar">
            🗑️ Eliminar
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/axios'
import { getToken, getUsuario } from '../utils/auth.js'

const recetas = ref([])
const usuario = ref(getUsuario())

onMounted(async () => {
  try {
    const response = await api.get('/recetas', {
      headers: {
        Authorization: `Bearer ${getToken()}`
      }
    })
    recetas.value = response.data
  } catch (error) {
    console.error('Error al cargar recetas:', error)
  }
})

async function eliminarReceta(id) {
  if (!confirm('¿Seguro que quieres eliminar esta receta?')) return
  try {
    await api.delete(`/recetas/${id}`, {
      headers: {
        Authorization: `Bearer ${getToken()}`
      }
    })
    recetas.value = recetas.value.filter(r => r.id_receta !== id)
  } catch (error) {
    console.error('Error al eliminar la receta:', error)
    alert('Hubo un error al eliminar la receta')
  }
}
</script>

<style scoped>
.recetas-container {
  padding: 30px 20px;
}

.titulo-seccion {
  text-align: center;
  font-size: 1.8rem;
  color: #e55a00;
  margin-bottom: 30px;
}

.mensaje-carga {
  text-align: center;
  color: #888;
  font-size: 1rem;
}

.grid-recetas {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: center;
}

.card-receta {
  background-color: #fff7f0;
  border-radius: 12px;
  width: 280px;
  padding: 16px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
  transition: transform 0.2s;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.card-receta:hover {
  transform: translateY(-4px);
}

.imagen-receta {
  width: 100%;
  height: 170px;
  object-fit: cover;
  border-radius: 8px;
  margin-bottom: 12px;
}

.titulo-receta {
  font-size: 1.1rem;
  color: #e55a00;
  margin-bottom: 6px;
  text-align: center;
}

.descripcion {
  font-size: 0.95rem;
  color: #444;
  text-align: center;
  margin-bottom: 10px;
}

.autor-receta {
  display: flex;
  align-items: center;
  background-color: #fff3e5;
  padding: 8px;
  border-radius: 8px;
  margin-bottom: 10px;
  width: 100%;
  gap: 10px;
}

.avatar-autor {
  width: 40px;
  height: 40px;
  border-radius: 9999px;
  object-fit: cover;
  border: 1px solid #ddd;
}

.info-autor {
  font-size: 0.85rem;
  color: #333;
}

.info-autor p {
  font-size: 0.75rem;
  margin: 0;
  color: #666;
}

.boton-ver {
  background-color: #e55a00;
  color: white;
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 6px;
  font-size: 0.85rem;
  transition: background 0.3s;
  margin-bottom: 10px;
}

.boton-ver:hover {
  background-color: #c84e00;
}

.acciones-receta {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-top: 0;
}

.btn-accion {
  padding: 6px 12px;
  font-size: 0.85rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  text-decoration: none;
  color: white;
  transition: background 0.3s ease;
}

.btn-accion.editar {
  background-color: #007bff;
}

.btn-accion.editar:hover {
  background-color: #0069d9;
}

.btn-accion.eliminar {
  background-color: #dc3545;
}

.btn-accion.eliminar:hover {
  background-color: #dc3545;
}
</style>

