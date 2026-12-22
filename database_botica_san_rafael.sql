CREATE DATABASE IF NOT EXISTS botica_san_rafael
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE botica_san_rafael;

DROP VIEW IF EXISTS v_saldo_lotes;
DROP TABLE IF EXISTS dispensaciones;
DROP TABLE IF EXISTS lotes;
DROP TABLE IF EXISTS medicamentos;
DROP TABLE IF EXISTS configuracion_dss;

-- 0. Parámetro de reproducibilidad temporal (sin CURRENT_DATE)
CREATE TABLE configuracion_dss (
    clave VARCHAR(50) PRIMARY KEY,
    valor_fecha DATE NOT NULL,
    descripcion VARCHAR(255)
);

INSERT INTO configuracion_dss (clave, valor_fecha, descripcion)
VALUES ('fecha_corte', '2026-12-10', 'Fecha fija para reproducibilidad temporal del DSS');

-- 1. Maestro: medicamentos (H1, RN-03, RN-05)
CREATE TABLE medicamentos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL UNIQUE,
    dias_aviso INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_med_dias_aviso CHECK (dias_aviso IS NULL OR dias_aviso > 0)
);

-- 2. Evento que suma: lotes (H2, RN-01, RN-03) — SIN columna saldo
CREATE TABLE lotes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    medicamento_id BIGINT UNSIGNED NOT NULL,
    codigo_lote VARCHAR(50) NOT NULL,
    cantidad_inicial INT NOT NULL,
    fecha_vencimiento DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_lote_medicamento FOREIGN KEY (medicamento_id) REFERENCES medicamentos(id),
    CONSTRAINT uq_lote_codigo UNIQUE (medicamento_id, codigo_lote),
    CONSTRAINT chk_lote_cantidad CHECK (cantidad_inicial > 0)
);

-- 3. Evento que resta: dispensaciones (H3, RN-01, RN-03)
CREATE TABLE dispensaciones (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lote_id BIGINT UNSIGNED NOT NULL,
    cantidad INT NOT NULL,
    fecha_dispensacion DATE NOT NULL,
    observacion VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_disp_lote FOREIGN KEY (lote_id) REFERENCES lotes(id),
    CONSTRAINT chk_disp_cantidad CHECK (cantidad > 0)
);

-- 4. Vista SQL: saldo derivado, alerta estricta y brecha (H4, RN-01, RN-04, RN-05)
CREATE VIEW v_saldo_lotes AS
SELECT
    l.id AS lote_id,
    l.codigo_lote,
    m.id AS medicamento_id,
    m.nombre AS medicamento,
    m.dias_aviso,
    l.cantidad_inicial,
    COALESCE(SUM(d.cantidad), 0) AS total_dispensado,
    (l.cantidad_inicial - COALESCE(SUM(d.cantidad), 0)) AS saldo_disponible,
    l.fecha_vencimiento,
    c.valor_fecha AS fecha_corte,
    DATEDIFF(l.fecha_vencimiento, c.valor_fecha) AS dias_restantes,
    CASE
        WHEN (l.cantidad_inicial - COALESCE(SUM(d.cantidad), 0)) <= 0 THEN 'AGOTADO'
        WHEN l.fecha_vencimiento <= c.valor_fecha THEN 'VENCIDO'
        WHEN m.dias_aviso IS NULL THEN 'SIN_UMBRAL'
        WHEN DATEDIFF(l.fecha_vencimiento, c.valor_fecha) < m.dias_aviso THEN 'EN_ALERTA'
        ELSE 'VIGENTE'
    END AS estado,
    CASE
        WHEN (l.cantidad_inicial - COALESCE(SUM(d.cantidad), 0)) > 0
             AND l.fecha_vencimiento > c.valor_fecha
             AND m.dias_aviso IS NOT NULL
             AND DATEDIFF(l.fecha_vencimiento, c.valor_fecha) < m.dias_aviso
        THEN 1
        ELSE 0
    END AS en_alerta,
    CASE
        WHEN (l.cantidad_inicial - COALESCE(SUM(d.cantidad), 0)) > 0
             AND l.fecha_vencimiento > c.valor_fecha
             AND m.dias_aviso IS NOT NULL
             AND DATEDIFF(l.fecha_vencimiento, c.valor_fecha) < m.dias_aviso
        THEN (m.dias_aviso - DATEDIFF(l.fecha_vencimiento, c.valor_fecha))
        ELSE 0
    END AS brecha
FROM lotes l
INNER JOIN medicamentos m ON m.id = l.medicamento_id
CROSS JOIN configuracion_dss c
LEFT JOIN dispensaciones d ON d.lote_id = l.id
WHERE c.clave = 'fecha_corte'
GROUP BY
    l.id, l.codigo_lote, m.id, m.nombre, m.dias_aviso,
    l.cantidad_inicial, l.fecha_vencimiento, c.valor_fecha;

-- Dataset dorado (fecha_corte = '2026-12-10')
INSERT INTO medicamentos (id, nombre, dias_aviso) VALUES
(1, 'Paracetamol 500mg', 30),
(2, 'Ibuprofeno 400mg', NULL),
(3, 'Omeprazol 20mg', 15);

INSERT INTO lotes (id, medicamento_id, codigo_lote, cantidad_inicial, fecha_vencimiento) VALUES
(1, 1, 'LOTE-A', 100, '2026-12-22'),
(2, 1, 'LOTE-B', 200, '2027-01-09'),
(3, 2, 'LOTE-C', 150, '2027-01-24'),
(4, 3, 'LOTE-D', 50,  '2026-12-05');

INSERT INTO dispensaciones (lote_id, cantidad, fecha_dispensacion, observacion) VALUES
(1, 25, '2026-12-08', 'Dispensación mostrador'),
(2, 10, '2026-12-09', 'Dispensación mostrador');