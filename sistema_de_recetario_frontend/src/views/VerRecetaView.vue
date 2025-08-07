<template>
  <div v-if="receta" class="receta-container">
    <h2 class="receta-titulo">🍽️ {{ receta.titulo }}</h2>

    <div class="receta-imagen" v-if="receta.imagen_url">
      <img :src="receta.imagen_url" alt="Imagen receta" />
    </div>

    <p class="receta-descripcion">{{ receta.descripcion }}</p>

    <button @click="toggleMeGusta" class="btn-like">
      {{ haDadoLike ? '💔 Quitar me gusta' : '❤️ Me gusta' }} ({{ receta.megustas?.length || 0 }})
    </button>

    <!-- Ingredientes -->
    <section class="seccion">
      <h3>🥬 Ingredientes</h3>
      <ul class="lista-ingredientes">
        <li v-for="ing in receta.ingredientes" :key="ing.id_ingrediente">
          🧂 {{ ing.nombre }} - {{ ing.pivot?.cantidad }}
        </li>
      </ul>
    </section>

    <!-- Pasos -->
    <section class="seccion">
      <h3>📋 Pasos</h3>
      <ol class="lista-pasos">
        <li v-for="(paso, index) in receta.pasos" :key="index">
          <p><strong>Paso {{ index + 1 }}:</strong> {{ paso.descripcion }}</p>
          <div v-if="paso.imagen_url" class="paso-imagen">
            <img :src="paso.imagen_url" />
          </div>
        </li>
      </ol>
    </section>

    <!-- Comentarios -->
    <section class="seccion">
      <h3>💬 Comentarios</h3>

      <div
        class="comentario"
        v-for="comentario in receta.comentarios"
        :key="comentario.id_comentario"
      >
        <strong>{{ comentario.usuario?.nombre || 'Anónimo' }}:</strong>
        <p>{{ comentario.texto }}</p>
      </div>

      <textarea
        v-model="nuevoComentario"
        class="textarea"
        placeholder="Escribe un comentario..."
      ></textarea>
      <button class="btn-comentario" @click="publicarComentario">
        Enviar comentario
      </button>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '../services/axios.js'
import { getToken, getUsuario } from '../utils/auth.js'

const route = useRoute()
const id = route.params.id
const receta = ref(null)
const nuevoComentario = ref('')
const haDadoLike = ref(false)

async function cargarReceta() {
  const token = getToken()
  const usuarioId = getUsuario()?.id_usuario

  const res = await api.get(`/recetas/${id}`, {
    headers: { Authorization: `Bearer ${token}` }
  })

  receta.value = res.data
  haDadoLike.value = res.data.megustas?.some(m => m.id_usuario === usuarioId)
}

async function publicarComentario() {
  if (!nuevoComentario.value.trim()) return alert('Comentario vacío')

  await api.post(`/comentarios`, {
    id_receta: id,
    texto: nuevoComentario.value
  }, {
    headers: { Authorization: `Bearer ${getToken()}` }
  })

  nuevoComentario.value = ''
  await cargarReceta()
}

async function toggleMeGusta() {
  const method = haDadoLike.value ? 'delete' : 'post'
  await api({
    method,
    url: `/recetas/${id}/me-gusta`,
    headers: { Authorization: `Bearer ${getToken()}` }
  })
  await cargarReceta()
}

onMounted(cargarReceta)
</script>

<style scoped>
.receta-container {
  max-width: 800px;
  margin: auto;
  padding: 20px;
  font-family: 'Segoe UI', sans-serif;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 0 12px rgba(0, 0, 0, 0.05);
}

.receta-titulo {
  color: #e66400;
  font-size: 32px;
  text-align: center;
  margin-bottom: 15px;
}

.receta-imagen img {
  width: 100%;
  max-height: 400px;
  object-fit: cover;
  border-radius: 8px;
  border: 2px solid #eee;
  margin: auto;
  display: block;
}

.receta-descripcion {
  font-size: 18px;
  margin-top: 15px;
  text-align: center;
  color: #444;
}

.btn-like {
  display: block;
  background-color: #ff7b00;
  color: white;
  padding: 10px 18px;
  margin: 20px auto;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
  transition: background 0.3s ease;
}
.btn-like:hover {
  background-color: #e66400;
}

.seccion {
  margin-top: 30px;
}

.seccion h3 {
  color: #e66400;
  margin-bottom: 10px;
  border-bottom: 2px solid #ffd1a4;
  padding-bottom: 5px;
}

.lista-ingredientes li,
.lista-pasos li {
  margin-bottom: 8px;
  font-size: 16px;
}

.paso-imagen img {
  width: 100%;
  max-width: 300px;
  border-radius: 6px;
  margin-top: 8px;
  border: 1px solid #ccc;
}

.comentario {
  background-color: #f9f9f9;
  border-left: 4px solid #ffa24d;
  padding: 10px;
  margin-bottom: 10px;
  border-radius: 4px;
}

.textarea {
  width: 100%;
  height: 80px;
  padding: 10px;
  font-size: 15px;
  border: 1px solid #ccc;
  border-radius: 6px;
  margin-top: 10px;
  resize: vertical;
}

.btn-comentario {
  margin-top: 10px;
  background-color: #e66400;
  color: white;
  padding: 8px 20px;
  border: none;
  font-weight: bold;
  border-radius: 5px;
  cursor: pointer;
}
.btn-comentario:hover {
  background-color: #c75100;
}
</style>
