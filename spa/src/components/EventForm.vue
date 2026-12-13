<script setup>
import { nextTick, reactive, ref } from 'vue'
import { api } from '../services/api.js'

const props = defineProps({ event: Object, lugares: Array, categorias: Array })
const emit = defineEmits(['saved', 'cancel'])

const fields = [
  { name: 'title', label: 'Título' },
  { name: 'description', label: 'Descripción' },
  { name: 'event_date', label: 'Fecha' },
  { name: 'lugar_id', label: 'Lugar' },
  { name: 'categoria_id', label: 'Categoría' },
]
const form = reactive({
  title: props.event?.title ?? '',
  description: props.event?.description ?? '',
  event_date: props.event?.event_date ?? '',
  lugar_id: props.event?.lugar_id ?? '',
  categoria_id: props.event?.categoria_id ?? '',
})
const errors = ref({})
const general = ref('')
const saving = ref(false)
const summary = ref(null)

async function submit() {
  saving.value = true
  errors.value = {}
  general.value = ''
  try {
    await api(props.event ? `/events/${props.event.id}` : '/events', props.event ? 'PATCH' : 'POST', form)
    emit('saved', props.event ? 'Evento actualizado.' : 'Evento creado.')
  } catch (e) {
    errors.value = e.errors ?? {}
    general.value = Object.keys(errors.value).length ? 'Revisa los campos marcados.' : e.message
    await nextTick()
    summary.value?.focus()
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <form class="box" novalidate @submit.prevent="submit" @keydown.esc="emit('cancel')">
    <h2>{{ event ? 'Editar evento' : 'Crear evento' }}</h2>
    <p v-if="general" ref="summary" tabindex="-1" role="alert" class="box bad">{{ general }}</p>

    <label for="f-title">Título</label>
    <input id="f-title" v-model="form.title" maxlength="120" :aria-invalid="!!errors.title" aria-describedby="e-title">
    <small id="e-title" class="field-error">{{ errors.title?.[0] }}</small>

    <label for="f-description">Descripción (opcional)</label>
    <textarea id="f-description" v-model="form.description" rows="3" maxlength="1000" :aria-invalid="!!errors.description" aria-describedby="e-description"></textarea>
    <small id="e-description" class="field-error">{{ errors.description?.[0] }}</small>

    <label for="f-date">Fecha</label>
    <input id="f-date" v-model="form.event_date" type="date" :aria-invalid="!!errors.event_date" aria-describedby="e-date">
    <small id="e-date" class="field-error">{{ errors.event_date?.[0] }}</small>

    <label for="f-lugar">Lugar</label>
    <select id="f-lugar" v-model="form.lugar_id" :aria-invalid="!!errors.lugar_id" aria-describedby="e-lugar">
      <option value="" disabled>Elige un lugar</option>
      <option v-for="l in lugares" :key="l.id" :value="l.id">{{ l.nombre }} ({{ l.capacidad }} cupos)</option>
    </select>
    <small id="e-lugar" class="field-error">{{ errors.lugar_id?.[0] }}</small>

    <label for="f-cat">Categoría</label>
    <select id="f-cat" v-model="form.categoria_id" :aria-invalid="!!errors.categoria_id" aria-describedby="e-cat">
      <option value="" disabled>Elige una categoría</option>
      <option v-for="c in categorias" :key="c.id" :value="c.id">{{ c.nombre }}</option>
    </select>
    <small id="e-cat" class="field-error">{{ errors.categoria_id?.[0] }}</small>

    <div class="actions">
      <button type="submit" :disabled="saving" :aria-busy="saving">{{ saving ? 'Guardando…' : 'Guardar' }}</button>
      <button type="button" class="plain" @click="emit('cancel')">Cancelar</button>
    </div>
  </form>
</template>
