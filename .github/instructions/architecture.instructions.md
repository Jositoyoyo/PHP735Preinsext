---
applyTo: "src/**/*.php"
---

# Arquitectura de Preinsext

Respeta la estructura existente por aplicación y capa:

```text
src/
├── preinsext/
├── backoffice/
├── console/
└── tests/
```

Dentro de cada aplicación:

- `Domain`: entidades, reglas e interfaces de dominio.
- `Application`: casos de uso, servicios y abstracciones.
- `Infrastructure`: Oracle, seguridad, sistema de archivos e integraciones.
- `Presentation`: controladores, formularios, rutas, sesión, Twig y consola.

Reglas:

1. Los controladores traducen entrada y salida y delegan en casos de uso.
2. La lógica de negocio no depende de Symfony, Twig ni OCI.
3. Application depende de abstracciones, no de implementaciones Oracle.
4. Infrastructure implementa las abstracciones definidas hacia el interior.
5. No crees una abstracción si solo oculta una llamada sin aportar un límite.
6. Antes de mover clases, comprueba namespaces, configuración DI y consumidores.
7. Toda excepción de arquitectura debe justificarse en `plan.md`.
