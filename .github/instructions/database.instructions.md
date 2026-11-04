---
applyTo: "src/**/*Repository*.php,database/**/*.sql"
---

# Oracle 19c y persistencia

- Mantén SQL y OCI dentro de Infrastructure y repositorios.
- Usa parámetros enlazados para cualquier valor externo.
- Revisa cardinalidad, joins, subconsultas, ordenación y paginación.
- Evita funciones sobre columnas indexadas si impiden usar el índice.
- Distingue de forma explícita `NULL`, cadena vacía y valores por defecto.
- Conserva transacciones y rollback en operaciones compuestas.
- No ejecutes DDL o DML destructivo sin autorización humana.
- Versiona scripts en `database/Migrations/<fecha>/<feature>/`.
- Documenta en `plan.md` despliegue, compatibilidad y rollback.
- Para paquetes PL/SQL, mantén separados declaración y cuerpo cuando esa sea la
  convención del módulo.
