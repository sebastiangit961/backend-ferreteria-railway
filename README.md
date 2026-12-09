# FerreteSeba - API

API REST de la tienda online FerreteSeba, desarrollada en Laravel. Provee el catalogo de productos (con busqueda, filtros y ordenamiento), la autenticacion por roles y el CRUD administrativo.

- Backend: https://github.com/wilonchoD/api-ferreteria-laravel
- Frontend: https://github.com/wilonchoD/ferreteSeba

## Tecnologias

- PHP 8.3 o superior
- Laravel 13
- Laravel Sanctum 4 (autenticacion por token)
- Spatie Laravel Permission 8 (roles: Administrador y Cliente)
- MySQL
- Composer

## Instalacion

Requisitos: PHP 8.3 o superior, Composer y una base de datos MySQL.

```bash
git clone https://github.com/wilonchoD/api-ferreteria-laravel.git
cd api-ferreteria-laravel
composer install
cp .env.example .env
php artisan key:generate
```

Configurar la conexion a la base de datos en el archivo `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) y luego:

```bash
php artisan migrate --seed
php artisan serve
```

La API queda en `http://127.0.0.1:8000/api`.

Para reiniciar la base con los datos de ejemplo:

```bash
php artisan migrate:fresh --seed
```

## Endpoints

### Publicos

| Metodo | Ruta | Descripcion |
|---|---|---|
| POST | `/register` | Registro de usuario (rol Cliente) |
| POST | `/login` | Inicio de sesion |
| GET | `/productos` | Listado con filtros |
| GET | `/productos/{id}` | Detalle de un producto |
| GET | `/marcas` y `/marcas/{id}` | Marcas |
| GET | `/categorias`, `/categorias/padre` y `/categorias/{id}` | Categorias |

### Autenticados

| Metodo | Ruta | Rol |
|---|---|---|
| POST | `/logout` | Cualquiera |
| GET | `/user` | Cualquiera |
| POST, PUT, DELETE | `/productos`, `/marcas`, `/categorias` | Administrador |

Las rutas protegidas requieren el header `Authorization: Bearer <token>`.

### Filtros de `GET /productos`

| Parametro | Ejemplo | Descripcion |
|---|---|---|
| `search` | `taladro` | Busqueda por nombre |
| `categoria_id` | `3` | Filtra por categoria (incluye sus subcategorias) |
| `marca_id` | `2` | Filtra por marca |
| `precio_min` | `1000` | Precio minimo |
| `precio_max` | `50000` | Precio maximo |
| `orden` | `precio_asc` o `precio_desc` | Ordenamiento por precio |
| `estado` | `Activo` | Estado del producto |

Ejemplo:

```
GET /api/productos?search=taladro&marca_id=1&orden=precio_asc
```

## Modelo de datos

- `categorias`: jerarquica, con `parent_id` para las subcategorias
- `marcas`
- `productos`: relacionados con una categoria y una marca
- `users`, roles y permisos (Spatie)

## Datos de ejemplo (seeders)

Los seeders crean los roles, dos usuarios, marcas, categorias con subcategorias y productos con imagenes.

| Rol | Email | Clave |
|---|---|---|
| Administrador | admin@tienda.com | password123 |
| Cliente | cliente@tienda.com | password123 |

## Autor

wilonchoD