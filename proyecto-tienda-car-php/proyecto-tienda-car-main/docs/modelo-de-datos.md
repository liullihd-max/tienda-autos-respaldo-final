# Modelo de datos — AutoCom

| Entidad del curso | Mi tabla | Qué guarda |
|---|---|---|
| Categoria | categorias | Nombre único de cada categoría de auto (Sedán, SUV, Deportivo…). |
| Producto | autos | Datos de cada auto (nombre, descripción, precio, unidades y foto) y su categoría mediante categoria_id. |
| Cliente | clientes | Datos personales y contraseña cifrada de cada cliente. |
| Usuario | usuarios | Usuarios administrativos y sus credenciales cifradas. |
| Pedido | pedidos | Pedido o apartado de un cliente, fecha y estado. |
| DetallePedido | detalles_pedido | Autos incluidos en un pedido, cantidad y precio unitario al momento de la compra. |

Diagrama: `sql/er-autocom.dbml` (se puede pegar en https://dbdiagram.io para verlo).
