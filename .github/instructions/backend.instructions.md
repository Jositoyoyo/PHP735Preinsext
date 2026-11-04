---
applyTo: "src/**/*.php"
---

# Backend PHP y Symfony

- Mantén compatibilidad con PHP 7.3/7.4 y Symfony 5.4.
- Usa tipos compatibles con esa versión; no introduzcas atributos, enums,
  propiedades `readonly`, union types ni otras características posteriores.
- Mantén los controladores pequeños y orientados a orquestación.
- Coloca reglas de negocio en casos de uso, servicios de aplicación o dominio.
- Valida entradas en el límite y devuelve errores consistentes.
- Preserva firmas públicas salvo que la spec documente la migración.
- No añadas dependencias globales ocultas ni acceso estático innecesario.
- Añade pruebas PHPUnit en `src/tests` siguiendo la organización existente.

Antes de cerrar una tarea PHP ejecuta, como mínimo, el lint del archivo afectado
y las pruebas unitarias focalizadas disponibles. La puerta ordinaria de cierre
usa `composer lint:php` y `composer test:unit`. No ejecutes PHPStan, PHPCS,
suites completas, integración, funcionales, `composer check` ni
`quality:check` salvo requisito explícito; `quality:check` se reserva para la
promoción a producción.
