<div align="center">

# Botica «San Rafael»
### Sistema de Apoyo a la Decisión (DSS) bajo el Patrón Saldo–Umbral–Alerta (SUA)

**Control de inventario por lotes, prevención de vencimientos y rechazo transaccional en Laravel + MySQL + Docker**

![PHP](https://img.shields.io/badge/PHP-8.2-black?style=flat-square)
![Laravel](https://img.shields.io/badge/Laravel-MVC-black?style=flat-square)
![MySQL](https://img.shields.io/badge/MySQL-8.0-black?style=flat-square)
![Docker](https://img.shields.io/badge/Docker-Compose-black?style=flat-square)
![Estado](https://img.shields.io/badge/Sprint%202-Avance%202%20%28H5--H8%29-black?style=flat-square)

</div>

---

## Resumen Ejecutivo

**Botica «San Rafael»** resuelve un problema clásico de farmacias y boticas: perder trazabilidad de lotes, dispensar productos vencidos o depender de saldos mutables que se desincronizan. El sistema aplica el patrón **Saldo–Umbral–Alerta (SUA)** con saldo derivado, validación transaccional y una fecha de corte determinística (`2026-12-10`) para que cada prueba y demostración sea reproducible.

---

## Arquitectura del Sistema

```text
Navegador (http://localhost:8080)
        │
        ▼
┌───────────────────────────────────────────┐
│  botica_web (PHP 8.2 / Apache / Laravel)  │
│  Rutas · BoticaController · Vista Blade   │
└─────────────────────┬─────────────────────┘
                      │ Transacciones ACID + lockForUpdate()
                      ▼
┌───────────────────────────────────────────┐
│  botica_mysql (MySQL 8.0 :3306)           │
│  medicamentos · lotes · dispensaciones    │
│  configuracion_dss · vista v_saldo_lotes  │
└───────────────────────────────────────────┘
  Apoyo: botica_phpmyadmin (:8081) · botica_composer (CLI)