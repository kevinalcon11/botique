-- =============================================================================
-- Botica «San Rafael» (P-01) — 01_schema.sql
-- Esquema relacional para el patrón Saldo-Umbral-Alerta (SUA)
-- =============================================================================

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
    descripcion VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1. Maestro: medicamentos (H1, H5, RN-03, RN-05)
CREATE TABLE medicamentos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL UNIQUE,
    dias_aviso INT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_med_dias_aviso CHECK (dias_aviso IS NULL OR dias_aviso > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Evento que suma: lotes (H2, RN-01, RN-03) — SIN columna saldo
CREATE TABLE lotes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    medicamento_id BIGINT UNSIGNED NOT NULL,
    codigo_lote VARCHAR(50) NOT NULL,
    cantidad_inicial INT NOT NULL,
    fecha_vencimiento DATE NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_lote_medicamento FOREIGN KEY (medicamento_id) REFERENCES medicamentos(id),
    CONSTRAINT uq_lote_codigo UNIQUE (medicamento_id, codigo_lote),
    CONSTRAINT chk_lote_cantidad CHECK (cantidad_inicial > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Evento que resta: dispensaciones (H3, RN-01, RN-02, RN-03)
CREATE TABLE dispensaciones (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lote_id BIGINT UNSIGNED NOT NULL,
    cantidad INT NOT NULL,
    fecha_dispensacion DATE NOT NULL,
    observacion VARCHAR(255) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_disp_lote FOREIGN KEY (lote_id) REFERENCES lotes(id),
    CONSTRAINT chk_disp_cantidad CHECK (cantidad > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
