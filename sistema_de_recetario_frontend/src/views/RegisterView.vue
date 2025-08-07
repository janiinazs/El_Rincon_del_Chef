<template>
  <div class="register-wrapper">
    <div class="register-card">
      <h1 class="titulo">El Rincón del Chef</h1>
      <p class="subtitulo">Crea tu cuenta y comparte tus mejores recetas ✨</p>

      <form @submit.prevent="registrar">
        <label class="label" for="nombre">Nombre completo</label>
        <input
          id="nombre"
          v-model="nombre"
          type="text"
          placeholder="Juan Pérez"
          required
          class="input"
        />

        <label class="label" for="correo">Correo electrónico</label>
        <input
          id="correo"
          v-model="correo"
          type="email"
          placeholder="chef@ejemplo.com"
          required
          class="input"
        />

        <label class="label" for="contrasena">Contraseña</label>
        <input
          id="contrasena"
          v-model="contrasena"
          type="password"
          placeholder="••••••••"
          required
          class="input"
        />

        <button type="submit" class="btn">Crear cuenta</button>

        <p v-if="error" class="error-msg">❌ {{ error }}</p>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/axios'

const nombre = ref('')
const correo = ref('')
const contrasena = ref('')
const error = ref('')
const router = useRouter()

async function registrar() {
  error.value = ''
  try {
    await api.post('/register', {
      nombre: nombre.value,
      correo: correo.value,
      contrasena: contrasena.value,
      id_rol: 2,
      id_estado: 1
    })

    router.push('/login')
  } catch (err) {
    if (err.response?.data?.message) {
      error.value = err.response.data.message
    } else {
      error.value = 'No se pudo registrar el usuario'
    }
    console.error('Error al registrar:', err)
  }
}
</script>

<style scoped>
.register-wrapper {
  background: #fff7ec;
  min-height: calc(100vh - 60px); /* Ajusta si tienes navbar fija */
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
}

.register-card {
  background: white;
  padding: 40px 30px;
  border-radius: 16px;
  width: 100%;
  max-width: 400px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
  text-align: left;
}

.titulo {
  text-align: center;
  color: #e55a00;
  font-size: 1.8rem;
  margin-bottom: 6px;
  font-weight: 700;
}

.subtitulo {
  text-align: center;
  font-size: 0.95rem;
  color: #666;
  margin-bottom: 25px;
}

.label {
  display: block;
  margin-bottom: 6px;
  font-weight: 600;
  font-size: 0.92rem;
  color: #333;
}

.input {
  width: 100%;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 10px;
  margin-bottom: 20px;
  font-size: 15px;
  transition: border 0.3s ease;
}

.input:focus {
  border-color: #e55a00;
  outline: none;
}

.btn {
  background: #e55a00;
  color: white;
  border: none;
  padding: 12px;
  font-size: 16px;
  width: 100%;
  border-radius: 10px;
  cursor: pointer;
  transition: background 0.3s ease;
}

.btn:hover {
  background: #d14e00;
}

.error-msg {
  color: #d9534f;
  font-size: 0.9rem;
  text-align: center;
  margin-top: 15px;
}
</style>
