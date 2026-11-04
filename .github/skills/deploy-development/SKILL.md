## Deploy

Cuando el usuario solicite desplegar en desarrollo:

- Ejecutar siempre el despliegue desde el contenedor Docker.
- No reproducir la lógica de despliegue.
- Utilizar exclusivamente Deployer.

Comando:

docker exec php735 bash -lc "
cd /datos/apps/html/preinsext &&
vendor/bin/dep deploy:desarrollo
"

No ejecutar comandos alternativos.