<script setup>
import { computed, onMounted } from 'vue'
import { RouterLink, RouterView, useRouter } from 'vue-router'
import EventForm from './components/EventForm.vue'
import { api } from './services/api.js'
import { act, has, load, logout, start, state, toast } from './store.js'

const router = useRouter()
onMounted(start)
const rol = computed(() => (has('administrador') ? 'Administrador' : has('organizador') ? 'Organizador' : 'Estudiante'))
const subtitle = computed(() => !state.user
  ? 'Descubre, inscríbete y organiza eventos universitarios.'
  : has('administrador', 'organizador')
    ? 'Publica un evento y revisa quién se inscribió en “Mis eventos”.'
    : 'Explora los eventos próximos e inscríbete con un clic.')
async function leave() { await logout(); router.push('/') }
async function remove() {
  const e = state.panel.event
  state.panel = null
  await act(() => api(`/events/${e.id}`, 'DELETE'), 'Evento eliminado.')
}
function saved(message) { state.panel = null; toast(message); load() }
</script>

<template>
  <header>
    <div class="wrap top">
      <RouterLink to="/" class="brand">Eventos<span>USFA</span></RouterLink>
      <div class="actions">
        <template v-if="state.user">
          <span class="who">{{ state.user.name }} <small>{{ rol }}</small></span>
          <button v-if="has('administrador', 'organizador')" @click="state.panel = { type: 'form' }">Crear evento</button>
          <button class="ghost" @click="leave">Cerrar sesión</button>
        </template>
        <template v-else>
          <RouterLink class="btn" to="/cuenta">Crear cuenta o entrar</RouterLink>
        </template>
      </div>
    </div>
    <div class="wrap hero">
      <h1>Tu agenda universitaria</h1>
      <p>{{ subtitle }}</p>
    </div>
  </header>

  <main class="wrap">
    <nav class="tabs" aria-label="Secciones">
      <RouterLink to="/">Próximos</RouterLink>
      <RouterLink to="/pasados">Pasados</RouterLink>
      <RouterLink v-if="state.user" to="/mis-inscripciones">Mis inscripciones</RouterLink>
      <RouterLink v-if="has('administrador', 'organizador')" to="/mis-eventos">Mis eventos</RouterLink>
      <RouterLink v-if="has('administrador')" to="/usuarios">Usuarios</RouterLink>
      <RouterLink v-if="!state.user" to="/cuenta" class="accent">Crear cuenta</RouterLink>
    </nav>
    <RouterView v-slot="{ Component, route }">
      <Transition name="page" mode="out-in"><component :is="Component" :key="route.name === 'proximos' || route.name === 'pasados' || route.name === 'mios' ? 'eventos-' + String(route.name) : route.path" /></Transition>
    </RouterView>
  </main>

  <Transition name="fade">
    <div v-if="state.panel" class="overlay" @click.self="state.panel = null">
      <EventForm v-if="state.panel.type === 'form'" :event="state.panel.event" @saved="saved" @cancel="state.panel = null" />
      <div v-else class="panel" role="alertdialog" aria-labelledby="del-title">
        <h2 id="del-title">¿Eliminar “{{ state.panel.event.title }}”?</h2>
        <p class="muted">Se borrarán también las inscripciones. Esta acción no se puede deshacer.</p>
        <div class="actions"><button class="danger-solid" @click="remove">Sí, eliminar</button><button class="ghost" @click="state.panel = null">Cancelar</button></div>
      </div>
    </div>
  </Transition>

  <Transition name="toast">
    <div v-if="state.toast" class="toast" :class="state.toastKind" role="status">{{ state.toast }}</div>
  </Transition>
</template>

<style>
:root { --card: rgba(20, 12, 15, .78); --text: #f6f1f1; --muted: #cdbfc1; --red: #d91f2e; --red2: #ff5a66; --line: rgba(255, 255, 255, .16); }
* { box-sizing: border-box; }
body { margin: 0; font-family: Inter, 'Segoe UI', system-ui, sans-serif; color: var(--text); background: #0a0507; }
body::before { content: ''; position: fixed; inset: 0; z-index: -1; background: linear-gradient(#0a050788, #0a0507d9), url('/fondo.jpg') center / cover no-repeat; }
#app { width: 100%; max-width: none; margin: 0; padding: 0; border: 0; text-align: left; }
h1, h2, h3 { color: #fff; margin: 0 0 .5rem; }
a { color: var(--red2); }
.wrap { max-width: 72rem; margin: 0 auto; padding: 1rem 1.25rem; }
.top { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: .75rem; }
.brand { font-size: 1.5rem; font-weight: 800; color: #fff; text-decoration: none; letter-spacing: -.02em; }
.brand span { color: var(--red2); }
.hero { padding-block: 2.5rem 1.5rem; animation: rise .7s both; }
.hero h1 { font-size: clamp(2.2rem, 7vw, 3.8rem); letter-spacing: -.035em; line-height: 1.05; }
.hero p { font-size: 1.15rem; color: var(--muted); margin: 0; }
.who { display: grid; line-height: 1.15; text-align: right; } .who small { color: var(--muted); }
.actions, .filters, .tabs, .row { display: flex; gap: .6rem; flex-wrap: wrap; align-items: center; }
.row { justify-content: space-between; }
.tabs { border-bottom: 1px solid var(--line); margin-bottom: 1.25rem; }
.tabs a { padding: .75rem 1rem; text-decoration: none; color: var(--muted); font-weight: 600; border-bottom: 3px solid transparent; transition: color .2s, border-color .2s; }
.tabs a:hover { color: #fff; }
.tabs a.router-link-exact-active { color: #fff; border-color: var(--red2); }
.tabs a.accent { margin-left: auto; color: var(--red2); }
.stats { display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 1rem; }
.stats div { flex: 1; min-width: 9rem; background: var(--card); border: 1px solid var(--line); border-radius: 14px; padding: .8rem 1rem; color: var(--muted); backdrop-filter: blur(8px); }
.stats strong { display: block; font-size: 1.8rem; color: #fff; }
.how { display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; background: var(--card); border: 1px solid var(--line); border-radius: 14px; padding: 1rem; margin-bottom: 1rem; backdrop-filter: blur(8px); }
.how div { display: flex; gap: .6rem; align-items: center; flex: 1; min-width: 11rem; }
.how b { display: grid; place-items: center; width: 2rem; height: 2rem; border-radius: 50%; background: var(--red); color: #fff; }
.filters { margin-bottom: 1rem; } .filters input { flex: 1; min-width: 14rem; }
.month { margin: 1.5rem 0 .75rem; text-transform: capitalize; }
.grid { display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fill, minmax(18rem, 1fr)); }
.card, .panel, .empty, .alert { background: var(--card); border: 1px solid var(--line); border-radius: 16px; padding: 1.25rem; backdrop-filter: blur(10px); }
.card { display: flex; flex-direction: column; gap: .35rem; box-shadow: 0 10px 30px #0006; transition: transform .25s, border-color .25s, box-shadow .25s; }
.card:hover { transform: translateY(-5px); border-color: var(--red2); box-shadow: 0 16px 40px #d91f2e33; }
.card h3 { font-size: 1.3rem; margin: .2rem 0; }
.card p { margin: 0; } .card .actions { margin-top: auto; padding-top: .9rem; }
.muted { color: var(--muted); }
.date { display: flex; align-items: baseline; gap: .6rem; color: var(--muted); text-transform: capitalize; }
.date strong { font-size: 2.6rem; color: #fff; line-height: 1; }
.tag, .badge { display: inline-block; border-radius: 99px; padding: .15rem .75rem; font-size: .8rem; font-weight: 700; background: #ffffff1f; color: #fff; margin-right: .3rem; }
.badge.hot { background: var(--red); } .badge.warn { background: #ffb020; color: #1a1000; } .badge.bad { background: #6b1017; } .badge.muted { background: #ffffff14; color: var(--muted); }
.meter { height: .5rem; background: #ffffff22; border-radius: 99px; overflow: hidden; margin-top: .4rem; }
.meter span { display: block; height: 100%; background: linear-gradient(90deg, var(--red), var(--red2)); border-radius: 99px; animation: grow 1s ease-out; }
.attendees { background: #00000055; border-radius: 10px; padding: .6rem .9rem; margin-top: .5rem; } .attendees ul { margin: 0; padding-left: 1rem; }
input, select, textarea, button, .btn { font: inherit; padding: .65rem .95rem; border-radius: 10px; border: 1px solid var(--line); background: #0d0709cc; color: var(--text); }
select option { background: #1a0d11; }
button, .btn { background: var(--red); border-color: var(--red); color: #fff; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; transition: transform .15s, background .2s; }
button:hover:not(:disabled), .btn:hover { background: #ee2a3a; transform: translateY(-1px); }
button.ghost { background: transparent; border-color: #ffffff55; } button.ghost:hover:not(:disabled) { background: #ffffff1a; }
button.danger { color: #ff8a93; } .danger-solid { background: #a3121e; }
button:disabled { opacity: .5; cursor: not-allowed; }
:focus-visible { outline: 3px solid #fff; outline-offset: 2px; }
label { display: block; margin: .8rem 0 .3rem; font-weight: 600; } input, select, textarea { width: 100%; }
.field-error { display: block; min-height: 1.1rem; color: #ff9aa2; font-weight: 600; }
[aria-invalid='true'] { border-color: #ff6b76; background: #2a0d12; }
.alert { border-color: #ff6b76; color: #ffd0d4; margin-block: .75rem; }
.empty { text-align: center; padding: 2.5rem 1rem; } .bar { display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap; align-items: center; margin-bottom: 1rem; }
.skeleton { min-height: 14rem; animation: pulse 1.2s infinite; }
.auth { max-width: 30rem; margin: 0 auto; } .auth form { display: flex; flex-direction: column; } .auth button[type=submit] { margin-top: .8rem; }
.segmented { display: grid; grid-template-columns: 1fr 1fr; gap: .4rem; margin-bottom: 1rem; } .segmented button { background: transparent; border-color: var(--line); } .segmented button.on { background: var(--red); border-color: var(--red); }
.overlay { position: fixed; inset: 0; z-index: 20; background: #050203cc; backdrop-filter: blur(6px); display: grid; place-items: center; padding: 1rem; overflow: auto; }
.panel { width: min(30rem, 100%); max-height: 92vh; overflow: auto; background: #140a0dee; animation: pop .25s both; } .panel.wide { width: min(52rem, 100%); }
.split { display: grid; gap: 1.25rem; grid-template-columns: 1fr 15rem; } .preview { background: #00000055; border: 1px dashed #ffffff40; border-radius: 14px; padding: 1rem; align-self: start; } .preview h3 { overflow-wrap: anywhere; }
.steps { display: flex; gap: .5rem; list-style: none; padding: 0; margin: 0 0 1rem; flex-wrap: wrap; } .steps li { display: flex; gap: .4rem; align-items: center; color: var(--muted); } .steps span { display: grid; place-items: center; width: 1.6rem; height: 1.6rem; border-radius: 50%; border: 1px solid var(--line); transition: .3s; }
.steps li.on { color: #fff; font-weight: 700; } .steps li.on span, .steps li.done span { background: var(--red); border-color: var(--red); } .hint { background: #ffffff12; border-radius: 10px; padding: .6rem .9rem; }
.toast { position: fixed; z-index: 30; bottom: 1.25rem; left: 50%; translate: -50% 0; background: #1f7a45; color: #fff; padding: .8rem 1.3rem; border-radius: 12px; box-shadow: 0 10px 30px #000a; } .toast.bad { background: #a3121e; }
.page-enter-active, .page-leave-active, .step-enter-active, .step-leave-active, .fade-enter-active, .fade-leave-active, .toast-enter-active, .toast-leave-active { transition: all .25s ease; }
.page-enter-from { opacity: 0; transform: translateY(14px); } .page-leave-to { opacity: 0; transform: translateY(-8px); }
.step-enter-from { opacity: 0; transform: translateX(18px); } .step-leave-to { opacity: 0; transform: translateX(-18px); }
.fade-enter-from, .fade-leave-to { opacity: 0; } .toast-enter-from, .toast-leave-to { opacity: 0; transform: translateY(20px); }
.list-enter-active { transition: all .45s ease; transition-delay: calc(var(--i, 0) * 70ms); } .list-leave-active { transition: all .25s; position: absolute; } .list-enter-from { opacity: 0; transform: translateY(24px) scale(.97); } .list-leave-to { opacity: 0; transform: scale(.9); } .list-move { transition: transform .35s; }
@keyframes rise { from { opacity: 0; transform: translateY(18px); } } @keyframes pop { from { opacity: 0; transform: scale(.94); } } @keyframes grow { from { width: 0; } } @keyframes pulse { 50% { opacity: .4; } }
@media (max-width: 40rem) { .split { grid-template-columns: 1fr; } .tabs a.accent { margin-left: 0; } }
@media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
</style>
