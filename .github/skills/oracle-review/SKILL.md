---
name: oracle-review
description: Revisa SQL Oracle 19c y repositorios OCI de Preinsext en seguridad, corrección, rendimiento, transacciones y mantenibilidad.
---

# Revisión Oracle

Comprueba:

- parámetros enlazados y ausencia de concatenación insegura;
- semántica de `NULL`, fechas, codificación y tipos;
- joins, cardinalidad, filtros, ordenación y paginación;
- funciones sobre columnas indexadas;
- límites transaccionales, commit y rollback;
- manejo y registro de errores sin exponer datos sensibles;
- compatibilidad del script y estrategia de reversión.

La revisión no autoriza ejecutar DDL, DML ni despliegues.
