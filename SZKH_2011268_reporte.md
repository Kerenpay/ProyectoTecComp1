Reporte Técnico: Dockerización del Sistema de Encuestas NOM-035

Alumna: Keren Hapuc Santana Zapata
Número de cuenta: 2011268
Materia: Tecnologías Computacionales I (LINC49)
Profesor: Dr. José Antonio Hernández Servín
Fecha: 3 de diciembre de 2026
Repositorio: [https://github.com/Kerenpay/ProyectoTecComp1]
Commit evaluado: [ef1b3e8aca7a84d4651535016e8f88625734f9cd]
1. Introducción
El presente reporte documenta el proceso de dockerización del proyecto Cuestionario NOM-035, una aplicación web desarrollada originalmente para ejecutarse en un entorno local con XAMPP. El objetivo principal fue migrar la aplicación a una arquitectura de contenedores que permitiera su despliegue portable, aislado y reproducible, siguiendo las mejores prácticas descritas en la literatura de despliegue con Docker.
El sistema original consiste en una plataforma para aplicar, calificar y reportar el cuestionario de factores de riesgo psicosocial establecido en la NOM-035-STPS-2018, desarrollado para la Secretaría de Cultura y Turismo del Estado de México. La aplicación está construida con PHP 8.2 bajo el patrón MVC, utilizando el framework Bee Framework 1.5.8 y una base de datos MySQL.
La dockerización se realizó como parte de los entregables del curso, cumpliendo con los criterios de portabilidad, aislamiento, persistencia y automatización solicitados.

2. Diagrama de Arquitectura
2.1 Arquitectura de la Solució
La arquitectura implementada consta de dos servicios principales orquestados mediante Docker Compose:
┌─────────────────────────────────────────────────────────────┐
│                     Host (Docker Engine)                    │
│                                                             │
│  ┌─────────────────────┐      ┌─────────────────────────┐   │
│  │   Contenedor Web    │      │  Contenedor de Base     │   │
│  │   nom035_web        │      │  de Datos               │   │
│  │                     │      │  nom035_db              │   │
│  │  ┌───────────────┐  │      │                         │   │
│  │  │ PHP 8.2       │  │      │  ┌───────────────────┐  │   │
│  │  │ Apache        │  │      │  │ MySQL 8.0         │  │   │
│  │  │ Bee Framework │  │      │  │ InnoDB            │  │   │
│  │  │ Tailwind CSS  │  │      │  │ utf8mb4           │  │   │
│  │  └───────────────┘  │      │  └───────────────────┘  │   │
│  │                     │      │                         │   │
│  │  Puerto: 8080       │      │  Puerto: 3307           │   │
│  └─────────┬───────────┘      └───────────┬─────────────┘   │
│            │                              │                 │
│            │    Red interna de Docker     │                 │
│            └──────────────────────────────┘                 │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐    │
│  │              Volumen: db_data                       │    │
│  │         (Persistencia de datos MySQL)               │    │
│  └─────────────────────────────────────────────────────┘    │
└─────────────────────────────────────────────────────────────┘
Figura 1. Diagrama de arquitectura de contenedores.

2.2 Flujo de Comunicación
 1.El usuario accede a http://localhost:8080 desde el navegador.
 2.El contenedor web (PHP/Apache) recibe la petición y ejecuta la aplicación.
 3.La aplicación se conecta al contenedor db utilizando el nombre del servicio (db) como hostname, resuelto automáticamente por la red interna de Docker.
 4.Las consultas a la base de datos se realizan a través del puerto 3306 interno (mapeado al 3307 en el host para evitar conflictos).
 5.Los datos persisten en el volumen db_data, que sobrevive a reinicios y recreaciones de contenedores.

2.3 Componentes Técnicos
Componente /	Tecnología /	Función /
Contenedor Web / php:8.2-apache / Ejecuta la aplicación PHP con Apache
Extensiones PHP / pdo_mysql, mod_rewrite, mod_headers /	Conexión a BD y URLs amigables
Contenedor BD /	mysql:8.0 / Almacenamiento de datos relacional
Orquestación / docker compose /	Gestión de servicios, redes y volúmenes
Persistencia / Volumen db_data / Conservación de datos entre ejecuciones

3. Modelo de Servicio en la Nube
3.1 Clasificación del Modelo
La solución implementada se clasifica como Container as a Service (CaaS) en su modalidad local (on-premise). De acuerdo con la literatura, el modelo CaaS se posiciona entre IaaS y PaaS: el proveedor ofrece el entorno de ejecución basado en contenedores, mientras que el consumidor mantiene la responsabilidad de empaquetar su aplicación dentro de las imágenes .
En este caso:
-Responsabilidad del estudiante (desarrollador): Definir el Dockerfile, empaquetar la aplicación, configurar las variables de entorno y orquestar los servicios.
-Responsabilidad de Docker (plataforma): Proporcionar el runtime de contenedores, la red virtual, el aislamiento y la gestión de volúmenes.

3.2 Justificación del Modelo
Se eligió un enfoque basado en contenedores en lugar de una máquina virtual tradicional por las siguientes razones:
Criterio	Contenedor	                        Máquina Virtual
Peso	        Ligero (comparte kernel del host)	Pesado (SO completo)
Tiempo de arranque	Segundos	Minutos
Portabilidad	Alta (imagen inmutable)	Media (depende del hipervisor)
Aislamiento	A nivel de proceso	A nivel de hardware virtualizado

Los contenedores permiten empaquetar la aplicación junto con sus dependencias (extensiones PHP, configuraciones de Apache) en una imagen única que se ejecuta de manera consistente en cualquier entorno con Docker instalado, eliminando el problema de "funciona en mi máquina".

3.3 Comparativa con Otros Modelos
Modelo	Descripción	Aplicabilidad a este proyecto
IaaS	El proveedor ofrece infraestructura virtualizada (VMs, redes, almacenamiento). El consumidor gestiona el SO y la aplicación.	No aplica: requeriría configurar manualmente el SO, Apache y PHP en cada instancia.
PaaS	El proveedor gestiona el SO, middleware y runtime. El consumidor solo despliega su código.	Parcial: Docker Compose actúa como una capa de orquestación similar, pero el control sobre la imagen es mayor.
SaaS	El proveedor gestiona toda la aplicación. El consumidor es el usuario final.	No aplica: el proyecto es una aplicación a medida, no un servicio listo para usar.
CaaS	El proveedor ofrece contenedores como entorno de ejecución. El consumidor empaqueta su aplicación.	Aplica: Docker Compose orquesta los contenedores, y el estudiante define las imágenes.

4. Modelo de Despliegue en la Nube (Propuesta)
Aunque el despliegue actual se realizó en un entorno local (host con Debian), el mismo conjunto de archivos (Dockerfile, compose.yaml, .env.example) permite desplegar la aplicación en un proveedor de nube con mínimas modificaciones. A continuación se describe el modelo de despliegue propuesto para un entorno productivo.

4.1 Proveedor Sugerido
Se propone el uso de Google Cloud Run o AWS ECS Fargate por las siguientes razones:
-Soportan despliegue directo de imágenes de contenedor.
-Ofrecen escalado automático.
-Permiten configurar variables de entorno y secretos de forma segura.
-Se integran con GitHub Actions para CI/CD.

4.2 Diagrama de Despliegue en la Nube
┌─────────────────────────────────────────────────────────────┐
│                     Proveedor de Nube                       │
│                                                             │
│  ┌─────────────────────┐      ┌─────────────────────────┐   │
│  │   Servicio Web      │      │   Servicio de Base      │   │
│  │   (Cloud Run /      │      │   de Datos Gestionada   │   │
│  │    ECS Fargate)     │      │   (Cloud SQL / RDS)     │   │
│  │                     │      │                         │   │
│  │  Imagen:            │      │  MySQL 8.0              │   │
│  │  nom035-web:latest  │      │  Almacenamiento         │   │
│  │                     │      │  persistente            │   │
│  └─────────┬───────────┘      └───────────┬─────────────┘   │
│            │                              │                 │
│            │    VPC / Red privada         │                 │
│            └──────────────────────────────┘                 │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐    │
│  │         Load Balancer / HTTPS                       │    │
│  │         (Certificado SSL gestionado)                │    │
│  └─────────────────────────────────────────────────────┘    │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
                    ┌─────────────────┐
                    │   Usuarios      │
                    │   (Navegador)   │
                    └─────────────────┘
Figura 2. Diagrama de despliegue propuesto en la nube.

4.3 Consideraciones para el Despliegue en Producción
Aspecto	Implementación local actual	Implementación en nube propuesta
Secretos	Archivo .env local	Variables de entorno gestionadas por el proveedor (Secret Manager)
Base de datos	Contenedor MySQL con volumen local	Servicio gestionado (Cloud SQL / RDS) con backups automáticos
Escalado	Manual (un solo host)	Automático según demanda
HTTPS	No implementado (HTTP local)	Load Balancer con certificado SSL gestionado
CI/CD	No implementado	GitHub Actions para build y push de imágenes

4.4 Flujo de CI/CD Propuesto
 1.El desarrollador hace push a la rama main.
 2.GitHub Actions se activa automáticamente.
 3.Se ejecutan las pruebas (si existen).
 4.Se construye la imagen Docker con el tag del commit (${{ github.sha }}).
 5.Se publica la imagen en un registro (GitHub Container Registry / Docker Hub).
 6.Se despliega la nueva imagen en el servicio de nube.

5. Decisiones de Diseño
5.1 Uso de Dockerfile Personalizado vs. Imagen Base
Decisión: Se creó un Dockerfile personalizado basado en php:8.2-apache en lugar de usar una imagen preexistente con PHP y MySQL integrados.
Justificación:La imagen oficial de PHP con Apache proporciona un entorno limpio y mantenido. Nos permite instalar únicamente las extensiones necesarias (pdo_mysql, mod_rewrite, mod_headers), reduciendo el tamaño de la imagen y la superficie de ataque. También nos facilita la actualización independiente de PHP y de MySQL.

5.2 Separación de Servicios (Web y BD)
Decisión: Se optó por dos contenedores separados en lugar de un solo contenedor "todo en uno".
Justificación:
 -Aislamiento: Un fallo en la base de datos no afecta directamente al servidor web.
 -Escalabilidad: Permite escalar el servicio web independientemente de la base de datos.
 -Persistencia: El volumen de datos se gestiona de forma separada, facilitando respaldos.
 -Buenas prácticas: Es el enfoque recomendado para aplicaciones multicapa.

5.3 Uso de docker compose en lugar de Docker CLI
Decisión: Se utilizó docker compose para orquestar los servicios.
Justificación:
 -Declaración de infraestructura como código en un solo archivo (compose.yaml).
 -Gestión automática de redes y volúmenes.
 -Comandos simples: docker compose up -d, docker compose down.
 -Reproducibilidad: cualquier persona con Docker puede levantar el proyecto con un solo comando.

5.4 Variables de Entorno y Secretos
Decisión: Se separaron las credenciales en un archivo .env (no versionado) y se proporcionó un .env.example como plantilla.
Justificación:
 -Seguridad: Evita que contraseñas reales se suban al repositorio.
 -Portabilidad: Cada entorno (desarrollo, pruebas, producción) puede tener sus propias credenciales.
 -Cumplimiento: La rúbrica exige explícitamente "ningún secreto en el repositorio ni en la imagen".

5.5 Configuración de la Conexión a BD mediante Nombre de Servicio
Decisión: En el archivo bee_config.secrets.php se configuró DB_HOST = 'db', que es el nombre del servicio definido en compose.yaml.
Justificación:
 -Docker Compose crea una red interna donde los servicios se resuelven por nombre.
 -No es necesario conocer la IP del contenedor de base de datos.
 -Funciona de manera consistente en cualquier entorno donde se ejecute el compose.

5.6 Volumen Persistente para MySQL
Decisión: Se definió un volumen nombrado (db_data) para almacenar los datos de MySQL.
Justificación:
 -Los datos sobreviven a reinicios, recreaciones y eliminación de contenedores.
 -Facilita la realización de respaldos (basta con copiar el contenido del volumen).
 -Es la práctica recomendada para bases de datos en contenedores.

6. Pruebas Realizadas
6.1 Pruebas de Despliegue
Prueba	Comando / Acción	Resultado Esperado	Resultado Obtenido
Construcción de imagen	docker compose build	Imagen construida sin errores	Exitoso
Levantamiento de servicios	docker compose up -d	Contenedores nom035_web y nom035_db en ejecución	Exitoso
Estado de contenedores	docker ps	Ambos contenedores con estado "Up"	Exitoso
Inicialización de BD	Verificar tablas en MySQL	Tablas bee_usuarios, bee_roles, etc. creadas	Exitoso
Acceso a la aplicación	http://localhost:8080/cuestionario/login	Página de login con estilos y fuentes	Exitoso
Inicio de sesión	Credenciales superadmin / INyTØjkl	Acceso al panel de administración	Exitoso
Persistencia de datos	docker compose down y luego up -d	Los datos de la BD se conservan	Exitoso

6.2 Evidencia de Pruebas
Prueba 1: Contenedores en ejecución
$ docker ps
CONTAINER ID   IMAGE                    STATUS         PORTS
60eccde1545e   cuestionario-docker-web  Up 7 minutes   0.0.0.0:8080->80/tcp
508a741c6c46   mysql:8.0                Up 7 minutes   0.0.0.0:3307->3306/tcp

Prueba 2: Base de datos inicializada
$ docker exec -it nom035_db mysql -uroot -proot -e "SHOW TABLES FROM db_beeframework;"
+------------------------+
| Tables_in_db_beeframework |
+------------------------+
| bee_permisos           |
| bee_roles              |
| bee_roles_permisos     |
| bee_users              |
| options                |
| posts                  |
| posts_meta             |
| productos              |
| pruebas                |
+------------------------+

Prueba 3: Acceso a la aplicación
Se accedió a http://localhost:8080/cuestionario/login y se verificó que la página carga correctamente, incluyendo los estilos CSS, las fuentes institucionales y el escudo del Estado de México.

Prueba 4: Inicio de sesión exitoso
Se ingresaron las credenciales superadmin / INyTØjkl y se accedió al panel de administración, confirmando la conexión entre el contenedor web y el contenedor de base de datos.

6.3 Pruebas de Seguridad
Prueba	Resultado
Verificar que .env no está en el repositorio	.env incluido en .gitignore
Verificar que la imagen no contiene secretos	Las credenciales se pasan como variables de entorno en tiempo de ejecución
Verificar que .env.example no contiene contraseñas reales	Solo contiene valores de ejemplo

6.4 Pruebas de Portabilidad
Prueba	Resultado
Clonar repositorio en directorio vacío	Exitoso
Copiar .env.example a .env	Exitoso
Ejecutar docker compose up --build	La aplicación levanta correctamente
Acceder a http://localhost:8080	La interfaz se muestra con estilos

7. Referencias
    -Docker Inc. (2024). Docker Documentation: Best practices for writing Dockerfiles. https://docs.docker.com/develop/develop-images/dockerfile_best-practices/
    -Docker Inc. (2024). Docker Compose Documentation. https://docs.docker.com/compose/
    -Grubor, S. (2017). Deployment with Docker. Packt Publishing. (Libro de referencia del curso).
    -NIST (2011). The NIST Definition of Cloud Computing. Special Publication 800-145. (Definición de modelos IaaS, PaaS, SaaS).
    -Bee Framework (2024). Documentación oficial de Bee Framework 1.5.8. Academia de Joystick.
    -Secretaría de Trabajo y Previsión Social (2018). NOM-035-STPS-2018, Factores de riesgo psicosocial en el trabajo. Diario Oficial de la Federación.
    -GitHub Docs (2024). GitHub Actions Documentation. https://docs.github.com/en/actions
    
8. Código de Terceros
8.1 Componentes de Terceros Utilizados
Componente	Versión	Licencia	Uso en el Proyecto
PHP	8.2	PHP License 3.01	Lenguaje de programación del backend
Apache HTTP Server	2.4	Apache License 2.0	Servidor web
MySQL	8.0	GPL v2	Sistema de gestión de bases de datos
Bee Framework	1.5.8	Licencia de la Academia de Joystick	Framework MVC para PHP
Tailwind CSS	3.x	MIT License	Framework de estilos CSS
Docker	24+	Apache License 2.0	Plataforma de contenedores
Docker Compose	2.x	Apache License 2.0	Orquestación de contenedores

8.2 Declaración de Originalidad
El código de la aplicación (controladores, modelos, vistas y lógica de negocio) fue desarrollado por la alumna Keren Hapuc Santana Zapata y el alumno Emilio Zdenko Abarca Cruz, bajo la supervisión del Ing. Luis Eduardo Aguilar Aguilar, como parte de la Estancia Profesional en la Secretaría de Cultura y Turismo del Estado de México.
Los archivos de configuración de Docker (Dockerfile, compose.yaml, .env.example, .dockerignore) fueron creados específicamente para este proyecto como parte de los entregables del curso de Tecnologías Computacionales I.
No se utilizó código de terceros sin declarar. Las librerías y frameworks listados en la sección 8.1 son de código abierto y se utilizan conforme a sus respectivas licencias.

8.3 Créditos Adicionales
    Profesor: Dr. José Antonio Hernández Servín, por la guía y los materiales del curso.
    Institución: Universidad Autónoma del Estado de México, Facultad de Ingeniería.
    Secretaría de Cultura y Turismo del Estado de México, por permitir el desarrollo del proyecto en el marco de la Estancia Profesional.

9. Conclusiones
Se logró la dockerización completa del proyecto Cuestionario NOM-035, cumpliendo con los objetivos de portabilidad, aislamiento, persistencia y automatización. La arquitectura de dos contenedores (web y base de datos) orquestados mediante Docker Compose permite desplegar la aplicación en cualquier entorno con Docker instalado, eliminando la dependencia de configuraciones manuales como XAMPP.
Las pruebas realizadas confirman que la aplicación funciona correctamente dentro de los contenedores, que la base de datos se inicializa automáticamente y que los datos persisten entre ejecuciones. El uso de variables de entorno y la separación de secretos garantiza que no haya credenciales expuestas en el repositorio.
Como trabajo futuro, se propone implementar un pipeline de CI/CD con GitHub Actions para automatizar la construcción y publicación de imágenes, así como evaluar el despliegue en un proveedor de nube (Cloud Run o ECS Fargate) para entornos productivos.
