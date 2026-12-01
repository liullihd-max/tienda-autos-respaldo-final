# Laboratorio de integridad — U3S08

Cada fila provoca un error a propósito en Adminer (`http://localhost:8080/adminer.php`, base `proyecto`).
La columna de error indica el que corresponde a las reglas de `sql/esquema.sql`; **confírmalo al ejecutar la sentencia** y corrige el texto si tu versión de MariaDB muestra algo distinto.

| # | Qué provoqué | Error (número y mensaje) | Regla de mi esquema que lo causó | Qué habría pasado con mi datos.json |
|---|---|---|---|---|
| 1 | Auto con categoría inexistente | #1452 Cannot add or update a child row | FOREIGN KEY `autos.categoria_id` → `categorias.id` | Un auto podría quedar con una categoría inventada, que ningún filtro del catálogo reconocería. |
| 2 | Categoría con nombre repetido | #1062 Duplicate entry | UNIQUE `uq_categorias_nombre` | Habría "Sedán" escrito varias veces y el filtro mostraría categorías duplicadas o inconsistentes. |
| 3 | Borrar una categoría con autos | #1451 Cannot delete or update a parent row | FOREIGN KEY sin borrado en cascada | Los autos quedarían sin categoría, o habría que editar cada auto a mano. |
| 4 | Auto sin descripción | #1364 Field 'descripcion' doesn't have a default value | `descripcion` es NOT NULL y no tiene DEFAULT | La tarjeta y la ficha saldrían sin texto y se rompería el contrato de datos de `Auto`. |
| 5 | Consulta con la tabla mal escrita | #1146 Table 'proyecto.autoos' doesn't exist | El nombre real de la tabla es `autos` | Con el JSON no existen tablas ni consultas; un nombre mal escrito solo se notaría al leer el archivo, no al consultar. |

## Sentencias para provocarlos

```sql
-- 1
INSERT INTO autos (nombre, descripcion, precio, stock, categoria_id, imagen)
VALUES ('Prueba', 'Prueba', 1.00, 1, 999, 'assets/img/sin-foto.svg');

-- 2
INSERT INTO categorias (nombre) VALUES ('Sedán');

-- 3
DELETE FROM categorias WHERE nombre = 'Sedán';

-- 4  (se omite la columna descripcion)
INSERT INTO autos (nombre, precio, stock, categoria_id, imagen)
VALUES ('Prueba', 1.00, 1, 1, 'assets/img/sin-foto.svg');

-- 5
SELECT * FROM autoos;
```
