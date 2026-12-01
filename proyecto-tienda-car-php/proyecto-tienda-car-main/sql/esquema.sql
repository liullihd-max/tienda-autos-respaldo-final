SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS detalles_pedido;
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS autos;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS clientes;
DROP TABLE IF EXISTS usuarios;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE categorias (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(60) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categorias_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE autos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(120) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    categoria_id INT UNSIGNED NOT NULL,
    imagen VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_autos_categoria
        FOREIGN KEY (categoria_id) REFERENCES categorias(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE clientes (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(120) NOT NULL,
    contrasena_hash VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_clientes_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE usuarios (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(120) NOT NULL,
    contrasena_hash VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE pedidos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    cliente_id INT UNSIGNED NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('pendiente', 'pagado', 'enviado', 'cancelado') NOT NULL DEFAULT 'pendiente',
    PRIMARY KEY (id),
    CONSTRAINT fk_pedidos_cliente
        FOREIGN KEY (cliente_id) REFERENCES clientes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE detalles_pedido (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    pedido_id INT UNSIGNED NOT NULL,
    auto_id INT UNSIGNED NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_detalles_pedido_pedido
        FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    CONSTRAINT fk_detalles_pedido_auto
        FOREIGN KEY (auto_id) REFERENCES autos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO categorias (id, nombre) VALUES
    (1, 'Sedán'),
    (2, 'SUV'),
    (3, 'Deportivo');

INSERT INTO autos
    (id, nombre, descripcion, precio, stock, categoria_id, imagen)
VALUES
    (1, 'Chevy Pop 2010', 'Vehículo en excelente estado. Motor modificado, sistema de sonido potente y aire acondicionado muy frío.', 50000.00, 1, 1, 'assets/img/sin-foto.svg'),
    (2, 'Nissan Altima 2011', 'Seminuevo, lo usó una maestra. Aire acondicionado muy frío.', 60000.00, 1, 1, 'assets/img/sin-foto.svg'),
    (3, 'Chrysler Spirit 1998', 'Único dueño, aire acondicionado muy frío.', 80000.00, 0, 1, 'assets/img/sin-foto.svg'),
    (4, 'Ford Escape 2015', 'Camioneta familiar en excelente estado, papeles en regla y transmisión automática.', 185000.00, 3, 2, 'assets/img/sin-foto.svg'),
    (5, 'Honda Civic 2013', 'Estilo deportivo, rines de aluminio, quemacocos y excelente rendimiento de combustible.', 145000.00, 2, 3, 'assets/img/sin-foto.svg'),
    (6, 'Volkswagen Jetta 2012', 'Interiores en piel, factura original, todo pagado y servicios al corriente.', 115000.00, 4, 1, 'assets/img/sin-foto.svg');
