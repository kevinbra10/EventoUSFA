<script setup>
import { computed, onMounted, ref } from 'vue'
import { api } from '../services/api.js'
import { has, state, toast } from '../store.js'

const users = ref([])
const search = ref('')
const filter = ref('todos')
const pending = ref(null)
const labels = { estudiante: 'Estudiante', organizador: 'Organizador', administrador: 'Administrador' }
const rolOf = (u) => (u.roles.includes('administrador') ? 'administrador' : u.roles.includes('organizador') ? 'organizador' : 'estudiante')

async function fetchUsers() {
  try { users.value = await api('/usuarios') } catch (e) { toast(e.message, 'bad') }
}
onMounted(() => has('administrador') && fetchUsers())

const counts = computed(() => ({
  todos: users.value.length,
  administrador: users.value.filter((u) => rolOf(u) === 'administrador').length,
  organizador: users.value.filter((u) => rolOf(u) === 'organizador').length,
  estudiante: users.value.filter((u) => rolOf(u) === 'estudiante').length,
  inactivos: users.value.filter((u) => !u.activo).length,
}))
const filtered = computed(() => {
  const q = search.value.trim().toLowerCase()
  return users.value.filter((u) =>
    (!q || u.name.toLowerCase().includes(q) || u.email.toLowerCase().includes(q)) &&
    (filter.value === 'todos' || (filter.value === 'inactivos' ? !u.activo : rolOf(u) === filter.value)))
})
const chips = [['todos', 'Todos'], ['administrador', 'Administradores'], ['organizador', 'Organizadores'], ['estudiante', 'Estudiantes'], ['inactivos', 'Desactivados']]

function ask(user, kind, value) { pending.value = { user, kind, value } }
const question = computed(() => {
  const p = pending.value
  if (!p) return ''
  if (p.kind === 'activo') return p.value ? `¿Reactivar la cuenta de ${p.user.name}?` : `¿Desactivar la cuenta de ${p.user.name}? No podrá iniciar sesión.`
  return `¿Cambiar a ${p.user.name} de ${labels[rolOf(p.user)]} a ${labels[p.value]}?`
})
const detail = computed(() => {
  const p = pending.value
  if (p?.kind === 'rol' && rolOf(p.user) === 'organizador') return 'Dejará de poder crear eventos. Los eventos que ya publicó se conservan.'
  if (p?.kind === 'rol' && p.value === 'administrador') return 'Tendrá control total sobre eventos y usuarios.'
  return ''
})
async function confirm() {
  const { user, kind, value } = pending.value
  pending.value = null
  try {
    await api(`/usuarios/${user.id}/${kind}`, kind === 'rol' ? 'PUT' : 'PATCH', kind === 'rol' ? { rol: value } : { activo: value })
    toast('Cambio guardado.')
    await fetchUsers()
  } catch (e) { toast(e.message, 'bad') }
}
</script>

<template>
  <div>
    <p v-if="!has('administrador')" class="empty">Esta sección es solo para administradores.</p>
    <template v-else>
      <div class="filters">
        <input v-model="search" type="search" placeholder="Buscar por nombre o correo" aria-label="Buscar persona">
      </div>
      <div class="chips" role="group" aria-label="Filtrar por rol">
        <button v-for="[key, label] in chips" :key="key" :class="['chip', { on: filter === key }]" :aria-pressed="filter === key" @click="filter = key">
          {{ label }} <b>{{ counts[key === 'inactivos' ? 'inactivos' : key] }}</b>
        </button>
      </div>

      <p v-if="!filtered.length" class="empty">Nadie coincide con esa búsqueda.</p>
      <TransitionGroup v-else name="list" tag="div" class="grid">
        <article v-for="(u, i) in filtered" :key="u.id" class="card" :class="{ off: !u.activo }" :style="{ '--i': i }">
          <div class="row">
            <h3>{{ u.name }}</h3>
            <span v-if="u.id === state.user.id" class="badge hot">Tú</span>
            <span v-else-if="!u.activo" class="badge bad">Desactivada</span>
          </div>
          <p class="muted">{{ u.email }}</p>
          <p><span class="tag">{{ labels[rolOf(u)] }}</span></p>
          <small class="muted">{{ u.eventos }} eventos creados · {{ u.inscripciones }} inscripciones</small>
          <div v-if="u.id !== state.user.id" class="actions">
            <select :value="rolOf(u)" :aria-label="`Rol de ${u.name}`" @change="(e) => { ask(u, 'rol', e.target.value); e.target.value = rolOf(u) }">
              <option v-for="(label, key) in labels" :key="key" :value="key">{{ label }}</option>
            </select>
            <button class="ghost" :class="{ danger: u.activo }" @click="ask(u, 'activo', !u.activo)">{{ u.activo ? 'Desactivar' : 'Reactivar' }}</button>
          </div>
        </article>
      </TransitionGroup>
    </template>

    <Transition name="fade">
      <div v-if="pending" class="overlay" @click.self="pending = null">
        <div class="panel" role="alertdialog" aria-labelledby="q">
          <h2 id="q">{{ question }}</h2>
          <p v-if="detail" class="muted">{{ detail }}</p>
          <div class="actions"><button @click="confirm">Confirmar</button><button class="ghost" @click="pending = null">Cancelar</button></div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<style scoped>
.chips { display: flex; gap: .5rem; flex-wrap: wrap; margin-bottom: 1rem; }
.chip { background: transparent; border-color: var(--line); font-weight: 600; }
.chip.on { background: var(--red); border-color: var(--red); }
.chip b { margin-left: .3rem; opacity: .8; }
.off { opacity: .65; }
</style>
