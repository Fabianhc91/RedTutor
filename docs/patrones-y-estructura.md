# Patrones de diseño y estructura del proyecto

## Estructura de carpetas

```
app/
  config/        Configuración de entorno y conexión a la base de datos
  controllers/   Controladores
  models/        Modelos de acceso a datos
  services/      Servicios e integraciones externas
  views/         Vistas (public/ para las pantallas sin sesión)
database/        Scripts SQL y modelo entidad-relación
docs/            Documentación y diagramas
public/          Punto de entrada (index.php) e imágenes
routes/          Definición de rutas
tests/           Pruebas unitarias
```

## Patrones aplicados

- **MVC:** separa la presentación (vistas), el control (controladores) y los datos (modelos).
- **Punto de entrada único (Front Controller):** todas las peticiones pasan por `public/index.php` y de ahí al enrutador `routes/routes.php`.
- **Capa de servicios:** las integraciones con sistemas externos (por ejemplo, el registro de eventos) están en `app/services/` y no en los controladores.
- **Configuración por variables de entorno:** las credenciales y parámetros viven en el archivo `.env`, que no se sube al repositorio. Se documenta cuáles son en `.env.example`.
- **Acceso a datos centralizado:** la conexión a MySQL se obtiene siempre desde `app/config/database.php`.

## Convenciones

- Una clase por archivo, con el nombre de la clase igual al del archivo.
- Controladores terminan en `Controller` y modelos en `Model`.
- Nombres de tablas y columnas en español y en minúsculas, con guion bajo (por ejemplo, `id_usuario`).
- Ningún secreto, contraseña o token se escribe en el código ni se sube al repositorio.
