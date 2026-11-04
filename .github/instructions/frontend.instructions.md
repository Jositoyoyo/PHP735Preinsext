---
applyTo: "src/**/Presentation/Views/**/*.twig,src/**/Presentation/**/*.php,public/**/*.js,public/**/*.css"
---

# Presentación Twig y JavaScript

- Mantén la lógica de negocio fuera de Twig y JavaScript de presentación.
- Escapa la salida y evita `|raw` salvo contenido seguro y justificado.
- Centraliza textos visibles en los catálogos de traducción existentes.
- Conserva simetría de claves entre idiomas.
- Mantén formularios, CSRF, autorización y validación del lado servidor.
- No cambies selectores públicos ni contratos JavaScript sin revisar sus tests.
- Reutiliza componentes y estilos existentes antes de crear variantes.
- Añade o actualiza pruebas JavaScript en `public/**/tests` cuando aplique.
