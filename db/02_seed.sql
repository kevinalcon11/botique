-- =============================================================================
-- Botica «San Rafael» (P-01) — 02_seed.sql
-- Dataset dorado oficial alineado con la ficha P-01 y el Diagrama de Objetos
-- fecha_corte = '2026-12-10' (sin CURRENT_DATE)
--
-- Verificación manual:
--   LOTE-A (Paracetamol 500mg, aviso 30, 100 - 25 = 75, vence 2026-12-22):
--       dias_restantes = 12 < 30  -> EN_ALERTA, en_alerta = 1, brecha = 18
--   LOTE-B (Paracetamol 500mg, aviso 30, 200 - 10 = 190, vence 2027-01-09):
--       dias_restantes = 30 == 30 -> VIGENTE (igualdad NO alerta, RN-04), brecha = 0
--   LOTE-C (Ibuprofeno 400mg, aviso NULL, 150 - 0 = 150, vence 2027-01-24):
--       dias_restantes = 45, NULL -> SIN_UMBRAL (RN-05), brecha = 0
--   LOTE-D (Omeprazol 20mg, aviso 15, 50 - 0 = 50, vence 2026-12-05):
--       dias_restantes = -5 <= 0  -> VENCIDO (caso de rechazo RN-02), brecha = 0
--
-- Resumen esperado: 1 lote en alerta · brecha total = 18
-- =============================================================================

USE botica_san_rafael;

INSERT INTO configuracion_dss (clave, valor_fecha, descripcion)
VALUES ('fecha_corte', '2026-12-10', 'Fecha fija para reproducibilidad temporal del DSS')
ON DUPLICATE KEY UPDATE
    valor_fecha = VALUES(valor_fecha),
    descripcion = VALUES(descripcion);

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
