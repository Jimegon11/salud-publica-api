# Salud pública · API Laravel

Simulación académica con Laravel 13 y SQLite. Usa solo datos ficticios. El proyecto está pensado para ejecutarse en local y las claves de demostración son públicas.

## Arranque

Necesitas PHP 8.3 o superior, PDO SQLite, Composer y Postman. Ejecuta estos comandos desde la raíz en la primera instalación.

```sh
composer setup
php artisan serve --host=127.0.0.1 --port=8123
```

El primer comando instala dependencias, genera la clave local, crea la base de datos y carga los ejemplos. Para arrancar de nuevo basta el segundo. La API no utiliza sesiones ni necesita un frontend.

## Probar la entrega con Postman

El [workspace local](postman/) contiene la [colección nativa](postman/collections/Salud/) y el [entorno Local](postman/environments/Local.environment.yaml). Para ejecutar desde la raíz en otra terminal con Postman CLI:

```sh
postman collection run postman/collections/Salud -e postman/environments/Local.environment.yaml
```

También puedes usar la aplicación de Postman con tu sesión iniciada.

1. Abre un workspace y pulsa **Import**. Selecciona [la colección JSON](importar/Salud.postman_collection.json) y [el entorno JSON](importar/Local.postman_environment.json).
2. Selecciona **Salud local** y abre **Salud pública · API Laravel**.
3. Pulsa **Run** y ejecuta las cinco carpetas en orden, una iteración. El prefijo de cada petición es el código HTTP esperado y lo utiliza el script de comprobación.
4. Comprueba los resultados. Se esperan **27 peticiones y 66 comprobaciones sin fallos**. Los casos 401, 403, 404, 405 y 422 verifican errores intencionados.

Se han probado ambas versiones exclusivamente en Postman CLI 1.98.0. Consulta el [informe de la colección nativa](resultado-postman.txt) y el [informe JUnit del JSON](importar/resultado.xml).

El registro genera un correo aleatorio en cada ejecución. Los tres inicios de sesión guardan los identificadores y tokens como variables de colección. Las pruebas actualizan las medidas y alergias de Ana, agregan una consulta y comprueban que Leo no la ve. Al terminar se revocan los tokens. Para repetir llamadas privadas sueltas, vuelve a ejecutar los logins correspondientes. Si cambias de puerto, ajusta `baseUrl` en el entorno.

## Usuarios del seeder

| Rol | Nombre | Correo |
|---|---|---|
| Médico | Vega Demo | medico@example.test |
| Paciente | Ana Ejemplo | ana@example.test |
| Paciente | Leo Ejemplo | leo@example.test |

Contraseña local común de demostración `DemoSalud!2026`. Cada paciente parte con una consulta ficticia. El registro público solo permite crear pacientes.

## Rutas

Base local `http://127.0.0.1:8123/api`. Envía cuerpos JSON y usa `Authorization: Bearer <token>` en las rutas privadas.

| Método | Ruta | Acceso | Función o campos |
|---|---|---|---|
| POST | /registro | Público | name, email, password y opcionalmente weight_kg y height_cm |
| POST | /login | Público | email y password. Devuelve token, caducidad y usuario |
| GET | /paciente | Paciente | Ficha propia con historial y médico de cada consulta |
| PATCH | /paciente | Paciente | weight_kg, height_cm o ambos |
| GET | /pacientes/{id} | Médico | Ficha e historial completo de un paciente |
| POST | /pacientes/{id}/historial | Médico | date (AAAA-MM-DD), diagnosis y treatment |
| PATCH | /pacientes/{id}/alergias | Médico | allergies, una lista de textos. Una lista vacía elimina todas |
| POST | /logout | Ambos | Revoca el token actual |

Cada login genera un token aleatorio de 256 bits válido ocho horas. Solo se almacena el hash SHA-256. El médico autor se obtiene del token. Los pacientes no eligen el identificador de su ficha.

El middleware global `ApiBoundary` aplica try/catch a todas las peticiones. El manejador de Laravel también llama a `ApiResponse` para unificar las excepciones interceptadas dentro del enrutador. Ejemplo de respuesta con estado 403:

```json
{
  "success": false,
  "message": "Acceso denegado para este rol.",
  "data": null
}
```

