import { createRouter, createWebHistory } from 'vue-router'
import EventosView from './views/EventosView.vue'
import MisEventosView from './views/MisEventosView.vue'
import AuthView from './views/AuthView.vue'
import UsuariosView from './views/UsuariosView.vue'

const router = createRouter({
  history: createWebHistory(),
  scrollBehavior: () => ({ top: 0 }),
  routes: [
    { path: '/', name: 'proximos', component: EventosView },
    { path: '/pasados', name: 'pasados', component: EventosView },
    { path: '/mis-inscripciones', name: 'mios', component: EventosView, meta: { auth: true } },
    { path: '/mis-eventos', name: 'organizados', component: MisEventosView, meta: { auth: true } },
    { path: '/usuarios', name: 'usuarios', component: UsuariosView, meta: { auth: true } },
    { path: '/cuenta', name: 'cuenta', component: AuthView },
  ],
})
router.beforeEach((to) => (to.meta.auth && !localStorage.token ? { name: 'cuenta' } : true))
export default router
