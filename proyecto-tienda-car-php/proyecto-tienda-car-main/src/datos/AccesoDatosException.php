<?php
declare(strict_types=1);

// Envuelve errores internos de acceso a datos para que las vistas no dependan de PDO.
class AccesoDatosException extends RuntimeException
{
}
