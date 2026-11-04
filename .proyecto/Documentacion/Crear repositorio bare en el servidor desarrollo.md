# Configuración inicial del gititorio Git para Preinsext

Este documento describe cómo crear el gititorio Git remoto en el servidor de desarrollo y cómo conectar el proyecto local para comenzar a trabajar con el flujo de ramas del proyecto.

---

# Objetivo

Configurar un gititorio Git centralizado en el servidor de desarrollo que servirá como origen (`origin`) para el proyecto **Preinsext**.

Se utilizará el siguiente flujo de ramas:

| Rama | Entorno |
|-------|----------|
| `desarrollo` | Servidor de Desarrollo |
| `master` | Producción |

---

# 1. Crear el gititorio Bare en el servidor

Conéctate al servidor mediante SSH.

```bash
ssh root@192.168.1.12
```

Crear el directorio donde se almacenarán los gititorios Git:

```bash
mkdir -p /datos/git
```

Crear el gititorio bare:

```bash
git init --bare /datos/git/preinsext.git
```

Comprobar que se ha creado correctamente:

```bash
ls -la /datos/git/preinsext.git
```

La salida deberá contener una estructura similar a:

```text
branches/
hooks/
info/
objects/
refs/
HEAD
config
description
```

Salir del servidor:

```bash
exit
```

---

# 2. Configurar el proyecto local

Situarse en la carpeta del proyecto:

```bash
cd D:\php\php735\preinsext
```

Inicializar Git (solo si el proyecto todavía no está versionado):

```bash
git init
```

Añadir el gititorio remoto:

```bash
git remote add origin root@192.168.1.12:/datos/git/preinsext.git
```

Comprobar la configuración:

```bash
git remote -v
```

Resultado esperado:

```text
origin  root@192.168.1.12:/datos/git/preinsext.git (fetch)
origin  root@192.168.1.12:/datos/git/preinsext.git (push)
```

---

# 3. Crear la rama de desarrollo

Crear la rama principal de trabajo:

```bash
git checkout -b desarrollo
```

Si la rama ya existe:

```bash
git checkout desarrollo
```

Añadir todos los archivos al gititorio:

```bash
git add .
```

Realizar el primer commit:

```bash
git commit -m "chore: inicializa gititorio preinsext"
```

Publicar la rama en el servidor:

```bash
git push -u origin --all
```

---

# 4. Crear la rama de producción

Crear la rama `master` a partir del estado actual:

```bash
git checkout -b master
```

Publicarla en el servidor:

```bash
git push -u origin master
```

Volver a la rama de desarrollo:

```bash
git checkout desarrollo
```

---

# Flujo de ramas

El proyecto utilizará la siguiente estrategia:

```text
                 +-------------------+
                 |     master        |
                 |   Producción      |
                 +---------▲---------+
                           │
                    Merge validado
                           │
                 +---------┴---------+
                 |   desarrollo      |
                 | Desarrollo/Test   |
                 +-------------------+
```

- Todo el desarrollo diario se realiza sobre `desarrollo`.
- Cuando una versión esté validada se fusionará en `master`.
- La rama `master` representa siempre la versión desplegable en producción.

---

# Resumen de comandos.

## En el servidor desarrollo. Crear un repositorio

```bash
ssh root@192.168.1.12

mkdir -p /datos/git

git init --bare /datos/git/preinsext.git

exit
```

---

## En el equipo local. Donde este el codigo fuente

```bash
cd D:\php\php735\preinsext

git init

git remote add origin root@192.168.1.12:/datos/git/preinsext.git

git checkout -b desarrollo

git add .

git commit -m "chore: inicializa gititorio preinsext"

git push -u origin desarrollo

git checkout -b master

git push -u origin master

git checkout desarrollo
```

---

# Verificación final

Comprobar las ramas locales:

```bash
git branch
```

Salida esperada:

```text
* desarrollo
  master
```

Comprobar las ramas remotas:

```bash
git branch -r
```

Salida esperada:

```text
origin/desarrollo
origin/master
```

Comprobar el remoto configurado:

```bash
git remote -v
```

Resultado esperado:

```text
origin  root@192.168.1.12:/datos/git/preinsext.git (fetch)
origin  root@192.168.1.12:/datos/git/preinsext.git (push)
```

Si todas las comprobaciones son correctas, el gititorio queda listo para comenzar el desarrollo y para integrarse posteriormente con el proceso de despliegue mediante **Deployer**.