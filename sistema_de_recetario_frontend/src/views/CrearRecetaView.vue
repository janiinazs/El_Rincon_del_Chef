<template>
  <div class="container">
    <h2 class="titulo">🧑‍🍳 Crear nueva receta</h2>

    <form @submit.prevent="guardarReceta" enctype="multipart/form-data" class="formulario">
      <label>Título:</label>
      <input v-model="titulo" type="text" required class="input" />

      <label>Descripción:</label>
      <textarea v-model="descripcion" rows="3" class="input"></textarea>

      <label>Imagen principal:</label>
      <input @change="handleImagen" type="file" accept="image/*" class="input-file" />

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
        <button type="button" @click="quitarPaso(index)" class="btn-quitar">✖</button>
      </div>
      <button type="button" @click="agregarPaso" class="btn-anadir">➕ Añadir paso</button>

      <div class="submit-container">
        <button type="submit" class="btn-publicar">✅ Publicar receta</button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/axios.js'
import { getToken } from '../utils/auth.js'

const titulo = ref('')
const descripcion = ref('')
const imagen = ref(null)
const ingredientesDisponibles = ref([])
const ingredientesForm = ref([{ id_ingrediente: '', cantidad: '' }])
const pasosForm = ref([{ descripcion: '', imagen: null }])

function handleImagen(event) {
  imagen.value = event.target.files[0]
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

function handlePasoImagen(event, index) {
  pasosForm.value[index].imagen = event.target.files[0]
}

onMounted(async () => {
  try {
    const res = await api.get('/ingredientes')
    ingredientesDisponibles.value = res.data
  } catch (err) {
    alert('❌ Error al cargar ingredientes')
  }
})

async function guardarReceta() {
  const token = getToken()
  if (!token) return alert("⚠️ Debes iniciar sesión")

  const recetaForm = new FormData()
  recetaForm.append('titulo', titulo.value)
  recetaForm.append('descripcion', descripcion.value)
  if (imagen.value) recetaForm.append('imagen', imagen.value)

  try {
    const res = await api.post('/recetas', recetaForm, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    })

    const recetaId = res.data.receta.id_receta

    await api.post('/ingredientes-receta', {
      id_receta: recetaId,
      ingredientes: ingredientesForm.value
    })

    const pasosPayload = new FormData()
    pasosPayload.append('id_receta', recetaId)
    pasosForm.value.forEach((p, i) => {
      pasosPayload.append(`pasos[${i}][descripcion]`, p.descripcion)
      if (p.imagen) pasosPayload.append(`pasos[${i}][imagen]`, p.imagen)
    })

    await api.post('/pasos-receta', pasosPayload, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    })

    alert('✅ Receta publicada correctamente')
    window.location.href = '/recetas'

  } catch (err) {
    console.error(err)
    alert('❌ Error al guardar la receta')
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

.ingrediente-item select,
.ingrediente-item input {
  flex: 1;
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
</style>
