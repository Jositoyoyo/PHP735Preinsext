# Guía de gestión de cambios, versiones y CI/CD

## Objetivo

Este documento describe el proceso que debe seguir cualquier desarrollador para realizar cambios en el proyecto, gestionar versiones y desplegar nuevas versiones de forma segura.

El objetivo es garantizar la trazabilidad de todos los cambios y mantener un flujo de integración y despliegue consistente.

---

# Flujo de trabajo

Todo cambio debe seguir el siguiente ciclo:

```text
Nueva funcionalidad / Mejora / Bug
                │
                ▼
      Rama de trabajo (feature/* o fix/*)
                │
                ▼
        Desarrollo e integración
                │
                ▼
      Validación (tests + quality)
                │
                ▼
 Merge sobre la rama desarrollo
                │
                ▼
 Despliegue en entorno Desarrollo
                │
                ▼
        Validación funcional
                │
                ▼
 Merge sobre master
                │
                ▼
 Despliegue en Producción
```

---

# Gestión de ramas

El repositorio utiliza la siguiente política de ramas.

## master

Representa siempre la versión estable de producción.

Características:

- Solo contiene versiones validadas.
- No se desarrolla directamente sobre ella.
- Cada commit debe ser desplegable.

---

## desarrollo

Es la rama principal de desarrollo.

Todos los cambios deben integrarse primero en esta rama.

Desde ella se realizan:

- pruebas
- validaciones
- despliegues al entorno de desarrollo

---

## Ramas de trabajo

Cada cambio debe realizarse sobre una rama independiente creada desde `desarrollo`.

Ejemplos:

```text
feature/importar-tasas
feature/presupuestos

fix/error-validacion

hotfix/login

refactor/oracle-repository
```

Una vez finalizado el trabajo:

```text
feature/*
        │
        ▼
desarrollo
```

Nunca debe fusionarse directamente sobre `master`.

---

# Política de integración

El flujo recomendado es:

```text
desarrollo
      │
      ├────────────► feature/*
      │                  │
      │                  ▼
      │          Desarrollo
      │                  │
      │                  ▼
      └──────────── Merge
                     desarrollo
```

Cuando una versión esté validada:

```text
desarrollo
      │
      ▼
master
```

---

# Registro obligatorio de cambios

Todo cambio funcional debe documentarse.

Para ello existe el directorio:

```text
.support/changelog/
```

Cada día dispone de un único fichero con formato:

```text
.support/changelog/

2026-07-31.md
2026-08-01.md
2026-08-02.md
...
```

Cada entrada debe indicar:

- Fecha.
- Origen (Spec o Prompt).
- Tipo de cambio.
- Descripción.
- Validaciones realizadas.
- Limitaciones conocidas.

Ejemplo de registro: fileciteturn0file0

Este registro constituye la trazabilidad funcional del proyecto.

---

# Versionado

El proyecto sigue Versionado Semántico (Semantic Versioning).

Formato:

```text
MAJOR.MINOR.PATCH
```

Ejemplos:

```text
1.0.0
1.1.0
1.1.1
2.0.0
```

## MAJOR

Cambios incompatibles.

Ejemplo:

- eliminación de funcionalidades
- cambios de arquitectura
- modificaciones incompatibles de API

---

## MINOR

Nuevas funcionalidades compatibles.

Ejemplo:

- nuevos módulos
- nuevos casos de uso
- nuevas pantallas

---

## PATCH

Correcciones.

Ejemplo:

- bugs
- pequeñas mejoras
- refactorizaciones sin cambios funcionales

---

# Calidad antes de integrar

Antes de fusionar una rama deben ejecutarse las comprobaciones de calidad definidas en Deployer.

Como mínimo:

- Lint PHP.
- PHPUnit.
- Validaciones de calidad configuradas.
- Revisión manual cuando sea necesaria.

No debe integrarse código que no supere estas validaciones.

---

# Despliegue

Los despliegues se realizan exclusivamente mediante **Deployer**.

No deben copiarse archivos manualmente al servidor.

Los entornos disponibles son:

| Rama | Entorno |
|-------|----------|
| desarrollo | Desarrollo |
| master | Producción |

Cada despliegue debe:

1. Ejecutar las comprobaciones de calidad.
2. Crear una copia de seguridad.
3. Publicar la nueva versión.
4. Ejecutar las validaciones posteriores.
5. Permitir rollback en caso de error.

---

# Buenas prácticas

- Un cambio debe resolver un único problema.
- No mezclar refactorizaciones con nuevas funcionalidades.
- Mantener commits pequeños y descriptivos.
- Documentar todos los cambios funcionales.
- Validar antes de integrar.
- Mantener `master` siempre estable.

---

# Resumen

```text
Nueva tarea
      │
      ▼
Crear rama feature/* o fix/*
      │
      ▼
Desarrollar
      │
      ▼
Tests + Quality
      │
      ▼
Actualizar .support/changelog
      │
      ▼
Merge → desarrollo
      │
      ▼
Despliegue Desarrollo
      │
      ▼
Validación funcional
      │
      ▼
Merge → master
      │
      ▼
Despliegue Producción
```
