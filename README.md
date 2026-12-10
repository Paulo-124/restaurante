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

8. Instalar las dependencias de frontend, si corresponde:

   ```bash
   npm install
   ```

9. Compilar los recursos del frontend:

   ```bash
   npm run build
   ```

10. Iniciar el servidor:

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

### Gestión de pedidos

- Creación de pedidos asociados a mesas activas y libres.
- Asociación del pedido con el mesero responsable.
- Consulta del detalle de los pedidos.
- Registro de productos y cantidades.
- Conservación del precio del producto al momento de agregarlo al pedido.
- Cálculo del subtotal excluyendo los productos cancelados.
- Envío de pedidos a cocina.
- Control de estados de los ítems.
- Solicitud de cuenta.
- Anulación de pedidos vacíos.
- Control de permisos mediante políticas de autorización.

### Tablero del salón

- Visualización de las mesas activas.
- Consulta del estado de cada mesa.
- Identificación del mesero responsable del pedido.
- Visualización de productos listos.
- Acceso al detalle de los pedidos según los permisos del usuario.
- Apertura de pedidos desde las mesas libres para los roles autorizados.
- Actualización automática del tablero cada 15 segundos.

## Roles del sistema

| Rol | Permisos principales |
|---|---|
| Administrador | Gestión de las funcionalidades implementadas y acceso a todos los pedidos. |
| Mesero | Consulta de productos y mesas, acceso al salón y gestión de sus propios pedidos. |
| Cocinero | Consulta de productos y acceso a las funciones de cocina autorizadas. |
| Cajero | Consulta de productos, mesas, salón y pedidos de otros usuarios; no puede crear pedidos. |

## Usuarios de prueba

Las siguientes cuentas iniciales están configuradas para las pruebas:

| Correo electrónico | Rol | Contraseña |
|---|---|---|
| admin@restaurante.test | Administrador | password |
| mesero@restaurante.test | Mesero | password |
| cocinero@restaurante.test | Cocinero | password |
| cajero@restaurante.test | Cajero | password |

Estas credenciales son únicamente para desarrollo y pruebas. No deben utilizarse en producción.

## Reglas de negocio de pedidos

1. **RN-01 – Un pedido abierto por mesa:** no se permite registrar dos pedidos abiertos para una misma mesa. La validación se realiza dentro de una transacción y se complementa con un índice único parcial en PostgreSQL.

2. **RN-02 – Cancelación autorizada de ítems:** el mesero solo puede cancelar ítems pendientes. La cancelación de un ítem en preparación requiere autorización del administrador, un motivo obligatorio y el registro correspondiente en la tabla `autorizaciones`.

3. **RN-03 – Productos activos y disponibles:** no se permite agregar productos inactivos o agotados a un pedido. La validación se realiza también en el servidor.

4. **RN-05 – Conservación del precio histórico:** al agregar un producto, se copia su precio vigente al campo `precio_unitario` del ítem. Los cambios posteriores en el precio del producto no modifican los pedidos anteriores.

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

Las pruebas funcionales del módulo de pedidos y tablero del salón se encuentran en:

`docs/pruebas/guia06-pedidos.md`

## Consideraciones sobre la base de datos

**Importante:** el comando `php artisan migrate:fresh --seed` elimina todas las tablas y vuelve a crearlas. No debe ejecutarse sobre una base de datos que contenga información que se desea conservar.

Para trabajar con una base de datos existente, revisar primero el estado de las migraciones y utilizar los comandos correspondientes sin reiniciar ni eliminar los datos.

---

Autor: Paulo César Huallpa Romero.