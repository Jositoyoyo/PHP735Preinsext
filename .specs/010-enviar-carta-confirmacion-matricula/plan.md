# Plan: envío de carta de confirmación de matrícula

## Enfoque

Crear un caso de uso de envío que reutilice la generación ya existente, valide
el destinatario, guarde el documento en almacenamiento privado y delegue el
correo con adjunto en un adaptador Symfony.

## Diseño

- Definir puertos para almacenamiento, renderizado de email y envío de carta.
- Guardar cada PDF con escritura atómica bajo el directorio configurado de la
  solicitud y un nombre único.
- Exponer un POST protegido por CSRF, conservando la descarga GET actual.
- Localizar el correo mediante Twig y las traducciones existentes.

## Compatibilidad y riesgos

- No se modifica Oracle ni el contrato de descarga de carta existente.
- Los archivos se conservan también cuando falle el transporte; no existe una
  limpieza automática en esta entrega.
