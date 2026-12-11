<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api } from './services/api.js'

const events = ref([])
const catalog = ref({ lugares: [], categorias: [] })
const loading = ref(true)
const error = ref('')
const notice = ref('')
const search = ref('')
const category = ref('')
const panel = ref(null) // { type: 'form' | 'join' | 'delete', event }
const form = reactive({})
const user = ref(null)
const route = useRoute()
const router = useRouter()
const tab = computed(() => route.name)
const users = ref([])
const today = new Date().toLocaleDateString('en-CA')
const has = (...r) => user.value?.roles.some((x) => r.includes(x))

async function act(fn) {
  try { await fn(); await load() } catch (e) { notice.value = e.message }
}
const join = (e) => act(() => api(`/events/${e.id}/registros`, e.inscrito ? 'DELETE' : 'POST'))
const promote = (u) => act(async () => { await api(`/usuarios/${u.id}/organizador`, 'POST'); await showUsers() })
async function showUsers() { users.value = await api('/usuarios') }
const logout = () => act(async () => { await api('/logout', 'POST'); localStorage.removeItem('token'); user.value = null; router.push('/') })
const formError = ref('')

async function load() {
  error.value = ''
  try {
    const [list, cat] = await Promise.all([api('/events'), api('/catalogos')])
    events.value = list.data
    catalog.value = cat
  } catch (e) {
    error.value = e.message
  } finally {
    loading.value = false
  }
}
onMounted(async () => {
  if (localStorage.token) user.value = await api('/me').catch(() => (localStorage.removeItem('token'), null))
  load()
})

const parse = (d) => new Date(`${d}T00:00:00`)
const format = (d, options) => parse(d).toLocaleDateString('es-BO', options)
const months = computed(() => {
  const groups = {}
  const past = tab.value === 'pasados'
  const sorted = past ? [...events.value].reverse() : events.value
  for (const e of sorted) {
    if (tab.value === 'mios' ? !e.inscrito : (e.event_date < today) !== past) continue
    if (category.value && e.categoria_id !== category.value) continue
    if (!e.title.toLowerCase().includes(search.value.toLowerCase())) continue
    const key = format(e.event_date, { month: 'long', year: 'numeric' })
    ;(groups[key] ||= []).push(e)
  }
  return groups
})

watch([tab, user], () => { if (tab.value === 'usuarios' && has('administrador')) act(showUsers) })
const viewProps = computed(() => tab.value === 'usuarios'
  ? { users: users.value }
  : { months: months.value, loading: loading.value, error: error.value, user: user.value, today })

function open(type, event = null) {
  for (const key of Object.keys(form)) delete form[key]
  if (type === 'form') {
    Object.assign(form, event ?? { title: '', description: '', event_date: '', lugar_id: '', categoria_id: '' })
  }
  if (type === 'login' || type === 'register') Object.assign(form, { name: '', email: '', password: '' })
  formError.value = ''
  notice.value = ''
  panel.value = { type, event }
}

async function submit() {
  const { type, event } = panel.value
  try {
    if (type === 'login' || type === 'register') {
      const session = await api(`/${type}`, 'POST', form)
      localStorage.token = session.token
      user.value = session.user
    } else if (type === 'delete') await api(`/events/${event.id}`, 'DELETE')
    else await api(event ? `/events/${event.id}` : '/events', event ? 'PATCH' : 'POST', form)
    notice.value = { login: 'Sesión iniciada.', register: 'Cuenta creada.', delete: 'Evento eliminado.', form: 'Evento guardado.' }[type]
    panel.value = null
    await load()
  } catch (e) {
    formError.value = e.message
  }
}
</script>

<template>
  <header>
    <div class="wrap">
      <div><h1>Eventos USFA</h1><p>Agenda académica y tecnológica</p></div>
      <div class="actions">
        <template v-if="user">
          <span>{{ user.name }}</span>
          <button v-if="has('administrador', 'organizador')" class="gold" @click="open('form')">Crear evento</button>
          <button @click="logout">Cerrar sesión</button>
        </template>
        <template v-else>
          <button class="gold" @click="open('login')">Iniciar sesión</button>
          <button @click="open('register')">Crear cuenta</button>
        </template>
      </div>
    </div>
  </header>
  <main class="wrap">
    <nav class="tabs" aria-label="Secciones">
      <RouterLink to="/">Próximos</RouterLink>
      <RouterLink to="/pasados">Pasados</RouterLink>
      <RouterLink v-if="user" to="/mis-inscripciones">Mis inscripciones</RouterLink>
      <RouterLink v-if="has('administrador')" to="/usuarios">Usuarios</RouterLink>
    </nav>
    <div v-if="tab !== 'usuarios'" class="filters">
      <input v-model="search" type="search" placeholder="Buscar evento" aria-label="Buscar evento">
      <select v-model="category" aria-label="Categoría">
        <option value="">Todas las categorías</option>
        <option v-for="c in catalog.categorias" :key="c.id" :value="c.id">{{ c.nombre }}</option>
      </select>
    </div>
    <p v-if="notice" role="status" class="box ok">{{ notice }}</p>
    <RouterView v-slot="{ Component }">
      <Transition name="fade" mode="out-in">
        <component :is="Component" :key="$route.path" v-bind="viewProps" @join="join" @open="open" @retry="load" @promote="promote" />
      </Transition>
    </RouterView>
  </main>

  <div v-if="panel" class="overlay" @keydown.esc="panel = null">
    <form class="box" @submit.prevent="submit">
      <template v-if="panel.type === 'form'">
        <h2>{{ panel.event ? 'Editar evento' : 'Crear evento' }}</h2>
        <label>Título <input v-model="form.title" required maxlength="120"></label>
        <label>Descripción <textarea v-model="form.description" rows="3"></textarea></label>
        <label>Fecha <input v-model="form.event_date" type="date" required></label>
        <label>Lugar
          <select v-model="form.lugar_id" required>
            <option v-for="l in catalog.lugares" :key="l.id" :value="l.id">{{ l.nombre }} ({{ l.capacidad }})</option>
          </select>
        </label>
        <label>Categoría
          <select v-model="form.categoria_id" required>
            <option v-for="c in catalog.categorias" :key="c.id" :value="c.id">{{ c.nombre }}</option>
          </select>
        </label>
      </template>
      <template v-else-if="panel.type === 'login' || panel.type === 'register'">
        <h2>{{ panel.type === 'login' ? 'Iniciar sesión' : 'Crear cuenta' }}</h2>
        <label v-if="panel.type === 'register'">Nombre <input v-model="form.name" required></label>
        <label>Correo <input v-model="form.email" type="email" required></label>
        <label>Contraseña <input v-model="form.password" type="password" required minlength="8"></label>
      </template>
      <h2 v-else>¿Eliminar “{{ panel.event.title }}”?</h2>
      <p v-if="formError" role="alert" class="box bad">{{ formError }}</p>
      <div class="actions">
        <button type="submit">{{ { form: 'Guardar', login: 'Entrar', register: 'Registrarme', delete: 'Eliminar' }[panel.type] }}</button>
        <button type="button" class="plain" @click="panel = null">Cancelar</button>
      </div>
    </form>
  </div>
</template>

<style>
:root { --ink: #101a33; --blue: #2446c8; --gold: #ffc533; --line: #e3e8f4; }
body { margin: 0; font-family: Inter, 'Segoe UI', system-ui, sans-serif; background: #f5f7fd; color: var(--ink); }
.wrap { max-width: 72rem; margin: 0 auto; padding: 1.25rem; }
header { background: linear-gradient(120deg, #0d1b4c, #2446c8 70%, #4f6ff0); color: #fff; }
header .wrap { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; padding-block: 3rem; }
header h1 { margin: 0; font-size: clamp(2rem, 6vw, 3.2rem); letter-spacing: -.03em; }
h2::first-letter { text-transform: uppercase; }
.tabs, .filters, .actions { display: flex; gap: .6rem; flex-wrap: wrap; align-items: center; }
.tabs { border-bottom: 1px solid var(--line); margin-bottom: 1.25rem; }
.tabs a { padding: .7rem .9rem; text-decoration: none; color: #56617d; font-weight: 600; border-bottom: 3px solid transparent; }
.tabs a.router-link-exact-active { color: var(--blue); border-color: var(--blue); }
.filters input { flex: 1; min-width: 14rem; }
.grid { display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fill, minmax(18rem, 1fr)); }
.box { background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 1.25rem; }
.card { display: flex; flex-direction: column; box-shadow: 0 8px 24px #1b2a6b12; transition: transform .2s, box-shadow .2s; }
.card:hover { transform: translateY(-4px); box-shadow: 0 14px 32px #1b2a6b26; }
.card h3 { margin: .8rem 0 0; font-size: 1.3rem; }
.card .actions { margin-top: auto; padding-top: 1rem; }
.date { margin: 0 0 .8rem; color: #56617d; }
.date strong { font-size: 2.8rem; color: var(--blue); }
.tag { align-self: flex-start; background: #fff1c7; border-radius: 99px; padding: .2rem .8rem; font-size: .85rem; font-weight: 600; }
progress { width: 100%; height: .5rem; accent-color: var(--blue); }
.ok { border-color: #1f8a4c; } .bad { border-color: #b3261e; color: #8c1d17; }
input, select, textarea, button { font: inherit; padding: .65rem .95rem; border: 1px solid #cbd3e8; border-radius: 10px; background: #fff; }
button { background: var(--blue); border-color: var(--blue); color: #fff; font-weight: 600; cursor: pointer; }
button.plain { background: #fff; color: var(--blue); }
button.gold { background: var(--gold); border-color: var(--gold); color: var(--ink); }
button:disabled { opacity: .5; cursor: not-allowed; }
:focus-visible { outline: 3px solid var(--gold); outline-offset: 2px; }
.overlay { position: fixed; inset: 0; background: #0b1440a6; backdrop-filter: blur(5px); display: grid; place-items: center; padding: 1rem; }
.overlay form { width: min(28rem, 100%); max-height: 90vh; overflow: auto; box-sizing: border-box; }
label { display: grid; gap: .3rem; margin-bottom: .8rem; font-weight: 600; }
.fade-enter-active, .fade-leave-active { transition: opacity .15s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
@media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
</style>
