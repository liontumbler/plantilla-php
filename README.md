# 📦 Proyecto Laravel

## 🚀 Instalación e inicio del proyecto

Para ejecutar el proyecto correctamente por primera vez, sigue los siguientes pasos:

### 1. Configurar variables de entorno

Antes de iniciar, debes modificar el archivo `.env` ubicado en la raíz del proyecto.

Configura principalmente los datos de conexión a la base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_base_datos
DB_USERNAME=usuario
DB_PASSWORD=contraseña
```

Ajusta estos valores según la configuración de tu entorno.

### 2. Ejecutar las migraciones

Una vez configurado el archivo `.env`, ejecuta el siguiente comando para crear las tablas de la base de datos:

```bash
php artisan migrate
```

Laravel ejecutará todas las migraciones pendientes y creará la estructura necesaria en la base de datos.

### 3. Iniciar el proyecto

Después de ejecutar las migraciones correctamente, inicia el proyecto con:

```bash
composer run dev
```

Este comando inicia los servicios necesarios para trabajar con el proyecto, tanto el backend como el frontend.

Una vez iniciado, podrás acceder a la aplicación desde la dirección local que indique la terminal.

---

## 🗄️ Crear una nueva tabla

Si necesitas agregar una nueva tabla a la base de datos, sigue estos pasos:

### 1. Crear la migración

Ejecuta el siguiente comando, reemplazando `nombre_tabla` por el nombre de la tabla que deseas crear:

```bash
php artisan make:migration create_nombre_tabla_table
```

### 2. Definir la estructura de la tabla

Abre el archivo de migración generado en `database/migrations` y define los campos que tendrá la tabla.

Ejemplo:

```php
public function up(): void
{
    Schema::create('productos', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->text('descripcion')->nullable();
        $table->decimal('precio', 10, 2);
        $table->timestamps();
    });
}
```

### 3. Ejecutar la migración

Guarda los cambios y ejecuta:

```bash
php artisan migrate
```

Con esto, Laravel creará la nueva tabla en la base de datos.

### 4. Revertir una migración (opcional)

Si necesitas deshacer la última migración ejecutada, utiliza:

```bash
php artisan migrate:rollback
```

**Importante:** evita ejecutar `migrate:fresh` en entornos con información importante, ya que elimina todas las tablas y vuelve a crearlas.

---

## 🛠️ Comandos útiles

| Comando | Descripción |
|---|---|
| `php artisan migrate` | Ejecuta las migraciones pendientes. |
| `php artisan migrate:status` | Consulta el estado de las migraciones. |
| `php artisan migrate:rollback` | Revierte el último lote de migraciones. |
| `php artisan make:model Producto -m` | Crea un modelo y su migración. |
| `php artisan make:controller ProductoController` | Crea un controlador. |
| `composer run dev` | Inicia el entorno de desarrollo. |

---

## 📝 Notas importantes

- Verifica que la base de datos exista antes de ejecutar las migraciones.
- No compartas el archivo `.env` en el repositorio.
- Asegúrate de tener instaladas las dependencias del proyecto antes de iniciar.
- Realiza las migraciones antes de comenzar a utilizar la aplicación.