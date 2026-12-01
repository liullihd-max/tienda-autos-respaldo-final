# Revisión de Código Limpio — U3S09

| # | Principio | Qué encontré (archivo y método) | Qué cambié | Commit |
|---|---|---|---|---|
| 1 | Comentarios útiles (cap. 4) | `conectar.php:conectar()` no explicaba por qué los errores de PDO no salen tal cual hacia las vistas. | Se agregó un comentario breve sobre la frontera y la justificación de `AccesoDatosException`. | {{commit}} |
| 2 | Manejo de errores (cap. 7) | Los errores de PDO podían salir de `conectar()` y no existía una excepción propia para las vistas. `auto-detalle.php` además usaba `$auto` en la miga de pan aunque la base estuviera caída. | `conectar()` y `AutoDAO::leerRegistros()` convierten `PDOException` en `AccesoDatosException` y registran el detalle técnico. En `auto-detalle.php` el texto del título y de la miga se calcula una sola vez y no depende de que exista `$auto`. | {{commit}} |
| 3 | Fronteras o DRY (cap. 12) | Cada vista creaba su `RepositorioAutos` y leía `datos.json`; el aviso de servicio no tenía una función compartida. | `index.php`, `autos.php` y `auto-detalle.php` usan `AutoDAO`; el aviso vive en `vistas.php`; las categorías se separaron en `CategoriaDAO`. | {{commit}} |
