---
name: phpunit-tests
description: Diseña y ejecuta pruebas PHPUnit 8 compatibles con PHP 7.3/7.4 para casos de uso, servicios, repositorios y regresiones de Preinsext.
---

# Pruebas PHPUnit

1. Localiza primero pruebas vecinas bajo `src/tests`.
2. Reutiliza su convención de namespace, dobles y fixtures.
3. Prueba comportamiento observable, no detalles internos.
4. Para bugs, reproduce el fallo antes de aplicar el arreglo.
5. No accedas a Oracle real en una prueba unitaria.
6. Usa integración solo cuando `plan.md` la justifique y el entorno esté aislado.
7. Ejecuta primero el archivo o suite focalizada y después la suite aplicable.

Comandos disponibles:

```bash
composer test:unit
composer test:integration
composer test:functional
composer test
```
