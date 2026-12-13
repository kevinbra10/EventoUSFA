const base = (import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api').replace(/\/$/, '')

export class ApiError extends Error {
  constructor(message, status, errors = {}) {
    super(message)
    this.status = status
    this.errors = errors
  }
}

export async function api(path, method = 'GET', body) {
  let response
  try {
    response = await fetch(base + path, {
      method,
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        ...(localStorage.token && { Authorization: `Bearer ${localStorage.token}` }),
      },
      body: body && JSON.stringify(body),
    })
  } catch {
    throw new ApiError('No se pudo conectar con la API. Revisa que esté encendida.', 0)
  }
  if (response.status === 204) return null
  const json = await response.json().catch(() => ({}))
  if (!response.ok) throw new ApiError(json.message || `Error HTTP ${response.status}`, response.status, json.errors)
  return json
}
