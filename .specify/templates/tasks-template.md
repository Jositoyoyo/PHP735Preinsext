---
description: "Plantilla de tareas trazables para una feature"
---

# Tareas: [NOMBRE DE LA FEATURE]

**Entrada**: `spec.md` y `plan.md` de `specs/[NNN-nombre]/`

## Formato obligatorio

```text
- [ ] TNNN [P?] [HUN?] Acción concreta en ruta/exacta
```

- `[P]` indica que la tarea puede ejecutarse en paralelo sin conflicto.
- `[HUN]` vincula la tarea a una historia de usuario.
- Cada tarea debe citar todos los archivos que puede modificar.
- Una tarea se marca `[X]` únicamente después de su validación.

## Fase 1: Preparación

- [ ] T001 Confirmar alcance, contratos y archivos afectados según `spec.md`
- [ ] T002 Registrar el análisis del sistema actual y decisiones en `plan.md`

## Fase 2: Pruebas de caracterización

- [ ] T003 [P] [HU1] Añadir o ajustar la prueba que captura el comportamiento actual en [ruta]
- [ ] T004 [HU1] Ejecutar la prueba focalizada y registrar el resultado inicial

## Fase 3: Implementación de HU1

- [ ] T005 [HU1] Implementar [cambio concreto] en [ruta]
- [ ] T006 [HU1] Validar errores, seguridad y compatibilidad del contrato en [ruta]

## Fase 4: Persistencia o presentación

- [ ] T007 [P] [HU1] Aplicar el cambio Oracle/Twig/JavaScript aprobado en [ruta], si corresponde
- [ ] T008 [HU1] Verificar integración y rollback, si corresponde

## Fase 5: Calidad y cierre

- [ ] T009 Ejecutar `composer lint:php` y registrar el resultado
- [ ] T010 Ejecutar `composer test:unit` y, solo si cambia JavaScript, el test Jest focalizado aplicable
- [ ] T011 Realizar la validación funcional descrita en `plan.md`
- [ ] T012 Registrar la evidencia de validación y revisar que no quedan tareas pendientes

No generar puertas PHPStan, PHPCS, suites PHPUnit completas, integración,
funcionales, `composer check` o `quality:check` salvo requisito explícito de la
spec. `quality:check` se reserva para promoción/producción.

## Dependencias

- La preparación precede a las pruebas y a la implementación.
- Las pruebas de regresión deben fallar por la causa esperada antes del arreglo,
  cuando sea técnicamente viable.
- Las tareas `[P]` solo pueden ejecutarse en paralelo si no escriben los mismos
  archivos ni dependen del mismo estado externo.

## Evidencia de validación

| Fecha | Tarea | Comando o comprobación | Resultado |
|---|---|---|---|
| [FECHA] | [TNNN] | [comando] | [resultado verificable] |
