import { createApp } from 'vue'
import App from './App.vue'
import router from './router'

import './index.css' // Aunque no uses Tailwind, lo mantenemos para estilos globales

createApp(App).use(router).mount('#app')
