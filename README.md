# Gestión de Productos

Aplicación web para administrar un catálogo de productos (CRUD): permite Crear, Listar, Editar y Eliminar artículos de un inventario.

Está desarrollada en PHP 8.4 nativo, con Programación Orientada a Objetos, arquitectura Modelo-Vista-Controlador y Microsoft SQL Server como base de datos.

Hay dos formas de ejecutarla:

- **Opción A, con Docker:** incluye PHP y SQL Server; es la más rápida.
- **Opción B, sin Docker:** usa el SQL Server con SMSS si ya se encuentra instalado.

## Opción A: con Docker

### Requisitos

- [Git](https://git-scm.com/)
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) encendido, con al menos 4 GB de memoria y 4 GB libres en disco
- Puertos `8080` y `1433` libres

No hace falta instalar PHP ni SQL Server: ambos se ejecutan en contenedores. En una Mac con Apple Silicon, activa la emulación con Rosetta en los ajustes de Docker Desktop.

### Instalación y ejecución

1. Clona el repositorio y entra en la carpeta:

   ```bash
   git clone https://github.com/JorgeRmrzO/gestion-productos.git
   cd gestion-productos
   ```

2. Crea el archivo de configuración:

   ```bash
   cp .env.example .env
   ```

   Cambia `DB_PASSWORD` en `.env` antes de continuar. Usa 8 caracteres o más, con mayúsculas, minúsculas y números, sin `$`, comillas ni espacios.

3. Levanta los contenedores. La primera vez descarga las imágenes y puede tardar varios minutos:

   ```bash
   docker compose up -d --build --wait
   ```

   Al usar la imagen de SQL Server aceptas la [licencia de Microsoft](https://go.microsoft.com/fwlink/?linkid=857698).

4. Crea la base de datos con sus 5 registros de prueba:

   ```bash
   docker compose exec sqlserver bash -c '/opt/mssql-tools18/bin/sqlcmd -C -b -f 65001 -S localhost -U sa -P "$MSSQL_SA_PASSWORD" -i /database/inventario.sql'
   ```

5. Abre <http://localhost:8080>.

Para detener la aplicación sin perder los datos:

```bash
docker compose stop
```

## Opción B: con tu propio SQL Server y SSMS, sin Docker

Estos pasos son para Windows de 64 bits, con Git, SQL Server y SQL Server Management Studio (SSMS) ya instalados. Los comandos funcionan en el Símbolo del sistema (`cmd`) y en PowerShell.

### 1. Crear la base de datos

1. Clona el repositorio:

   ```bat
   git clone https://github.com/JorgeRmrzO/gestion-productos.git
   cd gestion-productos
   ```

2. En SSMS, conéctate a tu servidor.
3. Abre `database/inventario.sql` en **Archivo > Abrir > Archivo** y presiona **F5**. El script crea la base `InventarioExamen`, la tabla `Productos` y 5 registros de prueba.
4. Comprueba el resultado:

   ```sql
   SELECT * FROM InventarioExamen.dbo.Productos;
   ```

### 2. Crear el usuario de la aplicación

La aplicación entra con usuario y contraseña, no con autenticación de Windows.

1. En SSMS, haz clic derecho en el servidor y abre **Propiedades > Seguridad**. Selecciona **Modo de autenticación de Windows y SQL Server**. Si lo cambiaste, reinicia el servicio de SQL Server.
2. Ejecuta esto en una consulta nueva, con una contraseña propia:

   ```sql
   CREATE LOGIN gestion_app WITH PASSWORD = N'EscribeUnaClave1', DEFAULT_DATABASE = InventarioExamen;
   GO
   USE InventarioExamen;
   CREATE USER gestion_app FOR LOGIN gestion_app;
   ALTER ROLE db_datareader ADD MEMBER gestion_app;
   ALTER ROLE db_datawriter ADD MEMBER gestion_app;
   ```

### 3. Instalar PHP y el driver

1. Descarga [PHP 8.4 para Windows](https://windows.php.net/download/), versión **x64 Non Thread Safe**, y descomprímelo en `C:\php`.
2. Instala [ODBC Driver 18 para SQL Server](https://learn.microsoft.com/es-es/sql/connect/odbc/download-odbc-driver-for-sql-server) (x64).
3. Descarga [pdo_sqlsrv 5.13.3 para PHP 8.4](https://windows.php.net/downloads/pecl/releases/pdo_sqlsrv/5.13.3/php_pdo_sqlsrv-5.13.3-8.4-nts-vs17-x64.zip) y copia `php_pdo_sqlsrv.dll` en `C:\php\ext`.
4. En `C:\php`, copia `php.ini-development` como `php.ini` y agrega estas líneas al final:

   ```ini
   extension_dir = "C:\php\ext"
   extension=mbstring
   extension=pdo_sqlsrv
   ```

5. Comprueba que aparezcan `mbstring` y `pdo_sqlsrv`:

   ```bat
   C:\php\php.exe -m
   ```


### 4. Ejecutar la aplicación

1. En la carpeta del proyecto, crea el archivo de configuración:

   ```bat
   copy .env.example .env
   ```

2. Edita `.env` con los datos de tu servidor. `DB_SERVER` es el mismo nombre que usas para conectarte en SSMS, por ejemplo `localhost` o `localhost\SQLEXPRESS`:

   ```
   DB_SERVER=localhost
   DB_NAME=InventarioExamen
   DB_USER=gestion_app
   DB_PASSWORD=EscribeUnaClave1
   ```

3. Inicia la aplicación desde la carpeta del proyecto:

   ```bat
   C:\php\php.exe -S localhost:8080 -t public
   ```

4. Abre <http://localhost:8080>. Para detener la aplicación, presiona **Ctrl + C**.

## Estructura MVC

| Carpeta | Responsabilidad |
|---|---|
| `models/` | `Producto` valida los datos y `ProductoRepository` contiene todo el SQL |
| `views/` | Pantallas HTML, sin SQL ni lógica de negocio |
| `controllers/` | Reciben la petición, usan el modelo y eligen la vista |
| `config/` | Conexión a SQL Server, rutas y carga de clases |
| `public/` | Entrada única de la aplicación y estilos; es la única carpeta visible desde el navegador |
| `database/` | Script de la base `InventarioExamen` |

Las consultas usan queries preparadas con PDO para prevenir inyección SQL.

