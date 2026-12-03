# Sistema web de gestión de restaurante

Proyecto integrador de DSI406 Tecnología Backend (Laravel + PostgreSQL).

Sistema para la gestión de pedidos, cocina, mesas, caja y reportes de ventas.

## Requisitos

- PHP 8.3 o superior con extensión `pdo_pgsql`.
- Composer 2.
- PostgreSQL 18 o superior.

## Instalación

1. Clonar el repositorio:

   ```bash
   git clone https://github.com/Paulo-124/restaurante.git
   ```

2. Ingresar al proyecto:

   ```bash
   cd restaurante
   ```

3. Instalar dependencias:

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

6. Crear la base de datos `restaurante` en PostgreSQL y configurar las credenciales en `.env`.

7. Ejecutar las migraciones y los seeders:

   ```bash
   php artisan migrate --seed
   ```

8. Iniciar el servidor:

   ```bash
   php artisan serve
   ```

## Datos de prueba

Para cargar los datos iniciales se utiliza:

```bash
php artisan migrate:fresh --seed
```

**Nota:** `migrate:fresh` elimina todas las tablas existentes antes de volver a crearlas. Utilizar únicamente en entornos de desarrollo.

### Usuarios de prueba

| Correo electrónico | Rol | Contraseña |
|---|---|---|
| admin@restaurante.test | administrador | password |
| mesero@restaurante.test | mesero | password |
| cocinero@restaurante.test | cocinero | password |
| cajero@restaurante.test | cajero | password |

### Datos registrados

- 4 usuarios.
- 4 categorías.
- 14 productos (13 activos).
- 9 mesas (8 activas).
- 9 pedidos (6 pagados y 3 abiertos).
- 6 comprobantes.
- 2 cajas (1 cerrada y 1 abierta).

## Reglas de integridad verificadas

Se realizaron pruebas en PostgreSQL para comprobar las siguientes restricciones:

1. **Un pedido abierto por mesa:** no se permite registrar dos pedidos abiertos para una misma mesa.
2. **Una caja abierta por cajero:** no se permite que un cajero tenga dos cajas abiertas simultáneamente.
3. **Comprobantes únicos:** no se permite repetir la combinación de serie y correlativo.
4. **Protección de productos:** no se permite eliminar un producto que esté asociado a un detalle de pedido.
5. **Estados válidos de las mesas:** PostgreSQL rechaza estados no permitidos, como `reservada`.
6. **Integridad de los datos:** después de las pruebas se verificaron los conteos de pedidos, productos y comprobantes, manteniéndose en 9, 14 y 6 respectivamente.

## Tecnologías utilizadas

- Laravel 13.
- PHP 8.3.
- PostgreSQL 18.
- Eloquent ORM.

Autor: Paulo César Huallpa Romero.
