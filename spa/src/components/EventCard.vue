<script setup>
import { computed } from 'vue'

const props = defineProps({ event: { type: Object, required: true } })
const pick = (...keys) => keys.map((k) => props.event[k]).find((v) => v !== undefined && v !== null && v !== '')

const title = computed(() => pick('title', 'name', 'titulo', 'nombre') ?? 'Evento sin título')
const description = computed(() => pick('description', 'descripcion'))
const place = computed(() => pick('location', 'venue', 'place', 'lugar'))
const category = computed(() => pick('category'))
const date = computed(() => {
  const raw = pick('starts_at', 'event_date', 'date', 'start_date', 'fecha')
  if (!raw) return null
  const value = new Date(String(raw).length === 10 ? `${raw}T00:00:00` : raw)
  if (Number.isNaN(value.getTime())) return null
  return {
    day: value.getDate(),
    month: value.toLocaleDateString('es-BO', { month: 'short' }),
    full: value.toLocaleDateString('es-BO', { dateStyle: 'long' }),
  }
})
</script>

<template>
  <article class="card">
    <p v-if="date" class="date" :aria-label="date.full">
      <strong>{{ date.day }}</strong><span>{{ date.month }}</span>
    </p>
    <div>
      <h2>{{ title }}</h2>
      <p v-if="category">{{ category }}</p>
      <p v-if="place" class="place">{{ place }}</p>
      <p v-if="description">{{ description }}</p>
    </div>
  </article>
</template>

<style scoped>
.card { display: flex; gap: 1.25rem; padding: 1.25rem; background: #fff; border: 1px solid #c9d3e3; border-left: 6px solid #e0a100; border-radius: 6px; }
.date { margin: 0; min-width: 3.5rem; text-align: center; color: #12336b; }
.date strong { display: block; font-size: 2rem; line-height: 1; }
h2 { margin: 0 0 .25rem; font-size: 1.2rem; color: #12336b; }
p { margin: .25rem 0; }
.place { font-weight: 600; }
</style>
