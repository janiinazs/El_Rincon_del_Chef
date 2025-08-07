<template>
  <div class="container">
    <h2 class="titulo">✏️ Editar receta</h2>

    <form @submit.prevent="actualizarReceta" enctype="multipart/form-data" class="formulario">
      <label>Título:</label>
      <input v-model="titulo" type="text" required class="input" />

      <label>Descripción:</label>
      <textarea v-model="descripcion" rows="3" class="input"></textarea>

      <label>Imagen principal:</label>
      <input @change="handleImagen" type="file" accept="image/*" class="input-file" />
      <img v-if="previewImagen" :src="previewImagen" class="preview-img" />

      <h3 class="subtitulo">🥬 Ingredientes</h3>
      <div v-for="(ing, index) in ingredientesForm" :key="index" class="ingrediente-item">
        <select v-model="ing.id_ingrediente" required>
          <option disabled value="">Seleccione</option>
          <option v-for="op in ingredientesDisponibles" :key="op.id_ingrediente" :value="op.id_ingrediente">
            {{ op.nombre }}
          </option>
        </select>
        <input v-model="ing.cantidad" placeholder="Cantidad (ej: 1 taza)" required />
        <button type="button" @click="quitarIngrediente(index)" class="btn-quitar">✖</button>
      </div>
      <button type="button" @click="agregarIngrediente" class="btn-anadir">➕ Añadir ingrediente</button>

      <h3 class="subtitulo">📋 Pasos</h3>
      <div v-for="(paso, index) in pasosForm" :key="index" class="paso-item">
        <textarea v-model="paso.descripcion" rows="2" placeholder="Describe el paso..." required></textarea>
        <input @change="handlePasoImagen($event, index)" type="file" accept="image/*" />
        <img v-if="paso.imagen_url" :src="paso.imagen_url" class="preview-img" />
        <button type="button" @click="quitarPaso(index)" class="btn-quitar">✖</button>
      </div>
      <button type="button" @click="agregarPaso" class="btn-anadir">➕ Añadir paso</button>

      <div class="submit-container">
        <button type="submit" class="btn-publicar">💾 Actualizar receta</button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'
import { getToken } from '../utils/auth.js'

const route = useRoute()
const router = useRouter()
const id = route.params.id

const titulo = ref('')
const descripcion = ref('')
const imagen = ref(null)
const previewImagen = ref('')
const ingredientesDisponibles = ref([])
const ingredientesForm = ref([])
const pasosForm = ref([])

function handleImagen(e) {
  imagen.value = e.target.files[0]
  previewImagen.value = URL.createObjectURL(imagen.value)
}

function agregarIngrediente() {
  ingredientesForm.value.push({ id_ingrediente: '', cantidad: '' })
}

function quitarIngrediente(index) {
  ingredientesForm.value.splice(index, 1)
}

function agregarPaso() {
  pasosForm.value.push({ descripcion: '', imagen: null })
}

function quitarPaso(index) {
  pasosForm.value.splice(index, 1)
}

function handlePasoImagen(e, index) {
  pasosForm.value[index].imagen = e.target.files[0]
}

onMounted(async () => {
  try {
    const token = getToken()

    const recetaRes = await axios.get(`http://localhost:8000/api/recetas/${id}`, {
      headers: { Authorization: `Bearer ${token}` }
    })
    const receta = recetaRes.data
    titulo.value = receta.titulo
    descripcion.value = receta.descripcion
    previewImagen.value = receta.imagen_url

    const ingRes = await axios.get(`http://localhost:8000/api/ingredientes-receta/${id}`, {
      headers: { Authorization: `Bearer ${token}` }
    })
    ingredientesForm.value = ingRes.data

    const pasosRes = await axios.get(`http://localhost:8000/api/pasos-receta/${id}`, {
      headers: { Authorization: `Bearer ${token}` }
    })
    pasosForm.value = pasosRes.data

    const disponibles = await axios.get('http://localhost:8000/api/ingredientes')
    ingredientesDisponibles.value = disponibles.data

  } catch (err) {
    console.error('Error al cargar receta', err)
  }
})

async function actualizarReceta() {
  const token = getToken()
  const formData = new FormData()
  formData.append('titulo', titulo.value)
  formData.append('descripcion', descripcion.value)
  if (imagen.value) formData.append('imagen', imagen.value)
  formData.append('_method', 'PUT')

  try {
    await axios.post(`http://localhost:8000/api/recetas/${id}`, formData, {
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'multipart/form-data'
      }
    })

    await axios.put(`http://localhost:8000/api/ingredientes-receta/${id}`, {
      ingredientes: ingredientesForm.value
    }, {
      headers: { Authorization: `Bearer ${token}` }
    })

    const pasosPayload = new FormData()
    pasosPayload.append('id_receta', id)
    pasosForm.value.forEach((p, i) => {
      pasosPayload.append(`pasos[${i}][descripcion]`, p.descripcion)
      if (p.imagen) pasosPayload.append(`pasos[${i}][imagen]`, p.imagen)
    })

    await axios.post(`http://localhost:8000/api/pasos-receta/${id}?_method=PUT`, pasosPayload, {
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'multipart/form-data'
      }
    })

    alert('✅ Receta actualizada correctamente')
    router.push('/perfil')
  } catch (err) {
    console.error('Error al actualizar receta', err)
    alert('❌ Error al actualizar receta')
  }
}
</script>

<style scoped>
.container {
  max-width: 800px;
  margin: auto;
  padding: 30px;
  background: #fff;
  border-radius: 10px;
  font-family: 'Segoe UI', sans-serif;
  box-shadow: 0 0 12px rgba(0, 0, 0, 0.05);
}

.titulo {
  color: orange;
  font-size: 28px;
  margin-bottom: 20px;
}

.subtitulo {
  color: #e55a00;
  margin-top: 25px;
  margin-bottom: 10px;
  font-size: 20px;
}

.input,
.input-file,
select,
textarea {
  width: 100%;
  padding: 10px;
  margin-bottom: 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 15px;
}

.ingrediente-item,
.paso-item {
  display: flex;
  flex-direction: column;
  gap: 6px;
  border: 1px solid #eee;
  border-left: 4px solid #ffa04d;
  padding: 10px;
  border-radius: 6px;
  margin-bottom: 12px;
}

.btn-quitar {
  align-self: flex-end;
  background-color: transparent;
  color: red;
  font-size: 18px;
  border: none;
  cursor: pointer;
}

.btn-anadir {
  margin-top: 5px;
  background-color: #ffa04d;
  color: white;
  padding: 6px 12px;
  font-size: 14px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.btn-anadir:hover {
  background-color: #e57f1f;
}

.submit-container {
  text-align: center;
  margin-top: 30px;
}

.btn-publicar {
  background-color: orange;
  color: white;
  padding: 12px 28px;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
}

.btn-publicar:hover {
  background-color: darkorange;
}

.preview-img {
  width: 100%;
  max-height: 200px;
  object-fit: cover;
  border-radius: 6px;
  margin-bottom: 10px;
}
</style>
