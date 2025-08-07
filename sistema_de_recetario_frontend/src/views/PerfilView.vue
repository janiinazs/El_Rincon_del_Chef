<template>
  <div class="perfil-page">
    <div class="perfil-card">
      <h2 class="nombre">{{ usuario?.nombre }}</h2>
      <p class="correo">{{ usuario?.correo }}</p>
      <p class="bio">{{ usuario?.biografia || 'Biografía no disponible.' }}</p>

      <div class="stats">
        <span><strong>{{ recetas.length }}</strong> Publicaciones</span>
        <span><strong>{{ seguidores.length }}</strong> Seguidores</span>
        <span><strong>{{ siguiendo.length }}</strong> Siguiendo</span>
      </div>

      <div class="acciones">
        <router-link to="/crear" class="boton-publicar">➕ Publicar receta</router-link>
        <router-link to="/editar-perfil" class="boton-editar">✏️ Editar perfil</router-link>
      </div>
    </div>

    <div class="publicaciones-box">
      <h3>📂 Mis publicaciones</h3>
      <div v-if="recetas.length === 0" class="aviso">No tienes recetas aún.</div>
      <div class="grid-recetas">
        <div v-for="receta in recetas" :key="receta.id_receta" class="card-receta">
          <img v-if="receta.imagen_url" :src="receta.imagen_url" />
          <h4>{{ receta.titulo }}</h4>
          <p>{{ receta.descripcion }}</p>

          <router-link :to="`/receta/${receta.id_receta}`" class="btn-ver">Ver receta</router-link>
          <router-link :to="`/editar-receta/${receta.id_receta}`" class="btn-editar">✏️ Editar</router-link>
          <button @click="eliminarReceta(receta.id_receta)" class="btn-eliminar">🗑️ Eliminar</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/axios'
import { getUsuario, getToken } from '../utils/auth.js'

const usuario = ref({})
const recetas = ref([])
const seguidores = ref([])
const siguiendo = ref([])

onMounted(async () => {
  try {
    const token = getToken()
    const u = localStorage.getItem('usuario')
    if (u) {
      usuario.value = JSON.parse(u)
    }

    const recRes = await api.get('/recetas', {
      headers: { Authorization: `Bearer ${token}` }
    })
    recetas.value = recRes.data.filter(r => r.id_usuario === usuario.value.id_usuario)

    const segRes = await api.get(`/usuarios/${usuario.value.id_usuario}/seguidores`, {
      headers: { Authorization: `Bearer ${token}` }
    })
    seguidores.value = segRes.data

    const sigRes = await api.get(`/usuarios/${usuario.value.id_usuario}/siguiendo`, {
      headers: { Authorization: `Bearer ${token}` }
    })
    siguiendo.value = sigRes.data

  } catch (err) {
    console.error('Error al cargar datos del perfil:', err)
  }
})

async function eliminarReceta(id) {
  if (confirm('¿Estás seguro de que deseas eliminar esta receta?')) {
    try {
      await api.delete(`/recetas/${id}`, {
        headers: { Authorization: `Bearer ${getToken()}` }
      })
      recetas.value = recetas.value.filter(r => r.id_receta !== id)
    } catch (error) {
      alert('Error al eliminar la receta.')
      console.error(error)
    }
  }
}
</script>

<style scoped>
.perfil-page {
  background: #fff7ec;
  min-height: 100vh;
  padding: 40px 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.perfil-card {
  background: white;
  padding: 30px 40px;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
  text-align: center;
  width: 100%;
  max-width: 500px;
  margin-bottom: 40px;
}

.nombre {
  font-size: 1.4rem;
  font-weight: bold;
  margin: 5px 0;
  color: #2c3e50;
}

.correo {
  font-size: 0.95rem;
  color: #555;
  margin-bottom: 8px;
}

.bio {
  font-size: 0.9rem;
  color: #777;
  margin-bottom: 16px;
}

.stats {
  display: flex;
  justify-content: center;
  gap: 30px;
  font-size: 0.9rem;
  color: #444;
  margin-bottom: 20px;
}

.acciones {
  display: flex;
  justify-content: center;
  gap: 16px;
  margin-top: 20px;
  flex-wrap: wrap;
}

.boton-publicar,
.boton-editar {
  background-color: #e67e22;
  color: white;
  padding: 10px 18px;
  border-radius: 8px;
  font-size: 0.9rem;
  text-decoration: none;
  font-weight: 500;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  transition: background 0.3s ease;
}

.boton-publicar:hover,
.boton-editar:hover {
  background-color: #ea580c;
}

.publicaciones-box {
  background: white;
  padding: 24px;
  border-radius: 10px;
  width: 100%;
  max-width: 900px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
}

.aviso {
  color: #d9534f;
  margin-top: 8px;
}

.grid-recetas {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  margin-top: 16px;
  justify-content: center;
}

.card-receta {
  background-color: #fff7f0;
  padding: 16px;
  border-radius: 10px;
  width: 240px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
  text-align: center;
}

.card-receta img {
  width: 100%;
  height: 140px;
  object-fit: cover;
  border-radius: 8px;
  margin-bottom: 10px;
}

.btn-ver,
.btn-editar,
.btn-eliminar {
  display: inline-block;
  margin-top: 8px;
  margin-right: 6px;
  padding: 6px 10px;
  border-radius: 6px;
  font-size: 0.85rem;
  cursor: pointer;
  text-decoration: none;
  font-weight: 500;
}

.btn-ver {
  background: #e67e22;
  color: white;
}

.btn-ver:hover {
  background: #d35400;
}

.btn-editar {
  background: #f39c12;
  color: white;
}

.btn-editar:hover {
  background: #d68910;
}

.btn-eliminar {
  background: #e74c3c;
  color: white;
  border: none;
}

.btn-eliminar:hover {
  background: #c0392b;
}
</style>
