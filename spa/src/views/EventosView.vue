<script setup>
import { computed, ref } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import EventCard from '../components/EventCard.vue'
import { fmt, has, load, state, today } from '../store.js'

const route = useRoute()
const tab = computed(() => route.name)
const search = ref('')
const category = ref('')

const upcoming = computed(() => state.events.filter((e) => e.event_date >= today))
const stats = computed(() => ({
  proximos: upcoming.value.length,
  cupos: upcoming.value.reduce((n, e) => n + Math.max(0, e.capacidad - e.inscritos), 0),
  mios: state.events.filter((e) => e.inscrito && e.event_date >= today).length,
}))
const groups = computed(() => {
  const past = tab.value === 'pasados'
  let list = state.events.filter((e) => (tab.value === 'mios' ? e.inscrito : (e.event_date < today) === past))
  if (past) list = [...list].reverse()
  list = list.filter((e) => (!category.value || e.categoria_id === category.value) && e.title.toLowerCase().includes(search.value.toLowerCase()))
  const map = new Map()
  for (const e of list) {
    const key = fmt(e.event_date, { month: 'long', year: 'numeric' })
    map.set(key, [...(map.get(key) ?? []), e])
  }
  return [...map].map(([label, items]) => ({ label, items }))
})
const empty = computed(() => ({
  proximos: 'No hay eventos próximos con ese filtro.',
  pasados: 'Todavía no hay eventos pasados.',
  mios: 'Aún no te has inscrito en ningún evento.',
})[tab.value])
</script>

<template>
  <div>
    <section v-if="!state.user && tab === 'proximos'" class="how" aria-label="Cómo funciona">
      <div><b>1</b><span>Crea tu cuenta gratis</span></div>
      <div><b>2</b><span>Elige un evento de la agenda</span></div>
      <div><b>3</b><span>Inscríbete con un clic</span></div>
      <RouterLink class="btn" to="/cuenta">Empezar</RouterLink>
    </section>

    <section class="stats">
      <div><strong>{{ stats.proximos }}</strong>eventos próximos</div>
      <div><strong>{{ stats.cupos }}</strong>cupos disponibles</div>
      <div v-if="state.user"><strong>{{ stats.mios }}</strong>tus inscripciones</div>
    </section>

    <div class="filters">
      <input v-model="search" type="search" placeholder="Buscar por nombre" aria-label="Buscar evento">
      <select v-model="category" aria-label="Filtrar por categoría">
        <option value="">Todas las categorías</option>
        <option v-for="c in state.catalog.categorias" :key="c.id" :value="c.id">{{ c.nombre }}</option>
      </select>
    </div>

    <div v-if="state.loading" class="grid"><div v-for="n in 3" :key="n" class="card skeleton"></div></div>
    <div v-else-if="state.error" role="alert" class="alert">{{ state.error }} <button @click="load">Volver a intentar</button></div>
    <div v-else-if="!groups.length" class="empty">
      <p>{{ empty }}</p>
      <RouterLink v-if="tab === 'mios'" class="btn" to="/">Ver eventos próximos</RouterLink>
      <button v-else-if="tab === 'proximos' && has('administrador', 'organizador')" @click="state.panel = { type: 'form' }">Crear el primero</button>
    </div>
    <section v-for="g in groups" v-else :key="g.label">
      <h2 class="month">{{ g.label }}</h2>
      <TransitionGroup name="list" tag="div" class="grid">
        <EventCard v-for="(e, i) in g.items" :key="e.id" :event="e" :style="{ '--i': i }" />
      </TransitionGroup>
    </section>
  </div>
</template>
