<script setup>
import { computed, ref } from 'vue'
import { RouterLink } from 'vue-router'
import { api } from '../services/api.js'
import { daysUntil, fmt, join, parse, state, today } from '../store.js'

const props = defineProps({ event: Object, organizer: Boolean })
const e = computed(() => props.event)
const past = computed(() => e.value.event_date < today)
const left = computed(() => e.value.capacidad - e.value.inscritos)
const badge = computed(() => {
  const d = daysUntil(e.value.event_date)
  if (past.value) return { text: 'Finalizado', kind: 'muted' }
  if (left.value <= 0) return { text: 'Agotado', kind: 'bad' }
  if (d === 0) return { text: 'Hoy', kind: 'hot' }
  if (d === 1) return { text: 'Mañana', kind: 'hot' }
  if (d <= 7) return { text: `En ${d} días`, kind: 'hot' }
  if (left.value <= 5) return { text: 'Últimos cupos', kind: 'warn' }
  return null
})
const attendees = ref(null)
const showing = ref(false)
async function toggle() {
  showing.value = !showing.value
  if (showing.value) attendees.value = await api(`/events/${e.value.id}/registros`).catch(() => [])
}
</script>

<template>
  <article class="card">
    <div class="row">
      <span class="tag">{{ e.category }}</span>
      <span v-if="badge" class="badge" :class="badge.kind">{{ badge.text }}</span>
    </div>
    <p class="date"><strong>{{ parse(e.event_date).getDate() }}</strong><span>{{ fmt(e.event_date, { month: 'short', weekday: 'long' }) }}</span></p>
    <h3>{{ e.title }}</h3>
    <p class="muted">{{ e.description || 'Sin descripción.' }}</p>
    <p><b>Lugar:</b> {{ e.location }}</p>
    <div class="meter" role="img" :aria-label="`${e.inscritos} de ${e.capacidad} cupos ocupados`">
      <span :style="{ width: Math.min(100, (e.inscritos / e.capacidad) * 100) + '%' }"></span>
    </div>
    <small class="muted">{{ e.inscritos }} de {{ e.capacidad }} cupos ocupados</small>

    <div v-if="showing" class="attendees">
      <p v-if="!attendees?.length" class="muted">Todavía no hay inscritos.</p>
      <ul v-else><li v-for="a in attendees" :key="a.id">{{ a.name }} <small class="muted">{{ a.email }}</small></li></ul>
    </div>

    <div class="actions">
      <template v-if="!past && !organizer">
        <button v-if="state.user" :disabled="!e.inscrito && left <= 0" :class="{ ghost: e.inscrito }" @click="join(e)">
          {{ e.inscrito ? 'Cancelar inscripción' : 'Inscribirme' }}
        </button>
        <RouterLink v-else class="btn" to="/cuenta">Crea tu cuenta para inscribirte</RouterLink>
      </template>
      <button v-if="organizer" class="ghost" @click="toggle">{{ showing ? 'Ocultar inscritos' : `Ver inscritos (${e.inscritos})` }}</button>
      <button v-if="e.puede_gestionar" class="ghost" @click="state.panel = { type: 'form', event: e }">Editar</button>
      <button v-if="e.puede_gestionar" class="ghost danger" @click="state.panel = { type: 'delete', event: e }">Eliminar</button>
    </div>
  </article>
</template>
