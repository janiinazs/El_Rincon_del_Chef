<template>
  <Header />
  <main style="padding: 20px;">
    <router-view />
  </main>
</template>

<script setup>
import Header from './components/Header.vue'
import { ref, onMounted, provide } from 'vue'

// Variable reactiva global del usuario
const usuario = ref(null)

// Al montar el componente, intenta recuperar el usuario del localStorage
onMounted(() => {
  const stored = localStorage.getItem('usuario')
  if (stored) {
    usuario.value = JSON.parse(stored)
  }
})

// Hacemos disponible el usuario para otros componentes como Header.vue
provide('usuarioGlobal', usuario)
</script>
