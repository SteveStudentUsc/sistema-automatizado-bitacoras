# Sistema Automatizado de Bitácoras para Procesos Industriales

Prototipo Laravel del proyecto de grado. Implementa el registro, la consulta histórica, la modificación controlada, los reportes y la exportación de información de bitácoras industriales, con control de acceso por rol.

## Requisitos

- PHP 8.2 o superior (extensiones `pdo_mysql` o `pdo_sqlite`, `mbstring`, `dom`, `fileinfo`).
- Composer 2.
- MySQL 8 (o SQLite para pruebas rápidas).

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configura la conexión en `.env`. Para usar SQLite en local:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/ruta/completa/database/database.sqlite
```

Crea el archivo `database/database.sqlite` si no existe.

```bash
php artisan migrate --seed
php artisan serve
C:\xampp\php\php.exe -d extension=php_zip.dll artisan serve
```

Abre <http://127.0.0.1:8000>.

## Usuarios de prueba

| Correo | Rol | Contraseña |
|---|---|---|
| admin@bitacoras.test | administrador | password |
| supervisor@bitacoras.test | supervisor | password |
| operario@bitacoras.test | operario | password |

## Módulos implementados

| Módulo | Descripción | Roles |
|---|---|---|
| Autenticación | Ingreso, cierre de sesión y validación de usuario activo | Todos |
| Panel de control | Indicadores de bitácoras, equipos y usuarios | Todos |
| Registro de bitácoras | Formulario validado de novedades por equipo, fecha, turno y tipo | Operario, supervisor, administrador |
| Consulta histórica | Filtros por fecha, equipo, tipo, estado y texto | Todos |
| Modificación controlada | Edición con registro de auditoría por acción | Todos (borrado solo administrador) |
| Reportes | Consolidado por tipo y estado con filtros | Todos |
| Exportación | Descarga CSV con BOM UTF-8 y vista para imprimir | Todos |
| Administración | Gestión de equipos y usuarios/roles | Administrador |

## Roles y permisos

- **administrador:** gestiona usuarios, equipos y bitácoras.
- **supervisor:** consulta el histórico, genera reportes y exporta información.
- **operario:** registra y consulta bitácoras.

El middleware `role` se aplica en `routes/web.php` y devuelve HTTP 403 cuando el rol no tiene permiso.

## Modelo de datos

- `roles` → `users` (1:N)
- `equipos` → `bitacoras` (1:N)
- `users` → `bitacoras` (1:N)
- `bitacoras` → `auditorias` (1:N)

La tabla `bitacoras` tiene una restricción única sobre `(equipo_id, fecha, turno, titulo)` para evitar registros duplicados, una de las fallas detectadas en el procedimiento manual.

## Pruebas

```bash
vendor\bin\phpunit
# En XAMPP local, si php no está en el PATH:
C:\xampp\php\php.exe -d extension=php_zip.dll vendor\bin\phpunit
```

> Nota: en esta instalación el comando `php artisan test` no está disponible; use `phpunit` directamente.

Las pruebas automatizadas cubren autenticación, validación de formularios, registro con auditoría, filtros de consulta, exportación CSV y control de acceso por rol. Resultado verificado: **20 pruebas, 62 aserciones, OK**.

## Relación con el informe

Este prototipo corresponde a la implementación descrita en la sección de metodología del artículo: desarrollo incremental, módulos de autenticación → registro → consulta → reportes/exportación y uso de Kanban como herramienta de apoyo. Los datos de tiempo y errores reportados en los resultados se obtuvieron de las pruebas de este prototipo frente al procedimiento manual.
