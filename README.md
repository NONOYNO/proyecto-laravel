# Proyecto Laravel - Gestión Integral

Este proyecto Laravel incluye tres módulos funcionales independientes para la gestión de productos, categorías y usuarios internos.

## Módulos del Proyecto

### 1. Gestión de Productos (CRUD Completo)
- **Migración**: `nombre`, `precio`, `stock`, `category_id`
- **Controlador**: `ProductController` con métodos: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`
- **Vistas**: index, create, edit, show
- **Rutas**: Resource routes en `web.php`

### 2. Registro y Listado de Categorías
- **Migración**: `nombre`, `descripcion`
- **Controlador**: `CategoryController` con métodos: `index`, `store`
- **Vistas**: index (con formulario de registro y listado)
- **Relación**: Categorías → Productos (opcional)

### 3. Gestión de Usuarios Internos
- **Migración**: `nombre`, `correo`, `rol`
- **Controlador**: `UserAdminController` con métodos: `index`, `create`, `store`
- **Vistas**: index, create
- **Validaciones**: Validaciones básicas en el controlador

## Instalación

1. **Instalar dependencias de Composer:**
   ```bash
   composer install
   ```

2. **Configurar el archivo .env:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configurar la base de datos en `.env`:**
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nombre_de_tu_base_de_datos
   DB_USERNAME=tu_usuario
   DB_PASSWORD=tu_contraseña
   ```

4. **Ejecutar las migraciones:**
   ```bash
   php artisan migrate
   ```

5. **Iniciar el servidor de desarrollo:**
   ```bash
   php artisan serve
   ```

6. **Acceder a la aplicación:**
   Abre tu navegador en: `http://localhost:8000`

## Rutas Disponibles

### Productos
- `GET /products` - Listado de productos
- `GET /products/create` - Formulario de creación
- `POST /products` - Guardar nuevo producto
- `GET /products/{id}` - Ver detalle del producto
- `GET /products/{id}/edit` - Formulario de edición
- `PUT /products/{id}` - Actualizar producto
- `DELETE /products/{id}` - Eliminar producto

### Categorías
- `GET /categories` - Listado y formulario de categorías
- `POST /categories` - Guardar nueva categoría

### Usuarios Internos
- `GET /users-admin` - Listado de usuarios
- `GET /users-admin/create` - Formulario de creación
- `POST /users-admin` - Guardar nuevo usuario

## Estructura del Proyecto

```
mi-proyecto/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── ProductController.php
│   │       ├── CategoryController.php
│   │       └── UserAdminController.php
│   └── Models/
│       ├── Product.php
│       ├── Category.php
│       └── UserAdmin.php
├── database/
│   └── migrations/
│       ├── 2024_01_01_000000_create_categories_table.php
│       ├── 2024_01_01_000001_create_products_table.php
│       └── 2024_01_01_000002_create_user_admins_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── products/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── show.blade.php
│       ├── categories/
│       │   └── index.blade.php
│       ├── users-admin/
│       │   ├── index.blade.php
│       │   └── create.blade.php
│       └── welcome.blade.php
└── routes/
    └── web.php
```

## Características

- ✅ CRUD completo para productos
- ✅ Registro y listado de categorías
- ✅ Gestión básica de usuarios internos
- ✅ Validaciones en controladores
- ✅ Relación opcional entre categorías y productos
- ✅ Interfaz moderna con Bootstrap 5
- ✅ Paginación en listados
- ✅ Mensajes de éxito/error
- ✅ Diseño responsive

## Tecnologías Utilizadas

- Laravel 10
- PHP 8.1+
- Bootstrap 5
- MySQL/MariaDB
- Blade Templates


