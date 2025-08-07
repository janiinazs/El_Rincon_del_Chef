import { createRouter, createWebHistory } from 'vue-router'

// Vistas
import HomeView from '../views/HomeView.vue'
import LoginView from '../views/LoginView.vue'
import RegisterView from '../views/RegisterView.vue'
import RecetasView from '../views/RecetasView.vue'
import CrearRecetaView from '../views/CrearRecetaView.vue'
import PerfilView from '../views/PerfilView.vue'
import VerRecetaView from '../views/VerRecetaView.vue'
import EditarPerfilView from '../views/EditarPerfilView.vue'
import EditarRecetaView from '../views/EditarRecetaView.vue'

import { getToken } from '../utils/auth.js'

const routes = [
  {
    path: '/',
    name: 'inicio',
    component: HomeView
  },
  {
    path: '/login',
    name: 'login',
    component: LoginView
  },
  {
    path: '/register',
    name: 'register',
    component: RegisterView
  },
  {
    path: '/recetas',
    name: 'recetas',
    component: RecetasView
  },
  {
    path: '/crear',
    name: 'crear-receta',
    component: CrearRecetaView,
    meta: { requiresAuth: true }
  },
  {
    path: '/perfil',
    name: 'perfil',
    component: PerfilView,
    meta: { requiresAuth: true }
  },
  {
    path: '/editar-perfil',
    name: 'editar-perfil',
    component: EditarPerfilView,
    meta: { requiresAuth: true }
  },
  {
    path: '/receta/:id',
    name: 'ver-receta',
    component: VerRecetaView,
    props: true
  },
  {
    path: '/editar-receta/:id',
    name: 'editar-receta',
    component: EditarRecetaView,
    props: true,
    meta: { requiresAuth: true }
  }
]

const router = createRouter({
  history: createWebHistory('/FRecetario/'), // se mantiene aquí
  routes
})

// Middleware de autenticación
router.beforeEach((to, from, next) => {
  const token = getToken()
  const requiereAuth = to.matched.some(route => route.meta.requiresAuth)

  if (requiereAuth && !token) {
    next({ name: 'login' })
  } else {
    next()
  }
})

export default router
