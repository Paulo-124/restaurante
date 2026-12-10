# Guía 06 · Módulo de pedidos y tablero del salón

**Proyecto:** Sistema de gestión de restaurante  
**Curso:** DSI406 · Tecnología Backend  
**Institución:** IES Público Túpac Amaru  
**Docente:** Ing. Timoteo Calderón Letona  
**Estado:** Implementado y probado  
**Fecha de pruebas:** 10 de diciembre de 2026

---

## 1. Objetivo

Implementar el módulo de pedidos del restaurante, permitiendo gestionar pedidos, agregar productos, controlar los estados de los ítems, enviar pedidos a cocina, solicitar la cuenta y anular pedidos según las reglas de negocio y los permisos de cada usuario.

También se implementó un tablero del salón que permite visualizar las mesas activas, sus estados y los pedidos asociados.

## 2. Funcionalidades implementadas

### 2.1. Gestión de pedidos

- Creación de pedidos asociados a mesas activas y libres.
- Asociación del pedido con el mesero responsable.
- Consulta del detalle de los pedidos.
- Agregado de productos a los pedidos.
- Registro del precio del producto al momento de agregarlo.
- Cálculo del subtotal excluyendo los ítems cancelados.
- Envío de pedidos a cocina.
- Solicitud de cuenta.
- Anulación de pedidos vacíos.
- Control de edición según el estado del pedido.

### 2.2. Gestión de estados de los ítems

Se implementaron los siguientes estados:

- Pendiente.
- En preparación.
- Listo.
- Entregado.
- Cancelado.

Las transiciones de estado se controlan mediante las reglas de negocio y las autorizaciones correspondientes.

### 2.3. Autorizaciones y políticas

Se implementó `PedidoPolicy` para controlar el acceso a los pedidos.

- El administrador puede consultar y gestionar cualquier pedido.
- El mesero puede consultar y gestionar sus propios pedidos.
- El cajero puede consultar pedidos de otros usuarios.
- El cocinero tiene acceso a las funciones de cocina, pero no al módulo general de pedidos ni al tablero del salón.

Las operaciones restringidas se controlan mediante autorizaciones y políticas.

### 2.4. Tablero del salón

Se implementó la ruta `/salon`, que permite:

- Visualizar las mesas activas.
- Consultar el estado de cada mesa.
- Identificar al mesero responsable del pedido abierto.
- Visualizar la cantidad de productos listos.
- Acceder al detalle de los pedidos autorizados.
- Abrir pedidos desde las mesas libres cuando el rol lo permite.
- Actualizar automáticamente la información cada 15 segundos.

## 3. Reglas de negocio

- Solo se pueden crear pedidos en mesas activas y libres.
- Una mesa queda ocupada al crearse un pedido.
- Los productos agregados conservan el precio registrado al momento de su incorporación.
- Los ítems cancelados no se incluyen en el subtotal.
- Los pedidos dejan de ser editables cuando corresponde según su estado.
- La cancelación de ítems requiere respetar las autorizaciones establecidas.
- Al solicitar la cuenta, la mesa cambia al estado de espera de cuenta.
- Si se agrega nuevamente un producto a un pedido que espera cuenta, la mesa vuelve a estar ocupada.
- No se permite anular un pedido que contiene productos mediante la acción destinada a pedidos vacíos.

## 4. Resultados de las pruebas

Las pruebas se realizaron utilizando las cuentas de administrador, mesero, cocinero y cajero.

| Código | Descripción | Resultado |
|---|---|---|
| CP17 | Cancelación de ítem pendiente por el mesero | Aprobada |
| CP18 | Cancelación de ítem en preparación por administrador con autorización y motivo | Aprobada |
| CP19 | Cambio de ítem listo a entregado | Aprobada |
| CP20 | Solicitud de cuenta y cambio de estado de mesa | Aprobada |
| CP21 | Agregar producto después de solicitar cuenta y recuperar estado ocupado | Aprobada |
| CP22 | Anulación de pedido vacío y liberación de mesa | Aprobada |
| CP23 | Impedir que un mesero consulte el pedido de otro usuario | Aprobada |
| CP24 | Permitir al cajero consultar pedidos y denegar la creación de pedidos | Aprobada |
| CP25 | Denegar el acceso del cocinero al módulo de pedidos y al salón | Aprobada |
| CP26 | Permitir al mesero consultar el tablero del salón | Aprobada |
| CP27 | Permitir al cajero consultar el tablero sin mostrar la opción de abrir pedidos | Aprobada |

## 5. Prueba de actualización automática

Se modificó temporalmente el estado de la mesa M06 mediante Tinker para comprobar la actualización del tablero.

**Resultado:** el tablero reflejó el cambio de ocupada a libre automáticamente, sin necesidad de actualizar manualmente el navegador.

La mesa M06 fue restaurada a su estado original: libre.

## 6. Control de acceso por roles

| Funcionalidad | Administrador | Mesero | Cocinero | Cajero |
|---|---|---|---|---|
| Consultar pedidos | Sí | Propios | No | Sí |
| Gestionar pedidos | Sí | Propios | No | No |
| Consultar tablero del salón | Sí | Sí | No | Sí |
| Abrir pedidos desde el salón | Sí | Sí | No | No |
| Acceder a cocina | Según permisos | Según permisos | Sí | Según permisos |

## 7. Observaciones sobre las pruebas

Las pruebas se realizaron sobre la base de datos existente del proyecto, conservando los registros y pedidos utilizados durante el desarrollo.

No se ejecutó `migrate:fresh --seed` ni se reinició la base de datos durante esta etapa de validación.

Los resultados documentados corresponden a las pruebas funcionales realizadas en el entorno local.

## 8. Conclusión

Se implementó el módulo de pedidos y el tablero del salón, incorporando controles de acceso, reglas de negocio, gestión de estados, autorizaciones y actualización automática.

Las pruebas funcionales realizadas confirmaron el comportamiento esperado de las operaciones principales y las restricciones de acceso según los roles definidos.

**Estado final:** Guía 06 implementada y pruebas funcionales registradas.