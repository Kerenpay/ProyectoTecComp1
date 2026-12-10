# Cuestionario NOM-035-STPS-2018

Sistema web para aplicar, calificar y reportar el cuestionario de factores de riesgo psicosocial establecido en la NOM-035-STPS-2018 (Guías de Referencia II y III), desarrollado para la Secretaría de Cultura y Turismo del Estado de México.

## Descripción

Aplicación web construida con PHP 8.2 bajo el patrón MVC, usando el framework Bee Framework 1.5.8, MySQL 8.0 y Tailwind CSS. El proyecto está dockerizado para facilitar su despliegue portable y reproducible.

## Requisitos previos

- Docker Engine 24 o superior
- Docker Compose v2 o superior
- Git

## Cómo levantar el proyecto

1. Clona el repositorio:

```bash
git clone https://github.com/Kerenpay/ProyectoTecComp1.git
cd ProyectoTecComp1

2. Copia el archivo de variables de entorno de ejemplo:
cp .env.example .env

3. (Opcional) Edita .env si quieres cambiar contraseñas o puertos. Para pruebas locales, los valores por defecto funcionan.

4. Construye y levanta los servicios:
docker compose up --build -d

5. Verifica que los contenedores estén corriendo:
docker ps

Deberías ver dos contenedores: nom035_web y nom035_db.

    Accede a la aplicación desde el navegador:

    Cuestionario (encuestado): http://localhost:8080/cuestionario/login

    Acceso administrativo: http://localhost:8080/login

Credenciales de prueba:
Rol: Super usuario
Usuario: superadmin
Contraseña: INyTØjkl

Detener los servicios
docker compose down
Los datos de la base de datos se conservan en el volumen db_data. Si quieres eliminarlos también, usa:
docker compose down -v

Estructura del repositorio
.
├── .github/
│   └── workflows/
│       └── docker-publish.yml   # Pipeline de CI/CD
├── app/                         # Código de la aplicación (MVC)
├── docker/
│   └── db/
│       └── db_beeframework.sql  # Script de inicialización de la BD
├── public/                      # Punto de entrada web
├── .dockerignore
├── .env.example
├── .gitignore
├── Dockerfile
├── docker-compose.yml
└── README.md

Pipeline de CI/CD

El repositorio incluye un workflow de GitHub Actions que construye y publica la imagen Docker en GitHub Container Registry (GHCR) cada vez que se hace push a la rama ProyectoCuestionario. Puedes ver el estado en la pestaña Actions del repositorio.
Notas

    La base de datos se inicializa automáticamente con el script docker/db/db_beeframework.sql la primera vez que se levanta el contenedor.

    Las credenciales de la base de datos se pasan mediante variables de entorno definidas en .env.

    No se incluyen secretos reales en el repositorio ni en la imagen Docker.

