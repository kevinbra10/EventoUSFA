# API de EventosUSFA

Arranque: `php artisan migrate --seed` y luego `php artisan serve`.
Pruebas: `php artisan test`.
Enviar el encabezado `Accept: application/json`.

| Método | URL | Éxito | Errores |
|---|---|---|---|
| GET | /api/events | 200 | |
| GET | /api/events/{id} | 200 | 404 |
| POST | /api/events | 201 | 422 |
| PUT, PATCH | /api/events/{id} | 200 | 404, 422 |
| DELETE | /api/events/{id} | 204 | 404 |

Ejemplo de entrada:

```json
{"title": "Feria", "event_date": "2026-12-15", "lugar_id": 1, "categoria_id": 1}
```
