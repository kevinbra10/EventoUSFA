<script setup>
import { computed } from 'vue'
import EventCard from '../components/EventCard.vue'
import { has, state } from '../store.js'

const mine = computed(() => state.events.filter((e) => e.puede_gestionar))
</script>

<template>
  <div>
    <div v-if="!has('administrador', 'organizador')" class="empty">
      <p>Solo los organizadores pueden publicar eventos. Pide a un administrador que te dé ese rol.</p>
    </div>
    <template v-else>
      <div class="bar">
        <p class="muted">Aquí ves los eventos que organizas y quién se inscribió en cada uno.</p>
        <button @click="state.panel = { type: 'form' }">Crear evento</button>
      </div>
      <div v-if="!mine.length" class="empty"><p>Todavía no has creado eventos.</p></div>
      <TransitionGroup v-else name="list" tag="div" class="grid">
        <EventCard v-for="(e, i) in mine" :key="e.id" :event="e" organizer :style="{ '--i': i }" />
      </TransitionGroup>
    </template>
  </div>
</template>
