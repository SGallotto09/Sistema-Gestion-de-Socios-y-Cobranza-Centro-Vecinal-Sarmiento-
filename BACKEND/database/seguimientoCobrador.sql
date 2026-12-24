CREATE TABLE IF NOT EXISTS seguimiento_cobrador (
    id_cobrador INT NOT NULL PRIMARY KEY,
    latitud DECIMAL(10, 7) NULL,
    longitud DECIMAL(10, 7) NULL,
    precision_metros DECIMAL(8, 2) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 0,
    actualizado_en DATETIME NULL
);

CREATE TABLE IF NOT EXISTS seguimiento_cobrador_punto (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_cobrador INT NOT NULL,
    latitud DECIMAL(10, 7) NOT NULL,
    longitud DECIMAL(10, 7) NOT NULL,
    precision_metros DECIMAL(8, 2) NULL,
    creado_en DATETIME NOT NULL,
    INDEX idx_seguimiento_cobrador_punto (id_cobrador, id)
);
