para correr deployer =>

src/vendor/bin/dep --file=src/deploy.php
src/vendor/bin/dep --file=src/deploy.php php-version suimpappmad23
src/vendor/bin/dep --file=src/deploy.php info suimpappmad23

--------------------------------------------
Crear la llave correctamente (EN WSL)
ssh-keygen -t rsa -b 4096 -C "niu"
ls ~/.ssh
ssh-copy-id root@192.168.1.12

probar  => 
ssh root@192.168.1.12
----------------------------------------------


Clonar en tu PC

En tu PC (Windows + WSL o Linux):

git clone ssh://root@192.168.1.12:/datos/apps/html/niu

Esto creará un directorio niu con todo el contenido del repo.

Si tu llave SSH funciona (como configuraste antes), no pedirá contraseña.

Si estás en PowerShell, también puedes usar:

git clone root@192.168.1.12:/datos/apps/html/niu

Verifica el clon
cd niu
git log
git remote -v


Deberías ver los commits que hiciste en el servidor y la URL remota apuntando a root@192.168.1.12:/datos/apps/html/niu.

Entrar en docker
docker exec -it php735 bash


Deployer

Deployer 7.5.12

Usage:
  command [options] [arguments]

Options:
  -h, --help            Display help for the given command. When no command is given display help for the list command
  -q, --quiet           Do not output any message
  -V, --version         Display this application version
      --ansi|--no-ansi  Force (or disable --no-ansi) ANSI output
  -n, --no-interaction  Do not ask any interactive question
  -f, --file=FILE       Recipe file path
  -v|vv|vvv, --verbose  Increase the verbosity of messages: 1 for normal output, 2 for more verbose output and 3 for debug

Available commands:
  blackjack                 Play blackjack
  completion                Dump the shell completion script
  config                    Get all configuration options for hosts
  help                      Display help for a command
  init                      Initialize deployer in your project
  list                      List commands
  run                       Run any arbitrary command on hosts
  self-update               Updates deployer.phar to the latest version
  ssh                       Connect to host through ssh
  tree                      Display the task-tree for a given task
 deploy
  deploy:backup             Crea backup comprimido del codigo remoto actual
  deploy:clean_remote       Limpia carpeta destino remota
  deploy:composer_install   Instala dependencias Composer en remoto
  deploy:desarrollo         Realizar despliegue simple a desarrollo
  deploy:prepare_var        Crea la carpeta var remota con permisos de escritura
  deploy:produccion         Realizar despliegue simple a produccion
  deploy:rollback           Rollback para produccion
  deploy:summary            Muestra resumen del despliegue
  deploy:upload_code        Copia el codigo local al destino remoto por SSH
  deploy:validate           Valida herramientas remotas basicas
  deploy:validate_path      Valida que deploy_path sea seguro
 git
  git:assert_clean          
  git:assert_desarrollo     
  git:assert_master         
  git:checkout_desarrollo   Cambia a la rama desarrollo
  git:checkout_master       Cambia a la rama master
  git:commit                Crea un commit con los cambios pendientes
  git:info                  Muestra ramas y tags locales y remotos
  git:info_local            Muestra ramas y tags locales
  git:info_remote           Muestra ramas y tags remotos
  git:push                  Sube la rama actual a desarrollo
  git:push_all              Sube todas las ramas y tags a origin
  git:reset_clean           Recrea master como historial limpio y elimina desarrollo/tags
  git:sinc                  Sicroniza la rama actual con desarrollo
  git:tag_next              Crea el siguiente tag local de produccion
 quality
  quality:all               Ejecuta validaciones de calidad
  quality:analyse           Ejecuta PHPStan
  quality:check             Ejecuta calidad y tests
  quality:cs                Ejecuta PHP_CodeSniffer
  quality:functional_test   Ejecuta los tests funcionales
  quality:integration_test  Ejecuta los tests de integracion
  quality:lint              Ejecuta parallel-lint sobre el codigo PHP
  quality:test              Ejecuta todos los tests de Backoffice y Preinsext
  quality:unit_test         Ejecuta los tests unitarios
 utils
  utils:deploy-path         Muestra el directorio de despliegue remoto
  utils:disk-free           Muestra el estado de almacenamiento remoto
  utils:info                Muestra informacion basica del servidor remoto
  utils:ip-config           Muestra la configuracion IP remota
  utils:local-path          Muestra el directorio local del proyecto
  utils:php-version         Muestra la version PHP remota
  utils:ssh-info            Muestra la configuracion SSH efectiva
root@c6fd68006ba6:/datos/apps/html/preinsext#
