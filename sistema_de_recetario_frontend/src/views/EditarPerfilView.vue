<template> 
  <div style="background: #fff8ef; min-height: 100vh; padding: 40px 20px;">
    <div style="max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 8px rgba(0,0,0,0.05);">
      <h2 style="color: #e67e22; margin-bottom: 20px; text-align: center;">
        👤 Editar Perfil
      </h2>

      <form @submit.prevent="guardarCambios">
        <div style="margin-bottom: 15px;">
          <label><strong>Nombre:</strong></label>
          <input v-model="form.nombre" type="text" required
            style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;" />
        </div>

        <div style="margin-bottom: 15px;">
          <label><strong>Correo:</strong></label>
          <input v-model="form.correo" type="email" required
            style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;" />
        </div>

        <div style="text-align: center;">
          <button type="submit"
            style="padding: 12px 24px; background-color: #27ae60; color: white; font-weight: bold; border: none; border-radius: 8px; cursor: pointer;">
            💾 Guardar cambios
          </button>
        </div>
      </form>

      <p v-if="mensaje" style="margin-top: 20px; color: green; text-align: center;">✅ {{ mensaje }}</p>
      <p v-if="error" style="margin-top: 20px; color: red; text-align: center;">❌ {{ error }}</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { getToken, getUsuario } from '../utils/auth'

const form = ref({ nombre: '', correo: '' })
const mensaje = ref('')
const error = ref('')
const usuario = getUsuario()

onMounted(async () => {
  try {
    const res = await axios.get(`http://localhost:8000/api/usuarios/${usuario.id_usuario}`)
    form.value.nombre = res.data.nombre
    form.value.correo = res.data.correo
  } catch (err) {
    error.value = 'Error al cargar los datos del perfil'
  }
})

async function guardarCambios() {
  try {
    const formData = new FormData()
    formData.append('nombre', form.value.nombre)
    formData.append('correo', form.value.correo)

    await axios.post(`http://localhost:8000/api/usuarios/${usuario.id_usuario}?_method=PUT`, formData, {
      headers: {
        Authorization: `Bearer ${getToken()}`,
        'Content-Type': 'multipart/form-data'
      }
    })

    const userUpdated = await axios.get('http://localhost:8000/api/usuarios/' + usuario.id_usuario)
    localStorage.setItem('usuario', JSON.stringify(userUpdated.data))

    window.location.href = '/perfil'
    error.value = ''
  } catch (err) {
    console.error(err)
    mensaje.value = ''
    error.value = 'No se pudo actualizar el perfil'
  }
}
</script>
