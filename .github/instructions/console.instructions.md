---
applyTo: "app/console/**"
---

# Console PHP y Symfony

- Mantén compatibilidad con PHP 7.3/7.4 y Symfony Console 5.4.
- Organiza los comandos bajo `Console\Common`, `Console\Preinsext` o
  `Console\Backoffice`, según el contexto al que pertenezcan.
- Usa `BaseCommand` cuando el comando necesite traducciones o renderizado Twig;
  extiende `Command` directamente cuando no requiera esos servicios.
- Define un nombre estable mediante `$defaultName`, con el prefijo del contexto,
  y configura descripciones, argumentos y opciones en `configure()`.
- Valida argumentos y opciones en el límite antes de ejecutar el caso de uso.
- Mantén `execute()` pequeño: debe adaptar la entrada, delegar el comportamiento
  en casos de uso o servicios y presentar el resultado; no debe contener reglas
  de negocio ni acceso directo a persistencia.
- Inyecta las dependencias mediante el constructor y conserva explícita la
  llamada a `parent::__construct()`.
- Devuelve los códigos de Symfony Console adecuados: `Command::SUCCESS`,
  `Command::INVALID` o `Command::FAILURE`.
- Escribe mensajes de salida claros usando los estilos `<info>` y `<error>` y
  evita mostrar secretos o datos personales innecesarios.
- Registra cada comando en
  `app/console/Presentation/Bootstrap/Services/console.php` y mantén sincronizados
  el nombre, el servicio y la descripción del mapa de comandos.
- Conserva las plantillas en `app/console/Presentation/Views` y los textos
  traducibles en `app/console/Presentation/Translations`.
- Añade o actualiza pruebas en `app/tests/Console`, usando `CommandTester` para
  verificar entradas, salidas, delegación y códigos de retorno.

Antes de cerrar una tarea de consola, ejecuta el lint de los archivos PHP
afectados y las pruebas focalizadas de `app/tests/Console`.
