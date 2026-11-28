# Arquitectura de RedTutor

## Estilo arquitectónico

La aplicación sigue una arquitectura **MVC (Modelo - Vista - Controlador) organizada en capas**, desplegada como una aplicación web monolítica en PHP con una base de datos MySQL.

Se eligió este estilo porque es sencillo de entender y mantener para un equipo pequeño, separa claramente la interfaz de la lógica y de los datos, y permite que cada integrante trabaje en una capa sin interferir con las demás.

## Capas

| Capa | Responsabilidad | Carpeta |
|---|---|---|
| Presentación | Vistas que ve el usuario | `app/views/`, `public/` |
| Control | Recibe las peticiones, valida y decide qué respuesta dar | `app/controllers/`, `routes/` |
| Lógica y servicios | Reglas del negocio e integraciones con sistemas externos | `app/services/` |
| Acceso a datos | Consultas y persistencia en MySQL | `app/models/`, `app/config/database.php` |
| Datos | Base de datos relacional | `database/` |

## Recorrido de una petición

1. El navegador solicita una URL.
2. `public/index.php` recibe la petición y la entrega al enrutador.
3. `routes/routes.php` decide qué controlador atiende la ruta.
4. El controlador usa modelos y servicios, consulta MySQL y prepara los datos.
5. El controlador devuelve una vista al navegador.

## Sistemas externos

- **Auth0:** inicio y cierre de sesión de los usuarios y rol del perfil.
- **API de eventos (Kafka):** registro de eventos, por ejemplo cuando se crea una materia.

## Tecnologías

PHP, MySQL, Auth0, Composer, PHPUnit y Azure DevOps (Boards, Repos y Pipelines).

## Diagramas

Los diagramas están en [`diagramas/`](diagramas/). El diagrama de arquitectura es `diagramas/diagrama-arquitectura.png`.
