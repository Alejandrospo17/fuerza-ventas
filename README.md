# Fuerza Ventas

Proyecto desarrollado con Laravel y Vue.js para la gestión de lotes y vendedores.

La aplicación permite:

- registrar e iniciar sesión
- administrar lotes
- administrar vendedores
- importar vendedores desde una API externa
- asignar vendedores a un lote activo

## Tecnologías usadas

- Laravel
- Vue.js
- PHP
- PostgreSQL
- JavaScript
- SweetAlert2

## Funcionalidades

### Lotes
- crear lotes
- editar lotes
- eliminar lotes
- listar lotes
- filtrar por nombre, dirección, identificador y estatus

Cada lote tiene:
- nombre
- dirección
- identificador único
- estatus activo/inactivo

### Vendedores
- crear vendedores
- editar vendedores
- eliminar vendedores
- listar vendedores
- filtrar por nombre, username, correo, teléfono, sitio web y lote

Cada vendedor:
- debe estar asignado a un lote
- solo puede pertenecer a un lote activo

### Importación de vendedores
Se consume la API pública:

`https://jsonplaceholder.typicode.com/users`

Los usuarios obtenidos se importan como vendedores y se guardan en la base de datos local, asignándolos al lote seleccionado.

## Reglas de negocio

- el identificador del lote es único
- un vendedor debe pertenecer obligatoriamente a un lote existente
- un vendedor solo puede pertenecer a un lote activo
- no se puede eliminar un lote si tiene vendedores asignados

## Estructura general

### Backend
- controladores API para lotes y vendedores
- requests de validación
- modelos
- servicio para importar vendedores desde API externa

### Frontend
- componentes Vue separados por módulos
- módulo de lotes
- módulo de vendedores
- modales para crear y editar
- filtros y buscadores
- alertas con SweetAlert

## Endpoint extra

Se agregó este endpoint para obtener los vendedores de un lote específico:

`GET /api/lots/{lot}/vendors`

## Instalación

1. Clonar el repositorio

```bash
git clone https://github.com/Alejandrospo17/fuerza-ventas.git
cd fuerza-ventas
```

2. Instalar dependencias de PHP

```bash
composer install
```

3. Instalar dependencias de Node

```bash
npm install
```

4. Crear el archivo `.env`

```bash
cp .env.example .env
```

En Windows:

```bash
copy .env.example .env
```

5. Configurar la base de datos en el archivo `.env`

Ejemplo:

```env
APP_NAME="Fuerza Ventas"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=fuerza_ventas
DB_USERNAME=postgres
DB_PASSWORD=password
```

6. Generar la key de Laravel

```bash
php artisan key:generate
```

7. Ejecutar migraciones

```bash
php artisan migrate
```

8. Levantar el servidor

```bash
php artisan serve
```

9. Levantar Vite

```bash
npm run dev
```

## Uso

- entrar a `http://localhost:8000`
- registrar un usuario
- iniciar sesión
- crear lotes
- crear o importar vendedores
- administrar la información desde el dashboard

## Notas

- La importación de vendedores se maneja en un servicio llamado `VendorImportService`
- La relación entre lotes y vendedores se controla también desde la base de datos
- El frontend está montado con Vue dentro del dashboard Blade
- Se implementó caché en la importación de vendedores para evitar llamadas repetidas a la API externa durante 30 minutos.

## Autor

Prueba técnica realizada por Alejandro Sevilla