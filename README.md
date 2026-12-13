# EventosUSFA

Plataforma web para publicar eventos universitarios, inscribirse y consultar la agenda. Proyecto del curso **PPS-320**, construido día a día: primero un catálogo en HTML y luego una aplicación completa con API, base de datos e interfaz de una sola página.

Todos los datos del proyecto son ficticios.

## Qué se puede hacer

- Ver la agenda de eventos agrupada por mes, buscar por nombre y filtrar por categoría.
- Consultar los eventos **próximos** y los **pasados**.
- Crear una cuenta e iniciar sesión.
- Inscribirse en un evento o cancelar la inscripción, con control de cupos según la capacidad del lugar.
- Ver las propias inscripciones.
- Crear, editar y eliminar eventos, según el rol de cada persona.
- Gestionar organizadores desde el panel de administración.

## Roles y permisos

| Rol | Permisos |
|---|---|
| Visitante | Ver eventos próximos y pasados |
| Estudiante | Lo anterior, inscribirse y cancelar su inscripción |
| Organizador | Lo anterior, crear eventos y editar o eliminar solo los suyos |
| Administrador | Gestionar todos los eventos y nombrar organizadores |

Quien crea una cuenta entra como estudiante. Los permisos se validan en la API, no solo en la interfaz.

## Tecnologías

| Parte | Tecnología |
|---|---|
| API | Laravel 13, PHP 8.3 o superior (verificado con 8.5) |
| Autenticación | Laravel Sanctum (tokens) |
| Base de datos | SQLite |
| Interfaz | Vue 3, Vue Router y Vite |
| Pruebas | PHPUnit, con `php artisan test` |

## Estructura

```text
EventosUSFA/
├── api/        API en Laravel (modelos, migraciones, controladores, pruebas)
├── spa/        Aplicación Vue de una sola página
├── css/        Estilos de las páginas del Día 1
├── index.html  Catálogo estático del Día 1
└── evento.html Ficha estática del Día 1
```

## Cómo ejecutarlo

Requisitos: PHP 8.3 o superior con `pdo_sqlite`, Composer 2 y Node.js. No se necesita XAMPP, Apache ni MySQL.

**1. API** (primera terminal)

```powershell
cd api
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Si Laravel no encuentra la base, crea un archivo vacío `api/database/database.sqlite` y repite `migrate:fresh --seed`. La API queda en `http://127.0.0.1:8000`.

**2. Interfaz** (segunda terminal)

```powershell
cd spa
npm install
npm run dev
```

Abre `http://localhost:5173`. Si la API usa otra dirección, crea `spa/.env.local` con `VITE_API_URL=http://127.0.0.1:8000/api`.

### Cuentas de práctica

Se crean con `migrate:fresh --seed` y tienen la contraseña `Practica123`. Son solo para uso local: cámbialas antes de publicar el proyecto.

| Rol | Correo |
|---|---|
| Administrador | admin@example.com |
| Organizador | organizador@example.com |
| Estudiante | estudiante@example.com |

## Base de datos

| Tabla | Contenido |
|---|---|
| `users` | Personas registradas (nombre, correo, contraseña y campo `activo`) |
| `roles` y `usuario_rol` | Roles y su asignación a cada persona |
| `events` | Eventos: título, descripción, fecha, estado, lugar, categoría y creador |
| `lugares` | Lugares con su capacidad |
| `categorias` | Categorías de eventos |
| `registros` | Inscripciones de cada persona a un evento |
| `evento_organizador` | Personas que organizan un evento |
| `patrocinadores` y `evento_patrocinador` | Patrocinadores y su relación con los eventos |

Las tablas `evento_organizador` y las de patrocinadores ya existen, pero todavía no tienen pantallas en la interfaz.

## API

Se envía siempre el encabezado `Accept: application/json`. Las rutas protegidas usan `Authorization: Bearer <token>`. El detalle y los ejemplos están en [`api/README.md`](api/README.md) y en `api/api.http`.

| Método | Ruta | Acceso | Respuestas |
|---|---|---|---|
| POST | `/api/register`, `/api/login` | Público | 201 o 200, 422 |
| GET | `/api/events`, `/api/events/{id}` | Público | 200, 404 |
| GET | `/api/catalogos` | Público | 200 |
| POST | `/api/events` | Organizador o administrador | 201, 403, 422 |
| PUT, PATCH | `/api/events/{id}` | Creador o administrador | 200, 403, 404, 422 |
| DELETE | `/api/events/{id}` | Creador o administrador | 204, 403, 404 |
| POST, DELETE | `/api/events/{id}/registros` | Con sesión | 201 o 204, 422 |
| GET | `/api/me`, POST `/api/logout` | Con sesión | 200, 204 |
| GET | `/api/usuarios` | Administrador | 200, 403 |
| POST | `/api/usuarios/{id}/organizador` | Administrador | 200, 403 |

## Formularios y accesibilidad

- Los errores de validación (422) aparecen junto a cada campo, en español, y los valores escritos se conservan para corregirlos.
- El botón de envío se desactiva mientras se espera la respuesta.
- Los campos tienen etiquetas asociadas, `aria-invalid` y mensajes enlazados con `aria-describedby`.
- Los avisos de error y de éxito usan `role="alert"` y `role="status"`.

## Pruebas

```powershell
cd api
php artisan test
```

Cubren lectura, detalle, creación, edición, eliminación, respuestas 404 y 422 comprobando que la base no cambie, permisos por rol, inscripciones sin repetir y cupos. La interfaz se valida con `npm run build` dentro de `spa`.

## Avance por día

| Día | Entrega |
|---|---|
| 1 | Catálogo y ficha de evento en HTML semántico |
| 2 | Interfaz de una sola página con Vue |
| 3 | API Laravel con SQLite, recurso Event, lectura y creación |
| 4 | CRUD completo, validación y pruebas automatizadas |
| 5 | Interfaz conectada a la API |
| 6 | Formularios validados con errores por campo |
| Extra | Sesión con roles, inscripciones, eventos pasados y diseño renovado |

## Limitaciones conocidas

- No hay pruebas automáticas del frontend.
- No existe recuperación de contraseña ni verificación de correo.
- Los lugares, categorías y patrocinadores se cargan desde el seeder; todavía no hay pantallas para administrarlos.
- El token de sesión se guarda en el navegador y no tiene fecha de vencimiento.

## Seguridad

No se suben a Git los archivos `.env`, `vendor/` ni `node_modules/`. Las claves, los tokens y los datos reales no deben aparecer en el código ni en las capturas.
