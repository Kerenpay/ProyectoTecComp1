# Universidad Autónoma del Estado de México
# Facultad de Ingeniería
# Guía de Estudio
# Tecnologías Computacionales 1

**Grupo:** 1  
**Profesor:** José Antonio Hernández Servín  
**Alumna:** Keren Hapuc Santana Zapata  
**Número de cuenta:** 2011268  
**Semestre:** 2026B  
**Fecha:** 4 de noviembre de 2026

---

## 1. Cómputo en la nube

### Ejercicio 1.1. Clasificación de servicios

Para cada caso indique el modelo de servicio (IaaS, PaaS, SaaS o FaaS) y el modelo de despliegue. Justifique en una línea los casos que podrían clasificarse de más de una forma.

**(a) Una universidad renta máquinas virtuales en un proveedor público e instala ahí su propio sistema de control escolar.**

- **Modelo de Servicio:** IaaS (Infraestructura como Servicio). La universidad gestiona el SO, el software y los datos; el proveedor solo gestiona la infraestructura física.
- **Modelo de Despliegue:** Público. Los recursos se comparten con otros clientes del proveedor, aunque estén aislados.

**(b) Un hospital usa un clúster de OpenStack en su propio centro de datos, que sólo usan sus áreas internas.**

- **Modelo de Servicio:** IaaS. OpenStack es una plataforma de nube privada que proporciona recursos de infraestructura (máquinas virtuales, redes) como servicio.
- **Modelo de Despliegue:** Privado. La infraestructura es propiedad y está gestionada por el hospital para su uso exclusivo.

**(c) Varias alcaldías comparten una plataforma de trámites operada por el gobierno estatal.**

- **Modelo de Servicio:** SaaS (Software como Servicio). Las alcaldías consumen una aplicación completa (la plataforma de trámites) sin gestionar la infraestructura subyacente.
- **Modelo de Despliegue:** Comunitario. La infraestructura es compartida por varias organizaciones (alcaldías) que tienen necesidades similares y está gestionada por una entidad central (el gobierno estatal).

**(d) Un equipo sube su código Python y la plataforma lo ejecuta cada vez que llega un archivo a un bucket.**

- **Modelo de Servicio:** FaaS (Función como Servicio). El equipo solo proporciona el código y la plataforma se encarga de todo lo demás, ejecutándolo en respuesta a un evento.
- **Modelo de Despliegue:** Público (generalmente). Este tipo de servicios (como AWS Lambda) se ofrecen sobre infraestructura pública.

**(e) Una empresa usa correo y procesador de textos web por suscripción.**

- **Modelo de Servicio:** SaaS (Software como Servicio). Los usuarios finales consumen directamente las aplicaciones a través de un navegador.
- **Modelo de Despliegue:** Público. Es un servicio estándar ofrecido a múltiples clientes, como Google Workspace o Microsoft 365.

**(f) Una tienda tiene su base de datos en un centro de datos propio y usa un proveedor público para absorber la demanda del Buen Fin.**

- **Modelo de Servicio:** Híbrido. La base de datos propia implica un modelo IaaS o tradicional (on-premise), mientras que el uso de un proveedor público para la demanda añade IaaS o PaaS.
- **Modelo de Despliegue:** Híbrido. La solución combina una infraestructura privada (la base de datos) con una pública (el escalado para la demanda).

---

### Ejercicio 1.2. Disponibilidad compuesta

Una aplicación web tiene tres componentes en serie: un proxy Nginx (A = 99.9%), una API y una base de datos (A = 99.95%). Cada instancia de la API tiene A = 99.5%.

**(a) Calcule la disponibilidad del sistema con una instancia de la API y el tiempo de caída esperado en un mes de 30 días, en minutos.**

La disponibilidad en serie se calcula como el producto de las disponibilidades de cada componente:

    A_sistema = A_nginx × A_api × A_db
    A_sistema ≈ 0.999 × 0.995 × 0.9995 ≈ 0.99351

El tiempo de caída mensual esperado es:

    Tiempo caída = (1 - A_sistema) × (minutos en un mes)
    Tiempo caída = (1 - 0.99351) × (30 días × 24 h/día × 60 min/h)
    Tiempo caída = 0.00649 × 43200 min ≈ 280.37 minutos

**(b) Repita el cálculo con dos réplicas independientes de la API detrás del proxy.**

Primero, calculamos la disponibilidad de las dos réplicas de la API en paralelo:

    A_paralelo = 1 - (1 - A_1) × (1 - A_2) × A_nginx × A_api × A_db
    A_api,paralelo = 1 - (1 - 0.995) × (1 - 0.995)
    A_api,paralelo = 1 - (0.005 × 0.005) = 1 - 0.000025 = 0.999975

Ahora, calculamos la disponibilidad del sistema completo en serie:

    A_sistema ≈ A_nginx × A_api × A_db
    A_sistema ≈ 0.999 × 0.99975 × 0.9995 ≈ 0.998475

El nuevo tiempo de caída mensual esperado es:

    Tiempo caída = (1 - 0.998475) × 43200 min
    Tiempo caída = 0.001525 × 43200 min ≈ 65.88 minutos

**(c) Con dos réplicas de la API, ¿cuál componente limita ahora la disponibilidad? Proponga una mejora y explique por qué duplicar la base de datos no equivale a multiplicar las probabilidades de falla como se hizo con la API.**

- **Componente limitante:** El proxy Nginx, con una disponibilidad de 99.9%, es ahora el componente menos disponible y, por lo tanto, el que más limita la disponibilidad total del sistema (la BD tiene 99.95% y el conjunto de APIs 99.9975%).
- **Mejora:** Se podría mejorar la disponibilidad del proxy Nginx añadiendo una segunda instancia en paralelo con un balanceador de carga delante.
- **¿Por qué duplicar la BD no es igual?:** Al duplicar la API, se asume que cada instancia es un servicio sin estado e independiente. Si una falla, la otra puede atender la solicitud. Al duplicar una base de datos, el problema es más complejo. Se debe gestionar la replicación y la consistencia de los datos. Si el nodo primario falla, se requiere un proceso de failover para que una réplica se convierta en el nuevo primario. Durante ese tiempo, las escrituras pueden fallar o los datos pueden no estar sincronizados, lo que introduce nuevos modos de falla que no se modelan simplemente como componentes independientes en paralelo.

---

### Ejercicio 1.3. Volumen de datos IoT y cómputo en el borde

Una red agrícola tiene 5000 sensores. Cada uno envía una lectura de 200 bytes cada 10 segundos, y el protocolo agrega un 30% de sobrecarga.

**(a) Calcule el volumen diario (GB) y anual (TB) que llega a la nube, y el ancho de banda promedio en Mbps. Use unidades decimales.**

- Datos por lectura: 200 bytes × 1.30 = 260 bytes.
- Lecturas por sensor al día: (24 h × 3600 s/h) / 10 s/lectura = 8640 lecturas/día.
- Volumen total diario: 5000 sensores × 8640 lecturas/día × 260 bytes/lectura = 11,232,000,000 bytes.
- Volumen diario en GB: 11,232,000,000 bytes / 10^9 bytes/GB = 11.232 GB/día.
- Volumen anual en TB: 11.232 GB/día × 365 días/año / 1000 GB/TB = 4.09968 TB/año ≈ 4.1 TB/año.
- Ancho de banda promedio en Mbps:
  - Bytes por segundo: 11,232,000,000 bytes/día / (24 × 3600 s/día) = 130,000 bytes/s.
  - Bits por segundo: 130,000 bytes/s × 8 bits/byte = 1,040,000 bps.
  - Mbps: 1,040,000 bps / 10^6 = 1.04 Mbps.

**(b) Se instala un gateway de borde que agrega las lecturas de cada sensor en un mensaje por minuto de 120 bytes útiles (mínimo, máximo, promedio y marca de tiempo), con la misma sobrecarga. Calcule el nuevo volumen diario y el factor de reducción.**

- Nuevo mensaje agregado (con sobrecarga): 120 bytes × 1.30 = 156 bytes.
- Mensajes por sensor al día: 24 h × 60 min/h = 1440 mensajes/día.
- Nuevo volumen total diario: 5000 sensores × 1440 mensajes/día × 156 bytes/mensaje = 1,123,200,000 bytes.
- Nuevo volumen diario en GB: 1,123,200,000 bytes / 10^9 = 1.1232 GB/día.
- Factor de reducción: Volumen original / Nuevo volumen = 11.232 GB / 1.1232 GB = 10. El volumen se reduce en un factor de 10.

**(c) Mencione dos riesgos de la agregación en el borde y una condición en la que no sería aceptable.**

- **Riesgos:**
  1. **Pérdida de datos detallados:** La agregación (mín, máx, prom) descarta los datos crudos. Si se necesita un análisis forense o de patrones anómalos que requiera las lecturas individuales, esta información se ha perdido.
  2. **Fallo del gateway:** Si el gateway de borde falla, se pierden todas las lecturas de los sensores que dependen de él hasta que se recupere o se reemplace. Es un nuevo punto único de fallo.
- **Condición no aceptable:** No sería aceptable en aplicaciones de misión crítica que requieren monitoreo en tiempo real y detección de eventos puntuales (por ejemplo, detección de un pico de temperatura extremo y efímero que podría indicar un incendio). La agregación por minuto podría ocultar este evento.

---

### Ejercicio 1.4. Responsabilidad compartida ante un incidente

Una startup despliega su API en máquinas virtuales de un proveedor IaaS. Ocurren tres incidentes:

**(i) Falla un disco físico del proveedor:**

- **Responsabilidad:** Proveedor. La infraestructura física es responsabilidad exclusiva del proveedor de la nube. El cliente es responsable de la resiliencia (ej. usar volúmenes replicados o respaldos).

**(ii) Un atacante explota una vulnerabilidad de OpenSSL que no se parcheó en el SO de la VM:**

- **Responsabilidad:** Cliente. En un modelo IaaS, el cliente es responsable de la gestión y el parcheo del sistema operativo y las aplicaciones que instala en las VMs.

**(iii) Un bucket de almacenamiento con respaldos queda configurado como público:**

- **Responsabilidad:** Cliente. La configuración de los servicios (como los permisos de un bucket) es siempre responsabilidad del cliente, independientemente del modelo (IaaS, PaaS, SaaS).

**Explicación sobre el cambio en (ii) y (iii):**

- **Cambio en (ii) si la API migrara a FaaS:** La responsabilidad del parcheo de OpenSSL se movería al proveedor. En FaaS, el proveedor gestiona el runtime y el sistema operativo subyacente. El cliente solo es responsable del código de la función y sus dependencias.
- **Cambio en (ii) si la API migrara a SaaS:** La responsabilidad sería completamente del proveedor. El cliente solo consume la aplicación, y el proveedor gestiona todo lo demás, incluyendo el sistema operativo y las librerías.
- **Por qué (iii) sigue siendo responsabilidad del cliente:** La configuración de acceso a los datos (quién puede leer o escribir) es una decisión de negocio y de seguridad que recae en el cliente. El proveedor proporciona las herramientas (como las políticas de IAM en AWS S3), pero la correcta aplicación de estas es responsabilidad del cliente. El proveedor no puede saber qué datos deben ser públicos y cuáles privados.

---

## 2. Contenedores y orquestadores

### Ejercicio 2.1. Diagnóstico de un Dockerfile

**Dockerfile original:**

    FROM python:3.12-slim
    WORKDIR /code
    COPY . .
    RUN apt-get update && apt-get install -y gcc libpq-dev
    RUN pip install -r requirements.txt
    RUN rm -rf /var/lib/apt/lists/*
    CMD uvicorn app.main:app --host 0.0.0.0 --port 8000

**(a) Un desarrollador cambia una línea de app/main.py y reconstruye. ¿Qué capas se reconstruyen y cuánto tarda? Reordene el archivo para que el mismo cambio tarde menos de 5 s.**

- **Capas que se reconstruyen:** Al cambiar `app/main.py`, la instrucción `COPY . .` (línea 3) se invalida. Como consecuencia, todas las instrucciones posteriores (`RUN` de línea 4, `RUN` de línea 5, `RUN` de línea 6) también se reconstruyen.
- **Tiempo:** El tiempo sería la suma de los `RUN` posteriores: 90 s (apt-get) + 120 s (pip install) = 210 segundos. La capa 6 es despreciable.
- **Reordenamiento:** El principio es poner las instrucciones que cambian con menos frecuencia al principio.

    FROM python:3.12-slim
    WORKDIR /code
    RUN apt-get update && apt-get install -y gcc libpq-dev
    COPY requirements.txt .
    RUN pip install -r requirements.txt
    COPY . .
    RUN rm -rf /var/lib/apt/lists/*
    CMD ["uvicorn", "app.main:app", "--host", "0.0.0.0", "--port", "8000"]

Con este orden, un cambio en `app/main.py` solo invalida la caché desde el paso 6 en adelante. El tiempo de reconstrucción sería casi instantáneo, < 5 segundos.

**(b) Explique por qué la línea 6 no reduce el tamaño de la imagen y corríjala.**

- **Explicación:** Docker crea una capa por cada instrucción. La línea 4 crea una capa con los archivos de `apt-get`. La línea 6 crea una nueva capa que "elimina" esos archivos, pero la capa original de la línea 4 sigue existiendo en la imagen final. El espacio no se recupera.
- **Corrección:** Se deben combinar los comandos en una sola instrucción `RUN` usando `&&` para que todo se ejecute en una única capa.

    RUN apt-get update && apt-get install -y gcc libpq-dev \
        && rm -rf /var/lib/apt/lists/*

**(c) Con la forma shell de CMD, `docker stop` tarda siempre unos 10 s en detener el contenedor. Explique la causa y corríjala.**

- **Causa (Problema del PID 1):** La forma shell (`CMD comando arg1`) ejecuta el comando a través de `/bin/sh -c`, por lo que el proceso `sh` se convierte en el PID 1 del contenedor. `sh` no reenvía las señales (como SIGTERM que envía `docker stop`) al proceso hijo (`uvicorn`). Docker espera 10 segundos y luego envía SIGKILL para forzar la detención.
- **Corrección (forma exec):** Usar la forma exec `CMD ["comando", "arg1"]` para que `uvicorn` se convierta directamente en el PID 1 y pueda recibir la señal SIGTERM.

    CMD ["uvicorn", "app.main:app", "--host", "0.0.0.0", "--port", "8000"]

**(d) Proponga una construcción multietapa (multi-stage) que elimine gcc de la imagen final, y un `.dockerignore` mínimo.**

    # Etapa 1: "builder"
    FROM python:3.12-slim AS builder
    WORKDIR /code
    RUN apt-get update && apt-get install -y gcc libpq-dev
    COPY requirements.txt .
    RUN pip install --no-cache-dir --prefix="/install" -r requirements.txt

    # Etapa 2: "final"
    FROM python:3.12-slim
    WORKDIR /code
    COPY --from=builder /install /usr/local
    COPY . .
    CMD ["uvicorn", "app.main:app", "--host", "0.0.0.0", "--port", "8000"]

`.dockerignore` mínimo:

    __pycache__/
    *.pyc
    .git/
    .venv/
    Dockerfile

---

### Ejercicio 2.2. Reparto de CPU con cgroups

En un anfitrión con 2 núcleos se ejecutan tres contenedores intensivos en CPU: A con `--cpu-shares 1024`, B con `2048` y C con `512`.

**(a) Si los tres procesos son multihilo y siempre tienen trabajo, ¿qué fracción de núcleo recibe cada uno?**

- La suma de los cpu-shares es 1024 + 2048 + 512 = 3584.
- La fracción de CPU total (2 núcleos) para cada uno es proporcional a su peso:
  - A: (1024 / 3584) × 2 núcleos = 0.2857 × 2 ≈ **0.57 núcleos**.
  - B: (2048 / 3584) × 2 núcleos = 0.5714 × 2 ≈ **1.14 núcleos**.
  - C: (512 / 3584) × 2 núcleos = 0.1428 × 2 ≈ **0.29 núcleos**.

**(b) Repita el cálculo si cada proceso es de un solo hilo.**

- Cada proceso de un solo hilo puede usar como máximo 1 núcleo. La contención ocurre en cada núcleo por separado.
- **Reparto de 2 núcleos:** Un núcleo lo usará B (que tiene el peso más alto). El otro núcleo será compartido por A y C.
  - **Núcleo 1:** B lo acapara por completo. → B recibe 1 núcleo.
  - **Núcleo 2:** Compartido entre A y C. La proporción entre ellos es 1024:512 = 2:1.
    - Fracción de A en este núcleo: 2/3. → A recibe 2/3 de núcleo (≈ 0.67).
    - Fracción de C en este núcleo: 1/3. → C recibe 1/3 de núcleo (≈ 0.33).
- **Resumen:** B usa 1 núcleo entero, A y C se reparten el otro núcleo en proporción 2:1.

**(c) ¿Qué recibe A si B y C están ociosos? Compare con `--cpus 0.5`.**

- Si B y C están ociosos, no hay contención. A puede usar todos los recursos que necesite. Como es multihilo (asumimos por el contexto de la parte 'a'), A puede usar ambos núcleos (2.0 núcleos). Los cpu-shares solo actúan bajo contención.
- Con `--cpus 0.5`, A estaría limitado a usar como máximo 0.5 núcleos, independientemente de si hay otros procesos ociosos o no. `--cpus` es un límite duro, mientras que `cpu-shares` es un peso relativo que solo se aplica en disputa.

**(d) Escriba los valores de `--cpu-period` y `--cpu-quota` equivalentes a `--cpus 1.5`.**

- `--cpus 1.5` significa que el contenedor puede usar 1.5 núcleos de CPU por segundo.
- El `--cpu-period` por defecto es de 100,000 microsegundos (100 ms).
- El `--cpu-quota` es la cantidad de tiempo de CPU que el contenedor puede consumir en ese período. Para 1.5 núcleos, necesitará 1.5 veces el período.
- `cpu-quota = 1.5 × 100,000 = 150,000`
- **Respuesta:** `--cpu-period=100000` y `--cpu-quota=150000`.

---

### Ejercicio 2.3. Planificación de memoria y bin packing

Un servicio corre con Gunicorn y 4 workers Uvicorn. Cada worker usa 150 MB en estado estable y el proceso maestro 60 MB.

**(a) Proponga un límite `--memory` con un margen de 25% y explique qué ocurre si el contenedor lo rebasa.**

- **Memoria base:** (4 workers × 150 MB) + 60 MB (maestro) = 660 MB.
- **Límite con margen del 25%:** 660 MB × 1.25 = 825 MB. Se puede redondear a 850 MB para tener un número más limpio.
- **¿Qué ocurre si lo rebasa?:** Si el contenedor intenta usar más memoria que el límite duro (`-m`), el kernel de Linux activará el **OOM Killer** (Out-Of-Memory Killer) y terminará el proceso principal del contenedor (PID 1) para liberar memoria. Como resultado, el contenedor se detendrá abruptamente. Si está gestionado por un orquestador como Docker Swarm o Kubernetes, este detectará la salida y reiniciará el contenedor automáticamente.

**(b) El clúster tiene nodos de 4 GB, de los cuales 0.5 GB están reservados para el SO y el agente. ¿Cuántas réplicas caben por nodo? ¿Cuántos nodos se necesitan para 14 réplicas, si debe sobrevivir la caída de un nodo sin perder capacidad?**

- **Memoria disponible por nodo:** 4 GB − 0.5 GB = 3.5 GB = 3500 MB.
- **Réplicas por nodo:** 3500 MB / 850 MB/réplica = 4.11. Cabe un máximo de **4 réplicas por nodo**.
- **Nodos para 14 réplicas (sin tolerancia a fallos):** 14 / 4 = 3.5, por lo que se necesitan **4 nodos**. La distribución sería 4, 4, 4, 2.
- **Nodos para 14 réplicas (tolerando la caída de 1 nodo):** Si cae un nodo, perdemos su capacidad (4 réplicas). Las 10 réplicas restantes deben ser capaces de correr en los nodos restantes, y aún así necesitamos tener capacidad para las 14.
  - La capacidad total de N nodos debe ser suficiente para 14 réplicas + la capacidad de un nodo completo para tolerar su fallo.
  - Capacidad de 1 nodo = 4 réplicas.
  - Capacidad necesaria = 14 réplicas + 4 réplicas (por el nodo perdido) = 18 réplicas de capacidad.
  - Nodos necesarios = 18 / 4 = 4.5. Se necesitan **5 nodos**.
  - **Verificación:** Con 5 nodos, tenemos capacidad para 20 réplicas. Si cae 1 nodo, quedan 4 nodos con capacidad para 16 réplicas, lo cual es suficiente para las 14 réplicas del servicio.

**(c) Grubor advierte sobre el "efecto cascada" de aumentar las asignaciones de recursos. Explíquelo con este ejemplo si el límite sube a 1 GB.**

- El "efecto cascada" se refiere a cómo un pequeño aumento en los requisitos de recursos de un solo servicio puede tener un impacto desproporcionado en la infraestructura general.
- **Ejemplo:** Si el límite de memoria sube de 850 MB a 1 GB (1024 MB):
  - Réplicas por nodo: 3500 MB / 1024 MB/réplica = 3.41. Ahora solo caben **3 réplicas por nodo** (antes eran 4).
  - Nuevos nodos necesarios (tolerante a fallos): Para tener 14 réplicas y tolerar la caída de un nodo, necesitamos capacidad para 14 + 3 = 17 réplicas.
  - 17 réplicas / 3 réplicas/nodo = 5.66. Ahora se necesitan **6 nodos**.
- **Conclusión:** Un aumento del 20% en la memoria por réplica (de 850 MB a 1024 MB) provocó un aumento del 20% en el número de nodos necesarios (de 5 a 6). Esto ilustra el efecto cascada: un cambio pequeño en la configuración de un servicio puede llevar a un aumento significativo en el costo y la complejidad de la infraestructura subyacente.

---

### Ejercicio 2.4. Volúmenes y permisos UID/GID

Una imagen ejecuta su proceso como `USER app`, que tiene UID 1000. El operador ejecuta:

    docker run -v /srv/uploads:/data/uploads mi-api:1.0

El directorio `/srv/uploads` del anfitrión pertenece a `root:root` con permisos 755.

**(a) Explique la causa en términos de UID numéricos.**

- La API se ejecuta con el UID 1000. Al intentar escribir en el directorio `/data/uploads` (que es un montaje bind del host `/srv/uploads`), el kernel de Linux comprueba los permisos basándose en los UID/GID numéricos. El directorio del host es propiedad del UID 0 (root) y tiene permisos 755 (`rwxr-xr-x`). Esto significa que solo el UID 0 puede escribir. Como el proceso de la API tiene UID 1000, no tiene permiso de escritura, de ahí el `Permission denied`.

**(b) Proponga dos correcciones adecuadas y explique por qué `chmod 777` es una mala corrección.**

- **Corrección 1:** Cambiar el propietario del directorio en el host al UID 1000.

      sudo chown 1000:1000 /srv/uploads

- **Corrección 2:** Ejecutar el contenedor especificando un UID que tenga permisos en el host. Por ejemplo, si el usuario que ejecuta Docker en el host tiene UID 1001 y es dueño de un directorio, se puede usar `-u 1001` (si la imagen lo soporta). O, más común, cambiar los permisos del directorio en el host para permitir la escritura al grupo o a otros.
- **Por qué `chmod 777` es malo:** `chmod 777` otorga permisos de lectura, escritura y ejecución a todos los usuarios del sistema. Esto es un riesgo de seguridad crítico. Cualquier proceso o usuario en el host podría leer, modificar o borrar los archivos subidos, lo que podría llevar a la exposición de datos, corrupción o ejecución de código malicioso. Viola el principio de mínimo privilegio.

**(c) Por qué el problema no ocurre si se usa un volumen nombrado vacío en lugar del montaje bind, siempre que la imagen ya contenga `/data/uploads` con dueño `app`.**

- Cuando se monta un volumen nombrado vacío, Docker copia el contenido y los permisos del directorio de la imagen (`/data/uploads`) al nuevo volumen. Como en la imagen ese directorio ya es propiedad del usuario `app` (UID 1000), el volumen nombrado heredará esa propiedad. Por lo tanto, el proceso con UID 1000 tendrá permiso de escritura.

---

### Ejercicio 2.5. Depuración de un Deployment y Service en Kubernetes

**Manifiesto con errores:**

    apiVersion: apps/v1
    kind: Deployment
    metadata: { name: api }
    spec:
      replicas: 3
      selector: { matchLabels: { app: api-web } }

> **Nota:** El PDF de la guía termina aquí (página 12). Los ejercicios restantes de la sección 2.5 (partes b, c, etc.) y las secciones 3 y 4 no aparecen en el archivo original, por lo que no se incluyeron en esta conversión.

---

**Fin de la guía (contenido parcial: Ejercicios 1.1 a 2.5).**
