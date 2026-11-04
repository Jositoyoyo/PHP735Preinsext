# Flujo de trabajo Spec-Driven Development (SDD)

## Objetivo

El desarrollo del proyecto sigue la metodología **Spec-Driven Development (SDD)**, donde la especificación funcional constituye la fuente de verdad del desarrollo.

A diferencia del desarrollo tradicional, donde primero se implementa el código y posteriormente se documenta, en SDD el proceso es el siguiente:

> Idea → promt iterativo → Especificación → Plan → Tareas → Implementación

Esto permite construir funcionalidades de forma incremental, trazable y con un alcance perfectamente definido antes de escribir una sola línea de código.

---

# Flujo completo

```text
                  Creacion del promt iterativo
                              │
                              ▼
                   Especificación aprobada
                              │
                              ▼
                    speckit.specify.prompt
                              │
                              ▼
                  .specs/001-mi-feature/
                      ├── spec.md
                      └── checklists/
                              │
             (opcional) aclaración de dudas
                              ▼
                     speckit.clarify.prompt
                              │
                              ▼
                   Actualización de spec.md
                              │
                              ▼
                     speckit.plan.prompt
                              │
                              ▼
                 Generación del plan técnico
                              │
                              ▼
                     speckit.tasks.prompt
                              │
                              ▼
              Lista completa de tareas ejecutables
                              │
                    (opcional)
                              ▼
                    speckit.analyze.prompt
                              │
                              ▼
        Revisión de consistencia y trazabilidad
                              │
                              ▼
                  speckit.implement.prompt
                              │
                              ▼
                    Implementación del código
```

---

# Paso 1. Especificación

## Objetivo

El primer paso consiste en describir **qué se quiere construir**, sin decidir todavía cómo se implementará.

La especificación define:

- problema a resolver
- objetivo funcional
- actores
- requisitos funcionales
- reglas de negocio
- criterios de aceptación
- casos límite
- restricciones
- preguntas abiertas

El resultado es la creación de la carpeta de la iniciativa:

```text
.specs/
└── 001-mi-feature/
    ├── spec.md
    ├── plan.md
    ├── tasks.md
    └── checklists/
```

Durante este paso únicamente se trabaja sobre **spec.md**.

El agente utilizado es:

```text
speckit.specify.prompt
```

---

# Paso 2. Clarificación (opcional)

En ocasiones la especificación contiene información incompleta o ambigua.

Antes de planificar puede ejecutarse:

```text
speckit.clarify.prompt
```

Su finalidad es:

- resolver dudas
- eliminar ambigüedades
- completar requisitos
- mejorar escenarios
- actualizar la especificación

Este paso modifica únicamente:

```text
spec.md
```

No genera código.

---

# Paso 3. Plan técnico

Una vez aprobada la especificación se define **cómo se implementará**.

El agente utilizado es:

```text
speckit.plan.prompt
```

Se genera el documento:

```text
plan.md
```

El plan técnico incluye, entre otros:

- arquitectura
- decisiones técnicas
- estructura del proyecto
- dependencias
- riesgos
- contratos
- modelo de datos
- investigaciones (research.md)
- quickstart
- documentación auxiliar

En este paso todavía no se implementa ninguna funcionalidad.

---

# Paso 4. Lista de tareas

Con la especificación y el plan terminados se generan las tareas ejecutables.

Agente:

```text
speckit.tasks.prompt
```

Se actualiza:

```text
tasks.md
```

Cada tarea debe ser:

- pequeña
- independiente
- verificable
- ejecutable por Codex

Ejemplo:

```text
T001 Crear entidad Curso
T002 Crear repositorio Oracle
T003 Crear caso de uso CreateCurso
T004 Crear controlador
T005 Crear pruebas PHPUnit
```

Esta lista constituye el plan de implementación.

---

# Paso 5. Análisis (opcional)

Antes de comenzar a programar puede ejecutarse una revisión automática.

Agente:

```text
speckit.analyze.prompt
```

Su objetivo es detectar:

- inconsistencias
- dependencias rotas
- requisitos sin implementar
- tareas faltantes
- conflictos entre spec, plan y tasks

El análisis genera un informe con:

- gravedad
- categoría
- descripción
- recomendación

Este paso ayuda a reducir errores antes de comenzar la implementación.

---

# Paso 6. Implementación

Cuando toda la documentación está alineada comienza la implementación.

Agente:

```text
speckit.implement.prompt
```

Durante esta fase Codex implementa las tareas definidas en:

```text
tasks.md
```

Cada tarea completada debe respetar:

- spec.md
- plan.md
- constitution.md

La implementación debe mantener la trazabilidad entre:

```text
Requisito
    ↓
Historia
    ↓
Tarea
    ↓
Código
    ↓
Prueba
```

---

# Artefactos generados

Durante el proceso pueden aparecer los siguientes documentos:

```text
.specs/
└── 001-feature/
    ├── spec.md
    ├── plan.md
    ├── tasks.md
    ├── research.md
    ├── data-model.md
    ├── quickstart.md
    ├── contracts/
    └── checklists/
```

No todos son obligatorios.

Los imprescindibles son:

- spec.md
- plan.md
- tasks.md

---

# Flujo resumido

```text
Idea
 │
 ▼
Especificación
(spec.md)
 │
 ▼
Clarificación (opcional)
 │
 ▼
Plan técnico
(plan.md)
 │
 ▼
Lista de tareas
(tasks.md)
 │
 ▼
Análisis (opcional)
 │
 ▼
Implementación
 │
 ▼
Código + Tests
```

---

# Beneficios

Seguir este flujo proporciona numerosas ventajas:

- El alcance queda definido antes de programar.
- Se reducen los cambios durante el desarrollo.
- Existe trazabilidad entre requisitos y código.
- Las tareas son pequeñas y fáciles de revisar.
- Codex puede implementar funcionalidades de forma incremental.
- Se mejora la calidad de las revisiones de código.
- La documentación permanece sincronizada con la implementación.
- Se favorece un desarrollo colaborativo y mantenible.

---

# Principios fundamentales

El proceso SDD se basa en cinco principios:

1. **La especificación es la fuente de verdad.**
2. **No se implementa sin un plan aprobado.**
3. **Toda implementación debe corresponder a una tarea.**
4. **Cada tarea debe poder validarse mediante pruebas.**
5. **El código debe mantener la trazabilidad con la especificación.**
