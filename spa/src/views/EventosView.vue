<script setup>
defineProps(['months', 'loading', 'error', 'user', 'today'])
defineEmits(['join', 'open', 'retry'])
const parse = (d) => new Date(`${d}T00:00:00`)
const format = (d, options) => parse(d).toLocaleDateString('es-BO', options)
</script>

<template>
  <div>
    <p v-if="loading" role="status">Cargando eventos…</p>
    <div v-else-if="error" role="alert" class="box bad">{{ error }} <button @click="$emit('retry')">Volver a intentar</button></div>
    <p v-else-if="!Object.keys(months).length">No hay eventos para mostrar.</p>
    <section v-for="(list, month) in months" v-else :key="month">
      <h2>{{ month }}</h2>
      <div class="grid">
        <article v-for="e in list" :key="e.id" class="box card">
          <p class="date"><strong>{{ parse(e.event_date).getDate() }}</strong> {{ format(e.event_date, { weekday: 'long' }) }}</p>
          <span class="tag">{{ e.category }}</span>
          <h3>{{ e.title }}</h3>
          <p>{{ e.description }}</p>
          <p><b>Lugar:</b> {{ e.location }}</p>
          <progress :value="e.inscritos" :max="e.capacidad" aria-label="Cupos ocupados"></progress>
          <small>{{ e.inscritos }} de {{ e.capacidad }} cupos ocupados</small>
          <div class="actions">
            <template v-if="e.event_date >= today">
              <button v-if="user" :disabled="!e.inscrito && e.inscritos >= e.capacidad" @click="$emit('join', e)">{{ e.inscrito ? 'Cancelar inscripción' : 'Inscribirse' }}</button>
              <button v-else @click="$emit('open', 'login')">Inicia sesión para inscribirte</button>
            </template>
            <span v-else>Evento finalizado</span>
            <button v-if="e.puede_gestionar" class="plain" @click="$emit('open', 'form', e)">Editar</button>
            <button v-if="e.puede_gestionar" class="plain" @click="$emit('open', 'delete', e)">Eliminar</button>
          </div>
        </article>
      </div>
    </section>
  </div>
</template>
