<template>
  <div class="login-wrapper">
    <div class="login-card">
      <h1 class="titulo">El Rincón del Chef</h1>
      <p class="subtitulo">Iniciar sesión para saborear lo mejor 👨‍🍳</p>

      <form @submit.prevent="login">
        <label for="correo" class="label">Correo electrónico</label>
        <input
          id="correo"
          v-model="correo"
          type="email"
          placeholder="chef@ejemplo.com"
          required
          class="input"
        />

        <label for="contrasena" class="label">Contraseña</label>
        <input
          id="contrasena"
          v-model="contrasena"
          type="password"
          placeholder="••••••••"
          required
          class="input"
        />

        <button type="submit" class="btn">Iniciar sesión</button>

        <p v-if="error" class="error-msg">❌ {{ error }}</p>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/axios'

const correo = ref('')
const contrasena = ref('')
const error = ref('')
const router = useRouter()

async function login() {
  error.value = ''
  try {
    const res = await api.post('/login', {
      correo: correo.value,
      contrasena: contrasena.value
    })

    // Guardamos token y usuario
    localStorage.setItem('token', res.data.token)
    localStorage.setItem('usuario', JSON.stringify(res.data.usuario))

    // Redirige internamente a la ruta 'inicio' (HomeView.vue)
    router.push({ name: 'inicio' })
  } catch (e) {
    error.value = 'Credenciales incorrectas'
    console.error('Error de login:', e)
  }
}
</script>

<style scoped>
.login-wrapper {
  background: #fff7ec;
  min-height: calc(100vh - 60px);
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
}

.login-card {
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
