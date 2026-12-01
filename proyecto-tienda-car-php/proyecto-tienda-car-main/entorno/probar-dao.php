<?php
declare(strict_types=1);

// Uso, desde la carpeta del proyecto:  php entorno/probar-dao.php
// Prueba AutoDAO contra MariaDB sin abrir el navegador.

require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/datos/AutoDAO.php';

$fallos = 0;

function comprobar(string $descripcion, bool $cumplida): void
{
    global $fallos;

    echo sprintf("[%-5s] %s\n", $cumplida ? 'OK' : 'FALLO', $descripcion);
    if (!$cumplida) {
        $fallos++;
    }
}

function lanza(callable $operacion, string $claseEsperada): bool
{
    try {
        $operacion();
    } catch (Throwable $error) {
        return $error instanceof $claseEsperada;
    }

    return false;
}

echo "Prueba del AutoDAO\n\n";

$conexion = conectar();
$dao = new AutoDAO($conexion);

$todos = $dao->obtenerTodos();
comprobar('obtenerTodos() devuelve al menos un auto', count($todos) > 0);
comprobar('obtenerTodos() devuelve objetos Auto', $todos[0] instanceof Auto);

$primero = $todos[0];
comprobar(
    'buscarPorId() encuentra un auto que existe',
    $dao->buscarPorId($primero->obtenerId())->obtenerNombre() === $primero->obtenerNombre()
);
comprobar(
    'buscarPorId() lanza OutOfBoundsException si no existe',
    lanza(fn () => $dao->buscarPorId(999999), OutOfBoundsException::class)
);

$fragmento = substr($primero->obtenerNombre(), 0, 4);
comprobar(
    "buscarPorNombre('$fragmento') encuentra el primer auto",
    count($dao->buscarPorNombre($fragmento)) >= 1
);
comprobar(
    'buscarPorNombre("\' OR \'1\'=\'1") se trata como texto, no como SQL',
    count($dao->buscarPorNombre("' OR '1'='1")) === 0
);

// Cambiar de base hace que la tabla "autos" deje de existir y fuerza una falla real de PDO.
$conexion->exec('USE information_schema');
comprobar(
    'una falla de la base se convierte en AccesoDatosException',
    lanza(fn () => $dao->obtenerTodos(), AccesoDatosException::class)
);

echo $fallos === 0
    ? "\nResultado: el DAO funciona como se espera.\n"
    : "\nResultado: hay $fallos prueba(s) con FALLO.\n";
exit($fallos === 0 ? 0 : 1);
