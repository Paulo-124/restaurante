# Sistema web de gestión de restaurante

Proyecto integrador de DSI406 Tecnología Backend (Laravel + PostgreSQL).

Sistema web para la gestión de pedidos, cocina, mesas, productos, usuarios, caja y reportes de ventas.

## Tecnologías utilizadas

- Laravel 13.
- PHP 8.3.
- PostgreSQL 17 o superior.
- Eloquent ORM.
- PicoCSS.

## Requisitos

- PHP 8.3 o superior con la extensión `pdo_pgsql`.
- Composer 2.
- PostgreSQL 17 o superior.
- Node.js y npm (si se necesitan compilar los recursos del frontend).

## Instalación

1. Clonar el repositorio:

   ```bash
   git clone https://github.com/Paulo-124/restaurante.git
   ```

2. Ingresar al proyecto:

   ```bash
   cd restaurante
   ```

3. Instalar dependencias de PHP:

   ```bash
   composer install
   ```

4. Copiar el archivo de configuración:

   ```bash
   copy .env.example .env
   ```

5. Generar la clave de la aplicación:

   ```bash
   php artisan key:generate
   ```

6. Crear una base de datos llamada `restaurante` en PostgreSQL y configurar las credenciales en `.env`.

7. Ejecutar las migraciones y cargar los datos iniciales:

   ```bash
   php artisan migrate --seed
   ```

   Este procedimiento está destinado a una base de datos nueva. Antes de ejecutarlo en una base de datos existente, se deben revisar las migraciones y los seeders para evitar alterar o duplicar información.

8. Iniciar el servidor:

   ```bash
   php artisan serve
   ```

## Funcionalidades implementadas

### Catálogo de productos

- Consulta de productos.
- Registro y edición de productos.
- Activación y desactivación de productos.
- Gestión de categorías.

### Gestión de mesas

- Consulta de mesas.
- Registro y edición de mesas.
- Control del estado de las mesas.
- Activación y desactivación de mesas.

### Autenticación y control de acceso

- Inicio y cierre de sesión.
- Validación de credenciales.
- Limitación de intentos de inicio de sesión.
- Protección de rutas mediante middleware.
- Control de acceso según el rol del usuario.
- Gestión de usuarios.
- Activación y desactivación de cuentas.

## Roles del sistema

| Rol | Permisos principales |
|---|---|
| Administrador | Gestión de las funcionalidades implementadas |
| Mesero | Consulta de productos y mesas |
| Cocinero | Consulta de productos |
| Cajero | Consulta de productos y mesas |

## Usuarios de prueba

Las siguientes cuentas iniciales están configuradas para las pruebas:

| Correo electrónico | Rol | Contraseña |
|---|---|---|
| admin@restaurante.test | Administrador | password |
| mesero@restaurante.test | Mesero | password |
| cocinero@restaurante.test | Cocinero | password |
| cajero@restaurante.test | Cajero | password |

Estas credenciales son únicamente para desarrollo y pruebas. No deben utilizarse en producción.

## Reglas de integridad verificadas

Se realizaron pruebas en PostgreSQL para comprobar las siguientes restricciones:

1. **Un pedido abierto por mesa:** no se permite registrar dos pedidos abiertos para una misma mesa.
2. **Una caja abierta por cajero:** no se permite que un cajero tenga dos cajas abiertas simultáneamente.
3. **Comprobantes únicos:** no se permite repetir la combinación de serie y correlativo.
4. **Protección de productos:** no se permite eliminar un producto que esté asociado a un detalle de pedido.
5. **Estados válidos de las mesas:** PostgreSQL rechaza estados no permitidos, como `reservada`.
6. **Integridad de los datos:** se realizaron verificaciones de los registros de pedidos, productos y comprobantes después de las pruebas.

## Documentación de pruebas

Las pruebas funcionales de autenticación, autorización por roles y gestión de usuarios se encuentran en:

`docs/pruebas/guia05-autenticacion-roles.md`

## Consideraciones sobre la base de datos

**Importante:** el comando `php artisan migrate:fresh --seed` elimina todas las tablas y vuelve a crearlas. No debe ejecutarse sobre una base de datos que contenga información que se desea conservar.

Para trabajar con una base de datos existente, revisar primero el estado de las migraciones y utilizar los comandos correspondientes sin reiniciar ni eliminar los datos.

---

Autor: Paulo César Huallpa Romero.
