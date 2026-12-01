<?php
declare(strict_types=1);

require_once __DIR__ . '/../modelos/Categoria.php';
require_once __DIR__ . '/AccesoDatosException.php';

class CategoriaDAO
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    /** @return Categoria[] */
    public function obtenerTodas(): array
    {
        try {
            $sentencia = $this->conexion->prepare(
                'SELECT id, nombre FROM categorias ORDER BY nombre'
            );
            $sentencia->execute();
            $registros = $sentencia->fetchAll();
        } catch (PDOException $error) {
            error_log('CategoriaDAO: ' . $error->getMessage());
            throw new AccesoDatosException(
                'No se pudieron consultar las categorías.',
                0,
                $error
            );
        }

        return array_map(
            fn(array $registro): Categoria => new Categoria((string) $registro['nombre']),
            $registros
        );
    }

    public function existe(string $nombre): bool
    {
        try {
            $sentencia = $this->conexion->prepare(
                'SELECT id FROM categorias WHERE nombre = :nombre'
            );
            $sentencia->execute(['nombre' => $nombre]);
            return $sentencia->fetch() !== false;
        } catch (PDOException $error) {
            error_log('CategoriaDAO: ' . $error->getMessage());
            throw new AccesoDatosException(
                'No se pudo consultar la categoría.',
                0,
                $error
            );
        }
    }
}
