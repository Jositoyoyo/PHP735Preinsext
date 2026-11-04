---
name: symfony-legacy-review
description: Revisa cambios PHP/Symfony 5.4 de Preinsext para mantener compatibilidad, separación de capas, seguridad y cambios incrementales.
---

# Revisión Symfony legacy

1. Traza ruta, controlador, formulario, caso de uso y repositorio afectados.
2. Detecta lógica de negocio en Presentation o persistencia.
3. Verifica validación, autorización, CSRF, sesión y manejo de errores.
4. Confirma compatibilidad con PHP 7.3/7.4 y Symfony 5.4.
5. Señala cambios de contrato y consumidores.
6. Exige pruebas proporcionales al riesgo.
7. Propón el cambio mínimo que satisfaga la spec.
