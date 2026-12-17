<script setup>
import { computed, nextTick, reactive, ref } from 'vue'
import { api } from '../services/api.js'
import { fmt, state, today } from '../store.js'

const props = defineProps({ event: Object })
const emit = defineEmits(['saved', 'cancel'])

const step = ref(1)
const form = reactive({
  title: props.event?.title ?? '', description: props.event?.description ?? '', categoria_id: props.event?.categoria_id ?? '',
  event_date: props.event?.event_date ?? '', lugar_id: props.event?.lugar_id ?? '',
})
const errors = ref({})
const general = ref('')
const saving = ref(false)
const alertBox = ref(null)
const names = ['Información', 'Fecha y lugar', 'Revisar']
const stepOf = { title: 1, description: 1, categoria_id: 1, event_date: 2, lugar_id: 2 }
const lugar = computed(() => state.catalog.lugares.find((l) => l.id === form.lugar_id))
const categoria = computed(() => state.catalog.categorias.find((c) => c.id === form.categoria_id))

function check(n) {
  const missing = { 1: [['title', 'Escribe un título.'], ['categoria_id', 'Elige una categoría.']], 2: [['event_date', 'Elige la fecha.'], ['lugar_id', 'Elige dónde será.']] }[n] ?? []
  errors.value = Object.fromEntries(missing.filter(([k]) => !form[k]).map(([k, m]) => [k, [m]]))
  return !Object.keys(errors.value).length
}
function next() { if (check(step.value)) { general.value = ''; step.value++ } }
async function save() {
  saving.value = true
  general.value = ''
  try {
    await api(props.event ? `/events/${props.event.id}` : '/events', props.event ? 'PATCH' : 'POST', form)
    emit('saved', props.event ? 'Evento actualizado.' : '¡Evento publicado!')
  } catch (e) {
    errors.value = e.errors ?? {}
    const keys = Object.keys(errors.value)
    if (keys.length) step.value = Math.min(...keys.map((k) => stepOf[k] ?? 1))
    general.value = keys.length ? 'Revisa los campos marcados.' : e.message
    await nextTick()
    alertBox.value?.focus()
  } finally { saving.value = false }
}
</script>

<template>
  <form class="panel wide" novalidate @submit.prevent="step < 3 ? next() : save()" @keydown.esc="emit('cancel')">
    <h2>{{ event ? 'Editar evento' : 'Crear evento' }}</h2>
    <ol class="steps" aria-label="Pasos">
      <li v-for="(n, i) in names" :key="n" :class="{ on: step === i + 1, done: step > i + 1 }" :aria-current="step === i + 1 ? 'step' : null">
        <span>{{ step > i + 1 ? '✓' : i + 1 }}</span>{{ n }}
      </li>
    </ol>
    <p v-if="general" ref="alertBox" tabindex="-1" role="alert" class="alert">{{ general }}</p>

    <div class="split">
      <div>
        <Transition name="step" mode="out-in">
          <div v-if="step === 1" key="1">
            <label for="f-title">¿Cómo se llama tu evento?</label>
            <input id="f-title" v-model="form.title" maxlength="120" placeholder="Ej.: Taller de Git" :aria-invalid="!!errors.title" aria-describedby="e-title" autofocus>
            <small id="e-title" class="field-error">{{ errors.title?.[0] }}</small>
            <label for="f-cat">Categoría</label>
            <select id="f-cat" v-model="form.categoria_id" :aria-invalid="!!errors.categoria_id" aria-describedby="e-cat">
              <option value="" disabled>Elige una categoría</option>
              <option v-for="c in state.catalog.categorias" :key="c.id" :value="c.id">{{ c.nombre }}</option>
            </select>
            <small id="e-cat" class="field-error">{{ errors.categoria_id?.[0] }}</small>
            <label for="f-desc">Descripción (opcional) <span class="muted">{{ form.description.length }}/1000</span></label>
            <textarea id="f-desc" v-model="form.description" rows="4" maxlength="1000" placeholder="Cuenta de qué trata y a quién va dirigido."></textarea>
          </div>
          <div v-else-if="step === 2" key="2">
            <label for="f-date">¿Cuándo será?</label>
            <input id="f-date" v-model="form.event_date" type="date" :min="event ? undefined : today" :aria-invalid="!!errors.event_date" aria-describedby="e-date">
            <small id="e-date" class="field-error">{{ errors.event_date?.[0] }}</small>
            <label for="f-lugar">¿Dónde?</label>
            <select id="f-lugar" v-model="form.lugar_id" :aria-invalid="!!errors.lugar_id" aria-describedby="e-lugar">
              <option value="" disabled>Elige un lugar</option>
              <option v-for="l in state.catalog.lugares" :key="l.id" :value="l.id">{{ l.nombre }}</option>
            </select>
            <small id="e-lugar" class="field-error">{{ errors.lugar_id?.[0] }}</small>
            <p v-if="lugar" class="hint">Este lugar tiene capacidad para <b>{{ lugar.capacidad }}</b> personas; ese será el límite de inscritos.</p>
          </div>
          <div v-else key="3">
            <p class="muted">Así lo verán los estudiantes. Si algo no te convence, vuelve atrás.</p>
          </div>
        </Transition>
      </div>
      <aside class="preview" aria-label="Vista previa">
        <span class="tag">{{ categoria?.nombre ?? 'Categoría' }}</span>
        <p class="date"><strong>{{ form.event_date ? fmt(form.event_date, { day: 'numeric' }) : '--' }}</strong><span>{{ form.event_date ? fmt(form.event_date, { month: 'long', weekday: 'long' }) : 'Fecha por definir' }}</span></p>
        <h3>{{ form.title || 'Título del evento' }}</h3>
        <p class="muted">{{ form.description || 'Aquí aparecerá la descripción.' }}</p>
        <p><b>Lugar:</b> {{ lugar?.nombre ?? 'Por definir' }}</p>
      </aside>
    </div>

    <div class="actions">
      <button v-if="step > 1" type="button" class="ghost" @click="step--">Atrás</button>
      <button type="submit" :disabled="saving" :aria-busy="saving">{{ step < 3 ? 'Continuar' : saving ? 'Guardando…' : event ? 'Guardar cambios' : 'Publicar evento' }}</button>
      <button type="button" class="ghost" @click="emit('cancel')">Cancelar</button>
    </div>
  </form>
</template>
