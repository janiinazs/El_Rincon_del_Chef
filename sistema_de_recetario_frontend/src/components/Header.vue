<template>
  <header class="header">
    <nav class="nav">
      <div class="nav-left">
        <router-link to="/" class="logo">🍲 El Rincón del Chef</router-link>
        <router-link to="/recetas" class="nav-link">Recetas</router-link>
        <router-link v-if="usuario" to="/crear" class="nav-link">Crear receta</router-link>
      </div>

      <div class="nav-right">
        <template v-if="!usuario">
          <router-link to="/login" class="nav-link">Iniciar sesión</router-link>
          <router-link to="/register" class="nav-link">Registrarse</router-link>
        </template>

        <template v-else>
          <span class="welcome-msg">Bienvenido, <strong>{{ usuario.nombre }}</strong></span>
          <router-link to="/perfil" class="nav-link">Perfil</router-link>
          <button @click="logout" class="logout-btn">Cerrar sesión</button>
        </template>
      </div>
    </nav>
  </header>
</template>

<script setup>
import { inject } from 'vue'
import { useRouter } from 'vue-router'

// Accedemos a la variable global reactiva proporcionada desde App.vue
const usuario = inject('usuarioGlobal')

const router = useRouter()

function logout() {
  localStorage.removeItem('token')
  localStorage.removeItem('usuario')
  router.push({ name: 'login' })
  location.reload() // o puedes forzar recarga del router si prefieres
}
</script>

<style scoped>
.header {
  background-color: #e55a00;
  color: white;
  padding: 14px 24px;
  border-bottom-left-radius: 10px;
  border-bottom-right-radius: 10px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}

.nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
}

.nav-left,
.nav-right {
  display: flex;
  align-items: center;
  gap: 16px;
}

.logo {
  font-weight: bold;
  font-size: 1.2rem;
  color: white;
  text-decoration: none;
}

.nav-link {
  color: white;
  text-decoration: none;
  font-size: 0.95rem;
  transition: all 0.2s ease;
}

.nav-link:hover {
  text-decoration: underline;
  opacity: 0.9;
}

.logout-btn {
  background: transparent;
  border: none;
  color: white;
  cursor: pointer;
  font-size: 0.95rem;
  transition: opacity 0.2s;
}

.logout-btn:hover {
  text-decoration: underline;
  opacity: 0.9;
}

.welcome-msg {
  font-size: 0.9rem;
}
</style>
