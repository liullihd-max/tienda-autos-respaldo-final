# proyecto-tienda-car

Catálogo de {{autos}} con {{pago con targeta}}. Proyecto de la asignatura Aplicaciones Web (E-APW-2), grupo 401.

## Vista previa

https://glorious-space-computing-machine-wr64jg574wxv3g4x.github.dev

## Dominio y entidades

| Entidad del curso | Equivalente en mi proyecto |
|---|---|
| Categoria | autos |
| Producto | auto-detalle |
| Cliente / Usuario | autos |
| Pedido + DetallePedido | alta-auto |

El modelo de la base de datos (tablas reales) está en `docs/modelo-de-datos.md`.

## Estructura

```
(raíz del repositorio)
├── .devcontainer/            Entorno de Codespaces: PHP + MariaDB + Adminer
├── .gitignore
├── dev/                      Adminer (lo descarga instalar-entorno.sh; no se versiona)
├── entorno/
│   └── verificar-entorno.php
└── proyecto-tienda-car-php/proyecto-tienda-car-main/
    ├── README.md
    ├── datos/datos.json
    ├── docs/
    ├── entorno/probar-dao.php
    ├── public/               Vistas: index, autos, auto-detalle, alta-auto, contacto
    ├── sql/                  esquema.sql, er-autocom.dbml, generar-inserts.php
    └── src/
        ├── config/           conexion.ejemplo.php (conexion.php no se sube a GitHub)
        ├── datos/            conectar, AccesoDatosException, AutoDAO, CategoriaDAO, RepositorioAutos
        ├── modelos/          Auto, Categoria
        └── utilidades/       vistas.php
```

## Estado

Unidad II (front end) completa. Unidad III (back end en PHP): el catálogo ya lee de MariaDB mediante PDO y una capa de acceso a datos (`AutoDAO`, `CategoriaDAO`). Pendiente: guardar autos desde `alta-auto.php`.

## Entorno de desarrollo

El entorno se arma en GitHub Codespaces con `.devcontainer/`: PHP con `pdo_mysql`, MariaDB y Adminer.

Desde la **raíz del repositorio**:

- Verificar: `php entorno/verificar-entorno.php`
- Administrar la base: `php -S localhost:8080 -t dev` y abrir `/adminer.php`
- Si MariaDB no está iniciada: `bash .devcontainer/iniciar-mariadb.sh`

Desde la **carpeta del proyecto** (`proyecto-tienda-car-php/proyecto-tienda-car-main`):

- Crear la conexión local, una sola vez: `cp src/config/conexion.ejemplo.php src/config/conexion.php`
- Servir la aplicación: `php -S localhost:3000 -t public`

Datos de desarrollo: servidor `127.0.0.1`, puerto `3306`, base `proyecto`, usuario `app`.

## Cómo recrear la base de datos

1. Con MariaDB iniciada, desde la carpeta del proyecto: `mysql -u app -papp123 -h 127.0.0.1 proyecto < sql/esquema.sql`
2. Comprueba con este JOIN que los datos coinciden con `datos/datos.json`:

```sql
SELECT a.id, a.nombre, c.nombre AS categoria, a.precio,
       a.descripcion, a.stock, a.imagen
FROM autos a
INNER JOIN categorias c ON c.id = a.categoria_id
ORDER BY a.id;
```

3. Abre `http://localhost:3000/autos.php`; debe mostrar los mismos seis autos que traía `datos.json`.

Para regenerar los INSERT iniciales desde el JSON:

```bash
php sql/generar-inserts.php
```

## Capa de acceso a datos

`AutoDAO` concentra las consultas de autos y convierte cada fila de MariaDB en objetos `Auto`. Expone `obtenerTodos()`, `buscarPorId()`, `buscarPorNombre()` y `buscarPorCategoria()`. `CategoriaDAO` obtiene las categorías y comprueba si una categoría solicitada existe. Las vistas no escriben SQL ni reciben excepciones de PDO. `RepositorioAutos` (lectura desde `datos.json`) se conserva como referencia, pero ninguna vista lo usa ya.

Prueba la capa sin abrir el navegador, desde la carpeta del proyecto:

```bash
php entorno/probar-dao.php
```

El script debe mostrar siete comprobaciones `[OK]`. Si MariaDB está apagada, las vistas muestran un aviso general y responden con 503; el detalle técnico queda registrado en la terminal del servidor.

## Bitácora S9

- Al cambiar el precio de un auto en la base, el catálogo, la ficha y el inicio muestran el nuevo valor porque las tres vistas consultan el mismo DAO.
- La excepción propia separa el problema de acceso a datos de los detalles de PDO. Cada vista captura `AccesoDatosException` y muestra un mensaje seguro, mientras `conectar()` y el DAO conservan el error original en el registro del servidor.
- Las sentencias preparadas mantienen el texto recibido del usuario fuera del SQL. Los parámetros `:id`, `:texto` y `:categoria` permiten buscar fragmentos y categorías sin concatenar datos de entrada en la consulta.
- Los resultados del filtro se separan entre categoría inexistente y categoría válida sin autos. `CategoriaDAO::existe()` identifica la inexistencia y la vista devuelve 404 con un mensaje específico; `buscarPorCategoria()` devuelve una lista vacía cuando la categoría existe pero no tiene autos.

## Bitácora U2S06

1. {{respuesta a la pregunta 1}}
2. {{respuesta a la pregunta 2}}
3. {{respuesta a la pregunta 3}}

## Preguntas de la bitácora U3S08

1. {{respuesta a la pregunta 1}}
2. {{respuesta a la pregunta 2}}
3. {{respuesta a la pregunta 3}}
