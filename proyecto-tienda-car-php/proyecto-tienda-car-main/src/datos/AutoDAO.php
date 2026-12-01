<?php
declare(strict_types=1);

require_once __DIR__ . '/../modelos/Auto.php';
require_once __DIR__ . '/../modelos/Categoria.php';
require_once __DIR__ . '/AccesoDatosException.php';

// Único lugar que sabe cómo se leen los autos de la base de datos.
class AutoDAO
{
    private const CONSULTA_BASE = 'SELECT a.id, a.nombre,
                                          c.nombre AS categoria,
                                          a.precio, a.descripcion, a.stock, a.imagen
                                   FROM autos a
                                   INNER JOIN categorias c ON c.id = a.categoria_id';

    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    /** @return Auto[] */
    public function obtenerTodos(): array
    {
        $registros = $this->leerRegistros(self::CONSULTA_BASE . ' ORDER BY a.id');
        return $this->convertirAAutos($registros);
    }

    public function buscarPorId(int $id): Auto
    {
        $registros = $this->leerRegistros(
            self::CONSULTA_BASE . ' WHERE a.id = :id',
            ['id' => $id]
        );

        if ($registros === []) {
            throw new OutOfBoundsException("No existe un auto con id $id.");
        }

        return Auto::desdeArreglo($registros[0]);
    }

    /** @return Auto[] */
    public function buscarPorNombre(string $texto): array
    {
        $registros = $this->leerRegistros(
            self::CONSULTA_BASE . ' WHERE a.nombre LIKE :texto ORDER BY a.id',
            ['texto' => '%' . $texto . '%']
        );

        return $this->convertirAAutos($registros);
    }

    /** @return Auto[] */
    public function buscarPorCategoria(string $nombre): array
    {
        $registros = $this->leerRegistros(
            self::CONSULTA_BASE . ' WHERE c.nombre = :categoria ORDER BY a.id',
            ['categoria' => $nombre]
        );

        return $this->convertirAAutos($registros);
    }

    private function leerRegistros(string $consulta, array $parametros = []): array
    {
        try {
            $sentencia = $this->conexion->prepare($consulta);
            $sentencia->execute($parametros);
            return $sentencia->fetchAll();
        } catch (PDOException $error) {
            error_log('AutoDAO: ' . $error->getMessage());
            throw new AccesoDatosException(
                'No se pudo consultar el catálogo.',
                0,
                $error
            );
        }
    }

    /** @return Auto[] */
    private function convertirAAutos(array $registros): array
    {
        return array_map(
            fn(array $registro): Auto => Auto::desdeArreglo($registro),
            $registros
        );
    }
}
