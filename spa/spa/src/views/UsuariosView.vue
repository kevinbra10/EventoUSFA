<script setup>
defineProps(['users'])
defineEmits(['promote', 'join', 'open', 'retry'])
</script>

<template>
  <div class="grid">
    <article v-for="u in users" :key="u.id" class="box">
      <h3>{{ u.name }}</h3>
      <p>{{ u.email }}</p>
      <p>{{ u.roles.join(', ') }}</p>
      <button v-if="!u.roles.includes('organizador')" class="plain" @click="$emit('promote', u)">Hacer organizador</button>
    </article>
  </div>
</template>
