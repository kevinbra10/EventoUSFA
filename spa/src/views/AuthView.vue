<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { session } from '../store.js'

const router = useRouter()
const mode = ref('register')
const form = reactive({ name: '', email: '', password: '' })
const errors = ref({})
const general = ref('')
const saving = ref(false)

async function submit() {
  saving.value = true
  errors.value = {}
  general.value = ''
  try {
    await session(mode.value, form)
    router.push('/')
  } catch (e) {
    errors.value = e.errors ?? {}
    general.value = Object.keys(errors.value).length ? 'Revisa los campos marcados.' : e.message
  } finally { saving.value = false }
}
</script>

<template>
  <div class="auth">
    <div class="segmented" role="tablist">
      <button role="tab" :aria-selected="mode === 'register'" :class="{ on: mode === 'register' }" @click="mode = 'register'">Crear cuenta</button>
      <button role="tab" :aria-selected="mode === 'login'" :class="{ on: mode === 'login' }" @click="mode = 'login'">Iniciar sesión</button>
    </div>
    <form class="panel" novalidate @submit.prevent="submit">
      <h2>{{ mode === 'register' ? 'Únete a Eventos USFA' : 'Qué bueno verte de nuevo' }}</h2>
      <p class="muted">{{ mode === 'register' ? 'Con tu cuenta podrás inscribirte en los eventos y cancelar cuando quieras.' : 'Entra para ver tus inscripciones y tus eventos.' }}</p>
      <p v-if="general" role="alert" class="alert">{{ general }}</p>
      <template v-if="mode === 'register'">
        <label for="a-name">Nombre</label>
        <input id="a-name" v-model="form.name" autocomplete="name" :aria-invalid="!!errors.name">
        <small class="field-error">{{ errors.name?.[0] }}</small>
      </template>
      <label for="a-mail">Correo</label>
      <input id="a-mail" v-model="form.email" type="email" autocomplete="email" :aria-invalid="!!errors.email">
      <small class="field-error">{{ errors.email?.[0] }}</small>
      <label for="a-pass">Contraseña <span class="muted" v-if="mode === 'register'">(mínimo 8 caracteres)</span></label>
      <input id="a-pass" v-model="form.password" type="password" :autocomplete="mode === 'register' ? 'new-password' : 'current-password'" :aria-invalid="!!errors.password">
      <small class="field-error">{{ errors.password?.[0] }}</small>
      <button type="submit" :disabled="saving" :aria-busy="saving">{{ saving ? 'Un momento…' : mode === 'register' ? 'Crear mi cuenta' : 'Entrar' }}</button>
    </form>
  </div>
</template>
