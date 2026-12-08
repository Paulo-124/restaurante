
# Guía 04: Módulo Mesas

## 1. Objetivo

Implementar la gestión de mesas del restaurante mediante Laravel, incluyendo listado, filtros, registro, edición, consulta de detalles y baja lógica.

## 2. Requisitos implementados

- RF-04: Registrar y configurar mesas.
- RF-05: Gestionar los estados de las mesas.
- RN-04: Impedir la baja de mesas ocupadas o con pedidos abiertos.

## 3. Pruebas funcionales

| N.º | Prueba | Resultado |
|---|---|---|
| 1 | Listar mesas activas | Aprobado |
| 2 | Mostrar todas las mesas | Aprobado |
| 3 | Buscar mesa por código M01 | Aprobado |
| 4 | Filtrar mesas por estado libre | Aprobado |
| 5 | Filtrar por capacidad mínima de 4 personas | Aprobado |
| 6 | Limpiar filtros del listado | Aprobado |
| 7 | Intentar registrar un código duplicado | Aprobado |
| 8 | Registrar código en minúsculas y normalizarlo | Aprobado |
| 9 | Validar capacidad mínima y máxima | Aprobado |
| 10 | Consultar ficha de una mesa | Aprobado |
| 11 | Editar capacidad conservando el mismo código | Aprobado |
| 12 | Impedir actualizar con código de otra mesa | Aprobado |
| 13 | Impedir la baja de una mesa ocupada | Aprobado |
| 14 | Dar de baja una mesa libre | Aprobado |
| 15 | Reactivar una mesa dada de baja | Aprobado |
| 16 | Verificar persistencia de los datos en PostgreSQL | Aprobado |

## 4. Evidencias y resultados

### Listado y filtros
Se verificó la búsqueda por código, el filtrado por estado, la capacidad mínima y la visualización de mesas activas e inactivas.

### Registro
Se comprobó la normalización de códigos a mayúsculas, la restricción de códigos duplicados y los límites de capacidad de 1 a 20 personas.

Se registró la mesa M10.

### Ficha y edición
Se comprobó la visualización del pedido actual y los últimos pedidos. También se verificó la actualización de la capacidad de M10 de 4 a 5 personas y el bloqueo de códigos duplicados.

### Baja lógica
Se comprobó que M01 no puede darse de baja porque tiene un pedido pendiente.

También se dio de baja M10 y posteriormente se reactivó correctamente.

### Base de datos
Se verificó mediante Tinker:

- Total de mesas: 10.
- Código: M10.
- Capacidad: 5.
- Estado: libre.
- Activa: true.

## 5. Verificación de rutas

Se ejecutó:

```bash
php artisan route:list --path=mesas
```

Resultado: 7 rutas registradas correctamente. No existe una ruta DELETE para mesas.

## 6. Conclusión

El módulo Mesas cumple las funcionalidades implementadas y las reglas de negocio verificadas. La baja lógica permite conservar los registros y la regla RN-04 impide dar de baja mesas que tienen pedidos pendientes.
