# Fullstack CRUD App

Aplicación Full-Stack para gestión de Clientes y Órdenes. Backend con API REST en Laravel, frontend con Bootstrap 5 y JavaScript vanilla consumiendo el API.

---

## Stack

- **Backend:** PHP 8.2, Laravel 12
- **Frontend:** Bootstrap 5, JavaScript (fetch API)
- **BD:** SQLite (default) / MySQL
- **Servidor:** `php artisan serve`

---

## Requisitos

- PHP >= 8.2 (`pdo_sqlite`, `mbstring`, `fileinfo`, `openssl`, `curl`)
- Composer
- Git

---

## Instalación

### 1. Clonar

```bash
git clone <URL_DEL_REPOSITORIO>
cd fullstack-crud-app
```

### 2. Dependencias

```bash
composer install
```

### 3. Entorno

```bash
cp .env.example .env
php artisan key:generate
```

Si se quiere usar MySQL en vez de SQLite, editar las variables `DB_*` en `.env`.

### 4. Base de datos

```bash
php artisan migrate
```

### 5. Backend (API REST)

```bash
php artisan serve
```

Levanta el servidor en **http://127.0.0.1:8000**. Endpoints:

- `http://127.0.0.1:8000/api/customers` — CRUD de Clientes
- `http://127.0.0.1:8000/api/orders` — CRUD de Órdenes

### 6. Frontend

No necesita un paso extra. Se sirve desde el mismo servidor Laravel. Con el backend corriendo, abrir:

| URL | Página |
|-----|--------|
| `http://127.0.0.1:8000/` | Inicio |
| `http://127.0.0.1:8000/customers` | CRUD de Clientes |
| `http://127.0.0.1:8000/orders` | CRUD de Órdenes |

> No se necesita `npm install` ni `npm run dev`. Bootstrap se carga por CDN y la comunicación con el API se hace con `fetch()`.

---

## Estructura

```
app/
├── Http/Controllers/Api/
│   ├── CustomerApiController.php
│   └── OrderApiController.php
├── Models/
│   ├── Customer.php
│   └── Order.php
routes/
├── api.php
├── web.php
resources/views/
├── layouts/app.blade.php
├── home.blade.php
├── customers/index.blade.php
├── orders/index.blade.php
database/migrations/
├── ..._create_customers_table.php
├── ..._create_orders_table.php
```

---

## Entidades

### Customer (Cliente)

| Campo      | Tipo      | Descripción                          |
|------------|-----------|--------------------------------------|
| id         | integer   | Identificador único (auto-increment) |
| full_name  | string    | Nombre completo del cliente          |
| email      | string    | Correo electrónico (único)           |
| phone      | string    | Teléfono (opcional)                  |
| is_active  | boolean   | Estado activo/inactivo (default: true)|
| created_at | timestamp | Fecha de creación                    |
| updated_at | timestamp | Fecha de última actualización        |

### Order (Orden)

| Campo        | Tipo       | Descripción                                  |
|--------------|------------|----------------------------------------------|
| id           | integer    | Identificador único (auto-increment)         |
| customer_id  | integer    | FK → customers.id (cascade on delete)        |
| order_number | string     | Número de orden (único)                      |
| status       | enum       | Estado: `CREATED`, `PAID`, `CANCELLED`       |
| total_amount | decimal    | Monto total (10,2)                           |
| notes        | string     | Notas adicionales (opcional)                 |
| created_at   | timestamp  | Fecha de creación                            |
| updated_at   | timestamp  | Fecha de última actualización                |

**Relación:** Customer 1:N Order. Cascade on delete.

---

## API REST

Base: `http://127.0.0.1:8000/api`

### Customers

| Método   | Endpoint              | Descripción                              |
|----------|-----------------------|------------------------------------------|
| `GET`    | `/api/customers`      | Listar clientes (soporta `?search=`)     |
| `POST`   | `/api/customers`      | Crear un nuevo cliente                   |
| `GET`    | `/api/customers/{id}` | Obtener detalle de un cliente            |
| `PUT`    | `/api/customers/{id}` | Actualizar un cliente                    |
| `DELETE` | `/api/customers/{id}` | Eliminar un cliente                      |

### Orders

| Método   | Endpoint            | Descripción                                          |
|----------|---------------------|------------------------------------------------------|
| `GET`    | `/api/orders`       | Listar órdenes (soporta `?search=` y `?status=`)    |
| `POST`   | `/api/orders`       | Crear una nueva orden                                |
| `GET`    | `/api/orders/{id}`  | Obtener detalle de una orden                         |
| `PUT`    | `/api/orders/{id}`  | Actualizar una orden                                 |
| `DELETE` | `/api/orders/{id}`  | Eliminar una orden                                   |

### Ejemplos cURL

```bash
# Listar todos los clientes
curl http://127.0.0.1:8000/api/customers

# Crear un cliente
curl -X POST http://127.0.0.1:8000/api/customers \
  -H "Content-Type: application/json" \
  -d '{"full_name":"Juan Pérez","email":"juan@example.com","phone":"3001234567","is_active":true}'

# Crear una orden
curl -X POST http://127.0.0.1:8000/api/orders \
  -H "Content-Type: application/json" \
  -d '{"customer_id":1,"order_number":"ORD-001","status":"CREATED","total_amount":150.50,"notes":"Primera orden"}'
```

---

## Frontend

Bootstrap 5 + JavaScript vanilla. Consume el API REST con `fetch()`.

| URL           | Descripción                                    |
|---------------|------------------------------------------------|
| `/`           | Página de inicio con resumen de endpoints      |
| `/customers`  | CRUD completo de Clientes (tabla + modales)     |
| `/orders`     | CRUD completo de Órdenes (tabla + modales)      |

### Funcionalidades

- Listado con paginación y búsqueda
- Crear/editar registros con modales
- Ver detalle
- Eliminar con confirmación
- Filtro por estado en órdenes
- Select dinámico de clientes al crear órdenes

---

## Autor

Santiago Benitez — Prueba técnica.
