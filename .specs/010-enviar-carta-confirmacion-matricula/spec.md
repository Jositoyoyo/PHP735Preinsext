# Especificación: envío de carta de confirmación de matrícula

**Estado:** En implementación

## Objetivo

Permitir al personal de Backoffice enviar al alumno su carta de confirmación de
matrícula por correo electrónico con la carta PDF adjunta.

## Requisitos funcionales

- El envío usa el email registrado en la solicitud y no permite modificarlo.
- Solo se envía una carta que pueda generarse conforme a las reglas vigentes de
  elegibilidad, curso y recibo pagado.
- Antes de enviar, el sistema genera y almacena una copia privada del PDF.
- Cada envío explícito conserva una copia distinta de la carta, incluso si el
  transporte de correo falla.
- El asunto y cuerpo del correo se muestran en español o inglés según el idioma
  de la solicitud; la nota opcional se incluye de forma segura.
- La pantalla informa del éxito o error y vuelve al listado de recibos.

## Escenarios de aceptación

1. Dada una solicitud elegible con email válido, al enviar el formulario se
   guarda una carta PDF y el alumno recibe el correo con el adjunto.
2. Dada una solicitud sin email válido, al enviar no se genera ni almacena el
   PDF y se informa del error.
3. Si falla el almacenamiento, no se intenta enviar el correo.
4. Si falla el correo tras almacenar el PDF, se informa del fallo y el archivo
   permanece disponible en el almacenamiento privado.
5. Un reenvío crea una nueva copia del PDF.

## Fuera de alcance

- Historial de envíos en Oracle.
- Deduplicación de envíos explícitos.
- Edición del destinatario desde Backoffice.
