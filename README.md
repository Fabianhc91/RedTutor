# RedTutor

Plataforma web de tutorías voluntarias entre estudiantes y tutores. Los módulos principales son **usuarios** y **materias**, y se complementa con tutorías, disponibilidad de tutores, notificaciones, confirmaciones, historial de estados, valoraciones y la relación entre tutores y materias.

## Tecnologías

- PHP (arquitectura MVC)
- MySQL
- Auth0 (autenticación)
- Composer (dependencias) y PHPUnit (pruebas unitarias)
- Azure DevOps (Boards, Repos y Pipelines)

## Estructura del repositorio

| Carpeta | Contenido |
|---|---|
| `app/config/` | Configuración de entorno y conexión a la base de datos |
| `app/controllers/` | Controladores (reciben la petición y coordinan la respuesta) |
| `app/models/` | Modelos (acceso a datos) |
| `app/services/` | Servicios (lógica y conexiones con sistemas externos) |
| `app/views/` | Vistas HTML/PHP |
| `public/` | Punto de entrada web (`index.php`) e imágenes |
| `routes/` | Definición de rutas |
| `database/` | Scripts SQL y modelo de datos |
| `tests/` | Pruebas unitarias |
| `docs/` | Documentación: arquitectura, patrones, flujo de trabajo y diagramas |

## Configuración local

1. Copia `.env.example` como `.env` y completa los valores (el `.env` nunca se sube al repositorio).
2. Instala las dependencias con `composer install`.
3. Crea la base de datos ejecutando el script de la carpeta `database/`.
4. Apunta el servidor web a la carpeta `public/`.

## Documentación

- [Arquitectura](docs/arquitectura.md)
- [Patrones y estructura](docs/patrones-y-estructura.md)
- [Flujo de trabajo (ramas, commits y Pull Requests)](docs/flujo-de-trabajo.md)
- Diagramas: carpeta [`docs/diagramas/`](docs/diagramas/)
