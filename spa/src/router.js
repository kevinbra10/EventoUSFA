import { createRouter, createWebHistory } from 'vue-router'
import EventosView from './views/EventosView.vue'
import UsuariosView from './views/UsuariosView.vue'

export default createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', name: 'proximos', component: EventosView },
    { path: '/pasados', name: 'pasados', component: EventosView },
    { path: '/mis-inscripciones', name: 'mios', component: EventosView },
    { path: '/usuarios', name: 'usuarios', component: UsuariosView },
  ],
})
