<?php
declare(strict_types=1);

// Uso:  php sql/generar-inserts.php
// Lee datos/datos.json e imprime los INSERT de categorias y autos para pegarlos en esquema.sql.

$rutaJson = __DIR__ . '/../datos/datos.json';
$autos = json_decode(
    (string) file_get_contents($rutaJson),
    true,
    512,
    JSON_THROW_ON_ERROR
);

$categorias = [];
foreach ($autos as $auto) {
    $nombre = (string) $auto['categoria'];
    if (!array_key_exists($nombre, $categorias)) {
        $categorias[$nombre] = count($categorias) + 1;
    }
}

$escapar = static fn(string $texto): string =>
    "'" . str_replace(["'", "\\"], ["''", "\\\\"], $texto) . "'";

echo "SET NAMES utf8mb4;\n\n";
echo "INSERT INTO categorias (id, nombre) VALUES\n";
$filasCategorias = [];
foreach ($categorias as $nombre => $id) {
    $filasCategorias[] = sprintf('    (%d, %s)', $id, $escapar($nombre));
}
echo implode(",\n", $filasCategorias) . ";\n\n";

echo "INSERT INTO autos\n";
echo "    (id, nombre, descripcion, precio, stock, categoria_id, imagen)\n";
echo "VALUES\n";
$filasAutos = [];
foreach ($autos as $auto) {
    $filasAutos[] = sprintf(
        '    (%d, %s, %s, %.2f, %d, %d, %s)',
        (int) $auto['id'],
        $escapar((string) $auto['nombre']),
        $escapar((string) $auto['descripcion']),
        (float) $auto['precio'],
        (int) $auto['stock'],
        $categorias[(string) $auto['categoria']],
        $escapar((string) $auto['imagen'])
    );
}
echo implode(",\n", $filasAutos) . ";\n";
