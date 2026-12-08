
# Guía 03: Pruebas del Módulo Catálogo

## 1. Información general

- **Proyecto:** Sistema de Gestión de Restaurante
- **Módulo:** Catálogo
- **Guía:** 03
- **Tecnología:** Laravel 13, PHP 8.3 y PostgreSQL 17
- **Interfaz:** Blade
- **Validaciones:** Form Requests
- **Fecha de pruebas:** Diciembre de 2026
- **Estado:** Pruebas funcionales realizadas correctamente

## 2. Objetivo

Verificar el funcionamiento del módulo Catálogo, comprobando el registro, consulta, edición, búsqueda, filtrado, activación, desactivación y eliminación de categorías y productos.

También se comprueba que las validaciones impidan registrar información incorrecta y que se protejan los productos relacionados con pedidos.

## 3. Entorno de pruebas

| Elemento | Configuración |
|---|---|
| Sistema operativo | Windows |
| Servidor local | Laragon |
| Framework | Laravel 13 |
| Lenguaje | PHP 8.3 |
| Base de datos | PostgreSQL 17 |
| Navegador | Google Chrome |
| Editor | Visual Studio Code |

## 4. Casos de prueba

### 4.1. Gestión de categorías

| Código | Caso de prueba | Resultado esperado | Resultado |
|---|---|---|---|
| CAT-01 | Visualizar categorías | Mostrar las categorías registradas | Correcto |
| CAT-02 | Registrar categoría | Guardar una nueva categoría | Correcto |
| CAT-03 | Editar categoría | Actualizar sus datos | Correcto |
| CAT-04 | Eliminar categoría sin productos | Permitir su eliminación | Correcto |
| CAT-05 | Eliminar categoría con productos | Impedir su eliminación | Correcto |

### 4.2. Listado y consulta de productos

| Código | Caso de prueba | Resultado esperado | Resultado |
|---|---|---|---|
| PRO-01 | Visualizar productos | Mostrar el catálogo | Correcto |
| PRO-02 | Buscar por nombre | Mostrar coincidencias | Correcto |
| PRO-03 | Filtrar por categoría | Mostrar productos de la categoría seleccionada | Correcto |
| PRO-04 | Filtrar productos activos | Mostrar productos activos | Correcto |
| PRO-05 | Filtrar productos inactivos | Mostrar productos inactivos | Correcto |
| PRO-06 | Paginación | Mostrar máximo 10 productos por página | Correcto |
| PRO-07 | Consultar detalle | Mostrar información completa del producto | Correcto |

### 4.3. Registro de productos

| Código | Caso de prueba | Resultado esperado | Resultado |
|---|---|---|---|
| REG-01 | Enviar formulario vacío | Impedir el registro por campos obligatorios | Correcto |
| REG-02 | Registrar nombre duplicado | Mostrar mensaje de nombre existente | Correcto |
| REG-03 | Registrar precio inferior a S/ 0.50 | Rechazar el precio | Correcto |
| REG-04 | Registrar producto válido | Guardar el producto correctamente | Correcto |

### 4.4. Edición de productos

| Código | Caso de prueba | Resultado esperado | Resultado |
|---|---|---|---|
| EDI-01 | Abrir formulario de edición | Mostrar los datos actuales | Correcto |
| EDI-02 | Actualizar producto | Guardar los cambios | Correcto |
| EDI-03 | Verificar cambios en el listado | Mostrar los datos actualizados | Correcto |
| EDI-04 | Actualizar con nombre duplicado | Rechazar el nombre existente | Correcto |

### 4.5. Estado y eliminación de productos

| Código | Caso de prueba | Resultado esperado | Resultado |
|---|---|---|---|
| EST-01 | Desactivar producto | Cambiar estado a inactivo | Correcto |
| EST-02 | Activar producto | Cambiar estado a activo | Correcto |
| ELI-01 | Solicitar eliminación | Mostrar confirmación | Correcto |
| ELI-02 | Cancelar eliminación | Mantener el producto | Correcto |
| ELI-03 | Eliminar producto sin pedidos | Permitir eliminación | Correcto |
| ELI-04 | Eliminar producto con pedidos | Impedir eliminación | Correcto |

## 5. Reglas de negocio verificadas

- No se permite registrar productos con nombres duplicados.
- El nombre del producto es obligatorio.
- El precio debe ser numérico y estar entre S/ 0.50 y S/ 9999.99.
- El precio admite hasta dos decimales.
- Los productos pueden activarse y desactivarse.
- No se permite eliminar categorías que tengan productos asociados.
- No se permite eliminar productos que tengan pedidos asociados.
- Se conservan los registros históricos de pedidos.

## 6. Resultados obtenidos

Las pruebas funcionales realizadas permitieron comprobar el funcionamiento del módulo Catálogo.

Se verificaron las operaciones CRUD de categorías y productos, los filtros, la búsqueda, la paginación, las validaciones de formularios y las restricciones de eliminación.

Los resultados observados durante las pruebas fueron satisfactorios.

## 7. Conclusión

Se completó satisfactoriamente el desarrollo y las pruebas funcionales del módulo Catálogo del Sistema de Gestión de Restaurante.

La implementación permite administrar categorías y productos, controlar sus estados y proteger la integridad de la información relacionada con los pedidos.

El módulo queda preparado para continuar con el desarrollo de los siguientes componentes del sistema.
