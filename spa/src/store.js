import { reactive } from 'vue'
import { api } from './services/api.js'

export const state = reactive({
  events: [], catalog: { lugares: [], categorias: [] }, user: null,
  loading: true, error: '', toast: '', toastKind: 'ok', panel: null,
})
export const today = new Date().toLocaleDateString('en-CA')
export const has = (...roles) => !!state.user?.roles.some((r) => roles.includes(r))
export const parse = (d) => new Date(`${d}T00:00:00`)
export const fmt = (d, o) => parse(d).toLocaleDateString('es-BO', o)
export const daysUntil = (d) => Math.round((parse(d) - parse(today)) / 86400000)

let timer
export function toast(message, kind = 'ok') {
  state.toast = message
  state.toastKind = kind
  clearTimeout(timer)
  timer = setTimeout(() => (state.toast = ''), 4500)
}
export async function load() {
  state.error = ''
  try {
    const [list, catalog] = await Promise.all([api('/events'), api('/catalogos')])
    state.events = list.data
    state.catalog = catalog
  } catch (e) {
    state.error = e.message
  } finally {
    state.loading = false
  }
}
export async function start() {
  if (localStorage.token) {
    state.user = await api('/me').catch(() => (localStorage.removeItem('token'), null))
  }
  await load()
}
export async function act(fn, okMessage) {
  try {
    await fn()
    if (okMessage) toast(okMessage)
    await load()
  } catch (e) {
    toast(e.message, 'bad')
  }
}
export const join = (e) =>
  act(() => api(`/events/${e.id}/registros`, e.inscrito ? 'DELETE' : 'POST'),
    e.inscrito ? 'Inscripción cancelada.' : '¡Listo! Quedaste inscrito.')
export async function session(kind, data) {
  const s = await api(`/${kind}`, 'POST', data)
  localStorage.token = s.token
  state.user = s.user
  await load()
  toast(kind === 'login' ? `Bienvenido, ${s.user.name}.` : 'Cuenta creada. ¡Ya puedes inscribirte!')
}
export async function logout() {
  await api('/logout', 'POST').catch(() => {})
  localStorage.removeItem('token')
  state.user = null
  await load()
  toast('Sesión cerrada.')
}
