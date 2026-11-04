# Configuración de acceso SSH 

Este documento describe cómo configurar la autenticación mediante claves SSH

# Crear la llave correctamente (EN WSL)
----------------------------------------------

```bash
ssh-keygen -t rsa -b 4096 -C "niu"
ls ~/.ssh
ssh-copy-id root@192.168.1.12
```
----------------------------------------------

# Probar
```bash
ssh root@192.168.1.12
```
----------------------------------------------


Sí. Configura una clave SSH: así Git dejará de pedir la contraseña de root al hacer push. En PowerShell:
1. Genera una clave:
ssh-keygen -t ed25519 -C "cuestprof"
Pulsa Enter para aceptar la ruta propuesta. Si quieres que nunca pida nada al conectarse, deja vacía la frase de contraseña cuando te la solicite. La clave privada quedará en tu PC: protégela como si fuera una contraseña. Guía de OpenSSH para Windows
2. Copia la clave pública al servidor. Este comando te pedirá la contraseña actual de root una última vez:
Get-Content "$env:USERPROFILE\.ssh\id_ed25519.pub" | ssh root@192.168.1.12 "mkdir -p ~/.ssh && chmod 700 ~/.ssh && cat >> ~/.ssh/authorized_keys && chmod 600 ~/.ssh/authorized_keys"
3. Comprueba la conexión y vuelve a hacer el push:
ssh root@192.168.1.12
Si conecta sin pedir la contraseña de root, git push -u origin --all también debería hacerlo. La clave pública se añade a ~/.ssh/authorized_keys, el archivo que OpenSSH usa para autorizar conexiones por clave. Manual de OpenSSH
