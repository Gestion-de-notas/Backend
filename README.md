# 🎓 Sistema de Gestión Académica - Backend API

Backend robusto desarrollado con Laravel 12 para el sistema de gestión académica. Proporciona una API RESTful completa para administrar el ciclo académico completo: personas, estudiantes, profesores, asignaturas, períodos académicos, actividades y seguimiento de notas.

## 🚀 Características

### 🔐 Autenticación y Autorización
- Sistema de autenticación con Laravel Sanctum
- Manejo de roles (Directivo, Profesor, Estudiante)
- Protección de rutas por middleware
- Sesiones stateful con CSRF protection

### 👥 Gestión de Personas
- CRUD completo de personas
- Roles diferenciados: Estudiantes, Profesores, Directivos
- Relaciones con usuarios del sistema

### 📚 Gestión Académica
- **Asignaturas**: Administración de materias con contenidos y competencias
- **Períodos Académicos**: Gestión de semestres/años académicos
- **Ofertas de Asignaturas**: Asignaturas ofertadas por período con profesores asignados
- **Contenidos**: Temas y subtemas por asignatura

### 📊 Seguimiento Académico
- **Actividades**: Evaluaciones por corte académico (talleres, parciales, quices, etc.)
- **Notas**: Registro de calificaciones por actividad y estudiante
- **Notas Finales**: Cálculo automático de promedios por corte y definitiva
- **Reportes**: Resúmenes de rendimiento académico

### 📤 Importación de Datos
- Procesamiento de archivos Excel para carga masiva de estudiantes
- Validación de datos en importación
- Asignación automática a ofertas de asignaturas

## 🛠️ Tecnologías

- **Laravel 12** - Framework PHP moderno y elegante
- **PHP 8.2+** - Lenguaje de programación
- **SQLite/MySQL/PostgreSQL** - Bases de datos soportadas
- **Sanctum** - Autenticación de API
- **PhpSpreadsheet** - Procesamiento de archivos Excel
- **Inertia.js** - Adaptador para SPAs (opcional)
- **Ziggy** - Generador de rutas para JavaScript

## 📁 Estructura del Proyecto

```
student-grades-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Controladores de API
│   │   │   ├── Auth/            # Autenticación
│   │   │   ├── ActividadController.php
│   │   │   ├── AsignaturaController.php
│   │   │   ├── EstudianteController.php
│   │   │   ├── EstudianteOfertaController.php
│   │   │   ├── NotaController.php
│   │   │   ├── OfertaAsignaturaController.php
│   │   │   ├── PeriodoAcademicoController.php
│   │   │   ├── PersonaController.php
│   │   │   └── ProfesorController.php
│   │   ├── Middleware/           # Middleware personalizados
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/             # Form Requests para validación
│   └── Models/                   # Modelos Eloquent
│       ├── Actividad.php         # Evaluaciones/Actividades
│       ├── Asignatura.php        # Materias
│       ├── Contenido.php         # Temas/Subtemas
│       ├── ContenidoAsignatura.php
│       ├── ContenidoOferta.php
│       ├── Corte.php             # Períodos de evaluación
│       ├── Directivo.php
│       ├── Estudiante.php
│       ├── Matricula.php         # Relación Estudiante-Oferta
│       ├── Nota.php              # Calificaciones
│       ├── NotaFinal.php         # Promedios por corte
│       ├── OfertaAsignatura.php  # Asignaturas por período
│       ├── PeriodoAcademico.php  # Semestres/Años
│       ├── Persona.php
│       ├── Profesor.php
│       └── User.php
├── config/
│   ├── cors.php                  # Configuración de CORS
│   ├── sanctum.php               # Configuración de Sanctum
│   └── database.php              # Configuración de BD
├── database/
│   ├── migrations/               # Migraciones de base de datos
│   └── seeders/                  # Datos de prueba
│       ├── AsignaturaSeeder.php
│       ├── EstudianteSeeder.php
│       ├── PeriodoAcademicoSeeder.php
│       └── PersonaSeeder.php
├── routes/
│   ├── api.php                   # Rutas de API
│   ├── auth.php                  # Rutas de autenticación
│   └── web.php                   # Rutas web
├── storage/
│   ├── app/                      # Archivos de aplicación
│   ├── framework/                # Archivos del framework
│   └── logs/                     # Logs de la aplicación
├── tests/                        # Tests automatizados
├── .env.example                  # Ejemplo de variables de entorno
├── composer.json                 # Dependencias PHP
├── artisan                       # CLI de Laravel
├── DEPLOYMENT.md                 # Guía de despliegue
└── README.md                     # Este archivo
```

## 🔧 Instalación y Uso

### Requisitos Previos

- PHP >= 8.2
- Composer >= 2.x
- SQLite, MySQL o PostgreSQL
- Extensiones PHP: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML

### Instalación Rápida

1. **Clonar el repositorio**:
```bash
git clone <URL_DEL_REPOSITORIO>
cd student-grades-app
```

2. **Instalar dependencias**:
```bash
composer install
```

3. **Configurar entorno**:
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurar base de datos en `.env`**:
```env
DB_CONNECTION=sqlite
DB_DATABASE=/ruta/absoluta/database.sqlite

# O para MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=student_grades_db
# DB_USERNAME=root
# DB_PASSWORD=
```

5. **Crear base de datos** (para SQLite):
```bash
touch database/database.sqlite
```

6. **Ejecutar migraciones**:
```bash
php artisan migrate
```

7. **Ejecutar seeders** (opcional - datos de prueba):
```bash
php artisan db:seed
```

8. **Iniciar servidor de desarrollo**:
```bash
php artisan serve --host=0.0.0.0 --port=8001
```

La API estará disponible en `http://localhost:8001`

## 🔗 API Endpoints

### Autenticación

```
POST   /api/login              - Iniciar sesión
POST   /api/logout             - Cerrar sesión
GET    /api/user               - Obtener usuario autenticado
```

### Personas

```
GET    /api/personas           - Listar todas las personas
POST   /api/personas           - Crear nueva persona
GET    /api/personas/{id}      - Ver detalle de persona
PUT    /api/personas/{id}      - Actualizar persona
DELETE /api/personas/{id}      - Eliminar persona
```

### Estudiantes

```
GET    /api/estudiantes        - Listar estudiantes
POST   /api/estudiantes        - Crear estudiante
GET    /api/estudiantes/{id}   - Ver detalle de estudiante
PUT    /api/estudiantes/{id}   - Actualizar estudiante
DELETE /api/estudiantes/{id}   - Eliminar estudiante
POST   /api/estudiantes/procesar-excel - Procesar archivo Excel
```

### Profesores

```
GET    /api/profesores         - Listar profesores
POST   /api/profesores         - Crear profesor
GET    /api/profesores/{id}    - Ver detalle de profesor
PUT    /api/profesores/{id}    - Actualizar profesor
DELETE /api/profesores/{id}    - Eliminar profesor
GET    /api/profesor/mis-asignaturas - Ver asignaturas del profesor actual
```

### Asignaturas

```
GET    /api/asignaturas        - Listar asignaturas
POST   /api/asignaturas        - Crear asignatura
GET    /api/asignaturas/{id}   - Ver detalle de asignatura
PUT    /api/asignaturas/{id}   - Actualizar asignatura
DELETE /api/asignaturas/{id}   - Eliminar asignatura
```

### Períodos Académicos

```
GET    /api/periodos-academicos           - Listar períodos
POST   /api/periodos-academicos           - Crear período
GET    /api/periodos-academicos/{id}      - Ver detalle de período
PUT    /api/periodos-academicos/{id}      - Actualizar período
DELETE /api/periodos-academicos/{id}      - Eliminar período
GET    /api/periodos-academicos/{id}/ofertas - Ver ofertas del período
```

### Ofertas de Asignaturas

```
GET    /api/oferta-asignaturas            - Listar ofertas
POST   /api/oferta-asignaturas            - Crear oferta
GET    /api/oferta-asignaturas/{id}       - Ver detalle de oferta
PUT    /api/oferta-asignaturas/{id}       - Actualizar oferta
DELETE /api/oferta-asignaturas/{id}       - Eliminar oferta
GET    /api/oferta-asignaturas/form-data  - Datos para formularios
GET    /api/oferta-asignaturas/seguimiento/ofertas - Ofertas para seguimiento
```

### Gestión de Estudiantes en Ofertas

```
GET    /api/oferta-asignaturas/{id}/estudiantes - Listar estudiantes de oferta
POST   /api/oferta-asignaturas/estudiantes      - Asignar estudiante a oferta
DELETE /api/oferta-asignaturas/{oferta}/estudiantes/{estudiante} - Remover estudiante
POST   /api/oferta-asignaturas/estudiantes/masivo - Asignación masiva
```

### Actividades

```
GET    /api/actividades        - Listar actividades
POST   /api/actividades        - Crear actividad
GET    /api/actividades/{id}   - Ver detalle de actividad
PUT    /api/actividades/{id}   - Actualizar actividad
DELETE /api/actividades/{id}   - Eliminar actividad
```

### Notas

```
GET    /api/notas              - Listar notas
POST   /api/notas              - Registrar nota
GET    /api/notas/{id}         - Ver detalle de nota
PUT    /api/notas/{id}         - Actualizar nota
DELETE /api/notas/{id}         - Eliminar nota
GET    /api/notas/resumen      - Resumen de notas por oferta
```

### Formato de Respuestas

Todas las respuestas siguen el formato JSON estándar de Laravel:

**Éxito:**
```json
{
  "data": { ... },
  "message": "Operación exitosa"
}
```

**Error:**
```json
{
  "message": "Error description",
  "errors": {
    "field": ["Error message"]
  }
}
```

## 🔐 Autenticación

El sistema usa **Laravel Sanctum** con autenticación stateful para SPAs:

1. El frontend debe hacer una petición inicial a `/sanctum/csrf-cookie`
2. Luego autenticar con `POST /api/login`
3. Las peticiones subsecuentes incluyen automáticamente las cookies de sesión

**Ejemplo de Login:**

```javascript
// 1. Obtener CSRF cookie
await axios.get('http://api.dominio.com/sanctum/csrf-cookie');

// 2. Login
await axios.post('http://api.dominio.com/api/login', {
  email: 'usuario@example.com',
  password: 'password'
});

// 3. Las siguientes peticiones están autenticadas
const user = await axios.get('http://api.dominio.com/api/user');
```

## 👥 Sistema de Roles

### Roles Disponibles

- **Directivo**: Acceso completo a todas las funcionalidades administrativas
- **Profesor**: Acceso a sus asignaturas, actividades y registro de notas
- **Estudiante**: Acceso de solo lectura a sus propias notas

### Middleware de Roles

Las rutas están protegidas con el middleware `role`:

```php
Route::middleware(['auth:sanctum', 'role'])->group(function () {
    // Rutas protegidas
});
```

El middleware verifica automáticamente el rol basado en la ruta accedida.

## 📊 Modelos y Relaciones

### Diagrama de Relaciones Principales

```
User
 └── Persona
      ├── Estudiante
      │    └── Matriculas
      │         └── OfertaAsignatura
      ├── Profesor
      │    └── OfertaAsignatura
      └── Directivo

PeriodoAcademico
 └── OfertaAsignatura
      ├── Asignatura
      ├── Profesor
      ├── Matriculas (Estudiantes)
      ├── Actividades
      │    └── Notas
      └── NotasFinal
```

## 🧪 Testing

Ejecutar tests:

```bash
# Todos los tests
php artisan test

# Tests específicos
php artisan test --filter=EstudianteTest

# Con coverage
php artisan test --coverage
```

## 📝 Comandos Artisan Útiles

```bash
# Información del sistema
php artisan about

# Ver rutas disponibles
php artisan route:list

# Limpiar cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Crear nuevo controlador
php artisan make:controller NombreController --api

# Crear nueva migración
php artisan make:migration create_tabla_table

# Crear nuevo modelo con migración
php artisan make:model Nombre -m

# Modo de mantenimiento
php artisan down
php artisan up
```

## 🔧 Configuración Avanzada

### CORS

Configura los orígenes permitidos en `config/cors.php`:

```php
'allowed_origins' => [
    env('FRONTEND_URL', 'http://localhost:5173'),
],
```

### Sanctum

Configura los dominios stateful en `config/sanctum.php` o vía `.env`:

```env
SANCTUM_STATEFUL_DOMAINS=localhost:5173,tu-frontend.com
```

### Base de Datos

El proyecto soporta SQLite, MySQL y PostgreSQL. Configura en `.env`:

```env
# SQLite (desarrollo)
DB_CONNECTION=sqlite
DB_DATABASE=/ruta/absoluta/database.sqlite

# MySQL (producción)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_db
DB_USERNAME=usuario
DB_PASSWORD=contraseña
```

## 🚀 Despliegue en Producción

Para despliegue en producción, consulta la [Guía de Despliegue Completa](./DEPLOYMENT.md).

**Checklist Rápido:**

- [ ] Configurar `.env` con valores de producción
- [ ] `APP_ENV=production` y `APP_DEBUG=false`
- [ ] Generar `APP_KEY`
- [ ] Configurar base de datos
- [ ] Ejecutar migraciones
- [ ] Configurar permisos de `storage/` y `bootstrap/cache/`
- [ ] Cachear configuración: `php artisan config:cache`
- [ ] Configurar servidor web (Nginx/Apache)
- [ ] Configurar SSL/HTTPS
- [ ] Configurar CORS y Sanctum para dominio de producción

## 🐛 Solución de Problemas Comunes

### Error: "SQLSTATE[HY000]: General error: 1 no such table"

Ejecutar migraciones:
```bash
php artisan migrate:fresh
```

### Error: "The MAC is invalid"

Regenerar clave de aplicación:
```bash
php artisan key:generate
```

### Error de CORS en el frontend

1. Verificar `FRONTEND_URL` en `.env`
2. Verificar `config/cors.php`
3. Limpiar cache: `php artisan config:clear`

### Error 419 en login

1. Verificar que el frontend obtiene el CSRF cookie primero
2. Verificar `SANCTUM_STATEFUL_DOMAINS` incluye el dominio del frontend
3. Verificar que las cookies se envían con `withCredentials: true`

## 📚 Recursos Adicionales

- [Documentación de Laravel](https://laravel.com/docs/12.x)
- [Documentación de Sanctum](https://laravel.com/docs/12.x/sanctum)
- [Eloquent ORM](https://laravel.com/docs/12.x/eloquent)
- [API Resources](https://laravel.com/docs/12.x/eloquent-resources)

## 🎯 Próximas Mejoras

- [ ] Implementar API Resources para respuestas más controladas
- [ ] Agregar paginación a todos los endpoints
- [ ] Implementar filtros y búsqueda avanzada
- [ ] Agregar generación de reportes en PDF
- [ ] Implementar notificaciones (email/push)
- [ ] Agregar logs de auditoría
- [ ] Implementar caché de consultas frecuentes
- [ ] Agregar tests de integración completos

## 📄 Licencia

Este proyecto es privado y confidencial.

## 👥 Contribuidores

Desarrollado por el equipo de [Tu Institución]

---

**¿Necesitas ayuda con el despliegue?** Consulta [DEPLOYMENT.md](./DEPLOYMENT.md)
