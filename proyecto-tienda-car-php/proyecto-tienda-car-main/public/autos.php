<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/datos/AutoDAO.php';
require_once __DIR__ . '/../src/datos/CategoriaDAO.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$busqueda = trim((string) ($_GET['q'] ?? ''));
$categoriaSeleccionada = trim((string) ($_GET['categoria'] ?? ''));
$errorCategoria = '';
$autos = [];
$categorias = [];
$servicioDisponible = true;

try {
    $conexion = conectar();
    $autoDAO = new AutoDAO($conexion);
    $categoriaDAO = new CategoriaDAO($conexion);
    $categorias = $categoriaDAO->obtenerTodas();

    if ($categoriaSeleccionada !== '') {
        if (!$categoriaDAO->existe($categoriaSeleccionada)) {
            throw new OutOfBoundsException("La categoría '$categoriaSeleccionada' no existe.");
        }
        $autos = $autoDAO->buscarPorCategoria($categoriaSeleccionada);
    } elseif ($busqueda !== '') {
        $autos = $autoDAO->buscarPorNombre($busqueda);
    } else {
        $autos = $autoDAO->obtenerTodos();
    }
} catch (OutOfBoundsException $error) {
    $errorCategoria = $error->getMessage();
    http_response_code(404);
} catch (AccesoDatosException $error) {
    $servicioDisponible = false;
    marcarServicioNoDisponible();
}
$totalAutos = count($autos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Catálogo de autos seminuevos con precio y detalle de cada unidad.">
    <title>Catálogo de autos | AutoCom</title>
    <link rel="icon" href="assets/img/sin-foto.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <a class="saltar" href="#contenido">Saltar al contenido</a>
    <header>
        <a class="logo" href="index.php">AutoCom</a>
        <nav aria-label="Principal">
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="autos.php" aria-current="page">Catálogo</a></li>
                <li><a href="alta-auto.php">Vender mi auto</a></li>
                <li><a href="contacto.php">Contacto</a></li>
            </ul>
        </nav>
    </header>
    <main id="contenido">
        <h1>Catálogo de autos</h1>
        <?php if ($servicioDisponible && $errorCategoria === ''): ?>
            <p class="texto-suave mb-2"><?= $totalAutos ?> autos disponibles</p>
        <?php endif; ?>

        <form class="busqueda" method="get" action="autos.php" role="search">
            <div class="campo">
                <label for="q">Buscar por marca o modelo</label>
                <input type="search" id="q" name="q" value="<?= escapar($busqueda) ?>" placeholder="Ej. Honda">
            </div>
            <button type="submit" class="boton">Buscar</button>
        </form>

        <nav aria-label="Filtrar por categoría" style="margin-bottom: 16px;">
            <a class="etiqueta" href="autos.php">Todas</a>
            <?php foreach ($categorias as $categoria): ?>
                <?php $nombreCat = $categoria->obtenerNombre(); ?>
                <a class="etiqueta" href="autos.php?categoria=<?= urlencode($nombreCat) ?>">
                    <?= escapar($nombreCat) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if (!$servicioDisponible): ?>
            <?php mostrarAvisoServicio(); ?>
        <?php elseif ($errorCategoria !== ''): ?>
            <div class="mensaje mensaje--error">
                <p><strong><?= escapar($errorCategoria) ?></strong></p>
            </div>
            <a class="boton mt-2" href="autos.php">Ver todo el catálogo</a>
        <?php elseif ($autos === []): ?>
            <?php if ($categoriaSeleccionada !== ''): ?>
                <p>No hay autos registrados en esta categoría.</p>
            <?php elseif ($busqueda !== ''): ?>
                <p>No encontramos autos con ese nombre.</p>
            <?php else: ?>
                <p>Aún no hay autos registrados en el catálogo.</p>
            <?php endif; ?>
        <?php else: ?>
            <section class="listado" aria-label="Lista de autos">
                <?php foreach ($autos as $auto): ?>
                    <?php mostrarTarjetaAuto($auto, 2); ?>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2026 AutoCom. Todos los derechos reservados.</p>
    </footer>
</body>
</html>