# Guía 05: Autenticación y roles

## 1. Objetivo

Implementar la autenticación de usuarios y el control de acceso según los roles del sistema de restaurante.

Se desarrollaron las funcionalidades RF-01 (autenticación y control de acceso) y RF-02 (gestión de usuarios).

## 2. Roles del sistema

El sistema contempla cuatro roles:

| Rol | Permisos principales |
|---|---|
| Administrador | Acceso completo a las funcionalidades implementadas |
| Mesero | Consulta de productos y mesas |
| Cocinero | Consulta de productos |
| Cajero | Consulta de productos y mesas |

La gestión de categorías, productos, mesas y usuarios está restringida al administrador.

## 3. Pruebas de autenticación (RF-01)

Se realizaron las siguientes pruebas funcionales:

| N.º | Prueba | Resultado esperado | Resultado |
|---|---|---|---|
| 1 | Iniciar sesión con credenciales válidas | Permitir el acceso al sistema | Correcto |
| 2 | Iniciar sesión con credenciales incorrectas | Rechazar el acceso | Correcto |
| 3 | Iniciar sesión con un usuario inactivo | Rechazar el acceso | Correcto |
| 4 | Cerrar sesión | Finalizar la sesión y regresar al login | Correcto |
| 5 | Superar el límite de intentos de acceso | Bloquear temporalmente nuevos intentos | Correcto |
| 6 | Acceder a una ruta protegida sin autenticación | Solicitar inicio de sesión | Correcto |

### 3.1. Limitación de intentos

Se configuró el middleware `throttle:5,1` en la ruta de autenticación.

Durante las pruebas, después de superar los cinco intentos permitidos, Laravel respondió con el estado HTTP 429 (Too Many Attempts).

## 4. Pruebas de autorización por roles

Se verificó la visibilidad de las opciones del menú y el acceso a las funcionalidades.

| Funcionalidad | Administrador | Mesero | Cocinero | Cajero |
|---|---|---|---|---|
| Consultar productos | Permitido | Permitido | Permitido | Permitido |
| Gestionar productos | Permitido | Denegado | Denegado | Denegado |
| Gestionar categorías | Permitido | Denegado | Denegado | Denegado |
| Consultar mesas | Permitido | Permitido | Denegado | Permitido |
| Gestionar mesas | Permitido | Denegado | Denegado | Denegado |
| Gestionar usuarios | Permitido | Denegado | Denegado | Denegado |

También se verificó el acceso directo a una ruta restringida utilizando un usuario sin permisos. El sistema respondió con el error 403 (Acceso denegado).

## 5. Pruebas de gestión de usuarios (RF-02)

Se realizaron las siguientes pruebas funcionales:

| N.º | Prueba | Resultado esperado | Resultado |
|---|---|---|---|
| 1 | Consultar listado de usuarios | Mostrar usuarios registrados | Correcto |
| 2 | Registrar un usuario | Guardar usuario con sus datos y rol | Correcto |
| 3 | Editar un usuario | Actualizar sus datos correctamente | Correcto |
| 4 | Editar sin cambiar contraseña | Conservar la contraseña anterior | Correcto |
| 5 | Desactivar un usuario | Cambiar su estado a inactivo | Correcto |
| 6 | Iniciar sesión con usuario inactivo | Rechazar el acceso | Correcto |
| 7 | Reactivar un usuario | Cambiar su estado a activo | Correcto |
| 8 | Iniciar sesión con usuario reactivado | Permitir el acceso | Correcto |
| 9 | Cambiar el propio rol del administrador | Rechazar la operación | Correcto |
| 10 | Desactivar la propia cuenta del administrador | Rechazar la operación | Correcto |

## 6. Verificación de datos

Se consultó la tabla `users` mediante Laravel Tinker.

Se encontraron cinco usuarios:

- Administrador.
- Mesero.
- Cocinero.
- Cajero.
- Usuario de prueba.

Las cuatro cuentas originales permanecieron intactas. El usuario de prueba quedó activo con el rol de cajero.

No se realizaron operaciones de reinicio o eliminación de la base de datos.

## 7. Resultado final

Las pruebas de autenticación, cierre de sesión, limitación de intentos, autorización por roles y gestión de usuarios se completaron satisfactoriamente.

Las funcionalidades implementadas permiten controlar el acceso al sistema y administrar las cuentas de los usuarios según sus respectivos roles.
