<div align="center">

# Botica «San Rafael»
### Sistema de Apoyo a la Decisión (DSS) bajo el Patrón Saldo–Umbral–Alerta (SUA)

**Control de inventario por lotes, prevención de vencimientos, trazabilidad transaccional y priorización por brecha en Laravel + MySQL + Docker**

![PHP](https://img.shields.io/badge/PHP-8.2-black?style=flat-square)
![Laravel](https://img.shields.io/badge/Laravel-MVC-black?style=flat-square)
![MySQL](https://img.shields.io/badge/MySQL-8.0-black?style=flat-square)
![Docker](https://img.shields.io/badge/Docker-Compose-black?style=flat-square)
![Patron](https://img.shields.io/badge/Patron-SUA-black?style=flat-square)
![Estado](https://img.shields.io/badge/Sprint%202-Avance%202%20%28H5--H8%29-black?style=flat-square)

<br>

**[Repositorio GitHub](https://github.com/kevinalcon11/botique.git)** · **[Tablero Trello](https://trello.com/invite/b/6b208bb8955b9af3840e0e5c/ATTI299b1a638afaf4eefaee4abca413cbca919C583C/botique)** · **[Video de Defensa](https://youtu.be/Kdk9DHiHit0)**

</div>

---

## Tabla de Contenidos

1. [Problema, Contexto y Pregunta Base](#problema-contexto-y-pregunta-base)
2. [Enlaces Oficiales del Proyecto](#enlaces-oficiales-del-proyecto)
3. [Fundamento del Patrón Saldo–Umbral–Alerta (SUA)](#fundamento-del-patrón-saldo-umbral-alerta-sua)
4. [Reglas de Negocio Obligatorias y Reproducibilidad](#reglas-de-negocio-obligatorias-y-reproducibilidad)
5. [Arquitectura del Sistema y Estructura del Repositorio](#arquitectura-del-sistema-y-estructura-del-repositorio)
6. [Modelo de Datos y Vista Derivada](#modelo-de-datos-y-vista-derivada)
7. [Alcance Funcional (H1–H8) y Criterios de Validación](#alcance-funcional-h1h8-y-criterios-de-validación)
8. [Dataset Dorado y Verificación Manual](#dataset-dorado-y-verificación-manual)
9. [Instalación, Ejecución y Pruebas con Docker](#instalación-ejecución-y-pruebas-con-docker)
10. [Scrum Personal y Gobernanza](#scrum-personal-y-gobernanza)
11. [Limitaciones, Próximos Pasos y Uso de IA](#limitaciones-próximos-pasos-y-uso-de-ia)

---

## Problema, Contexto y Pregunta Base

En la operación diaria de **Botica «San Rafael»**, los errores de inventario no suelen originarse por falta de formularios CRUD, sino por **estados mutables desincronizados**, falta de control sobre fechas de vencimiento y ausencia de criterios objetivos para decidir qué reponer primero.

* **Pregunta base de decisión:** ¿Qué medicamentos o lotes requieren reposición inmediata por encontrarse por debajo de su umbral configurado, cuál es la magnitud exacta de su brecha y cuál es el impacto agregado (cantidad en alerta y brecha total) bajo una fecha de corte fija?
* **Enfoque adoptado:** Corte vertical completo (**base de datos → lógica transaccional → controlador/rutas → vista Blade**) sobre Laravel + MySQL + Docker, evitando saldos editables manualmente y garantizando rechazo limpio ante operaciones inválidas.

---

## Enlaces Oficiales del Proyecto

| Recurso | URL | Propósito de evaluación |
| :--- | :--- | :--- |
| **Repositorio GitHub** | https://github.com/kevinalcon11/botique.git | Código fuente, scripts SQL, configuración Docker, `.gitignore` y documentación |
| **Tablero Trello** | https://trello.com/invite/b/6b208bb8955b9af3840e0e5c/ATTI299b1a638afaf4eefaee4abca413cbca919C583C/botique | Seguimiento de Sprint 1 (H1–H4) y Sprint 2 (H5–H8), listas y flujo de trabajo |
| **Video de Defensa** | https://youtu.be/Kdk9DHiHit0 | Sustentación individual (6–8 min), demo en vivo, cálculo manual y Scrum personal |

---

## Fundamento del Patrón Saldo–Umbral–Alerta (SUA)

El proyecto transfiere el patrón **SUA** al dominio farmacéutico mediante sus ocho componentes estructurales:

| # | Elemento SUA | Aplicación en Botica «San Rafael» |
| :---: | :--- | :--- |
| **1** | **Maestro** | Catálogo de `medicamentos` con restricción de unicidad de nombre. |
| **2** | **Evento** | Movimientos de `lotes` (ingresos que suman) y `dispensaciones` (salidas que restan). |
| **3** | **Saldo derivado** | Calculado en tiempo de consulta desde eventos en `v_saldo_lotes`; nunca almacenado como columna editable. |
| **4** | **Regla de rechazo** | Bloqueo con *rollback* ante lotes vencidos, stock insuficiente o cantidades inválidas. |
| **5** | **Umbral configurable** | Parámetro por registro en `configuracion_dss` (permite `NULL` para registros sin umbral). |
| **6** | **Alerta estricta** | Disparo únicamente cuando se cruza el umbral; la igualdad exacta **no** genera alerta. |
| **7** | **Brecha** | Magnitud del desvío entre el saldo vigente y el umbral configurado. |
| **8** | **Panel + resumen** | Listado ordenado por brecha descendente acompañado de KPI (cantidad en alerta + brecha total). |

---

## Reglas de Negocio Obligatorias y Reproducibilidad

* **RN-01 — Saldo derivado:** el saldo nunca se guarda ni se sobrescribe manualmente; proviene de la agregación de eventos.
* **RN-02 — Rechazo transaccional:** dispensaciones sobre lotes vencidos o sin saldo suficiente se rechazan con mensaje claro, sin mutar el estado ni registrar la salida.
* **RN-03 — Cantidad válida:** se exigen cantidades estrictamente mayores a cero y fechas coherentes.
* **RN-04 — Alerta estricta:** la igualdad contra el umbral no activa alerta; solo el cruce efectivo en el sentido configurado.
* **RN-05 — Sin umbral, sin alerta:** un registro con umbral `NULL` permanece fuera de alerta hasta que se configure un valor.
* **Reproducibilidad temporal:** se fija `fecha_corte = '2026-12-10'` en los scripts/consultas de referencia en lugar de depender de relojes dinámicos, asegurando que las pruebas, el informe y el video arrojen los mismos resultados.

---

## Arquitectura del Sistema y Estructura del Repositorio

```text
Navegador (http://localhost:8080)
        │
        ▼
┌────────────────────────────────────────────────────┐
│  botica_web (PHP 8.2 · Apache · Laravel MVC)       │
│  Rutas · BoticaController · Vistas Blade · Tests   │
└─────────────────────────┬──────────────────────────┘
                          │ Transacciones ACID + lockForUpdate()
                          ▼
┌────────────────────────────────────────────────────┐
│  botica_mysql (MySQL 8.0 · :3306)                  │
│  medicamentos · lotes · dispensaciones           │
│  configuracion_dss · vista v_saldo_lotes           │
└────────────────────────────────────────────────────┘
  Servicios auxiliares: botica_phpmyadmin (:8081) · botica_composer (CLI)