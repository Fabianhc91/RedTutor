# Flujo de trabajo: ramas, commits y Pull Requests

## Ramas

| Rama | Uso |
|---|---|
| `main` | Versión estable del proyecto |
| `integration` | Integración y pruebas antes de pasar a `main` |
| `develop` | Rama de desarrollo; recibe el trabajo de las ramas feature |
| `feature/*` | Una rama por historia de usuario o tarea, por ejemplo `feature/HU-1.2-estructura-backend` |

Flujo obligatorio: `feature/*` → `develop` → `integration` → `main`. Nadie sube código directamente a `integration` ni a `main`.

## Commits

El mensaje describe el cambio e incluye el número del elemento de trabajo en Azure Boards con `#`, para que quede enlazado:

```
Crear estructura base del backend #23
```

## Pull Requests

1. Cada Pull Request enlaza la historia de usuario y sus tareas (sección *Work items*).
2. Cada Pull Request dispara el pipeline de validaciones en Azure Pipelines:
   - Análisis estático de seguridad del código (SAST)
   - Análisis de dependencias con OWASP Dependency-Check
   - Pruebas unitarias con umbral mínimo de cobertura
   - Detección de secretos o credenciales expuestas
3. El Pull Request no se puede completar si alguna validación falla.

## Reglas

- No subir `.env`, `vendor/` ni reportes generados (están en `.gitignore`).
- Actualizar la rama antes de subir (`git pull`) para evitar conflictos.
- Cerrar la tarea en Azure Boards cuando el cambio esté integrado.
