# Fullstack CRUD App

Aplicación Full-Stack para gestión de Clientes y Órdenes. Backend con API REST en Laravel, frontend con Bootstrap 5 y JavaScript vanilla consumiendo el API.

## Características

✅ **CRUD completo** de Clientes (Crear, Leer, Actualizar, Eliminar)  
✅ **CRUD completo** de Órdenes con relación a Clientes  
✅ **API REST** con endpoints JSON  
✅ **Interfaz web responsive** con Bootstrap 5  
✅ **Sin compilación frontend** - todo funciona directamente  
✅ **Base de datos SQLite** (fácil de probar sin configuración)

---

## Stack Tecnológico

- **Backend:** Laravel 12 con PHP 8.2+
- **Frontend:** Bootstrap 5 + JavaScript Vanilla
- **Base de datos:** SQLite (configuración por defecto)
- **API:** REST con respuestas JSON
- **Servidor de desarrollo:** `php artisan serve`

---

## Requisitos del Sistema

- **PHP** >= 8.2 (con extensiones: `pdo_sqlite`, `mbstring`, `fileinfo`, `openssl`, `curl`)
- **Composer** (gestor de dependencias de PHP)
- **Git**

> El proyecto usa **SQLite** por defecto, por lo que no necesitas instalar MySQL ni PostgreSQL.

---

## Instalación y Despliegue

### 1. Clonar el repositorio

```bash
git clone https://github.com/sbenitezreyes/fullstack-crud-app.git
cd fullstack-crud-app
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar entorno

```bash
cp .env.example .env
php artisan key:generate
```

> **Nota:** Por defecto usa SQLite (no requiere configuración adicional). Si deseas usar MySQL, edita las variables `DB_*` en `.env`.

### 4. Crear la base de datos

```bash
php artisan migrate
```

Esto creará automáticamente:
- Tabla `customers` (id, full_name, email, phone, is_active, timestamps)
- Tabla `orders` (id, customer_id, order_number, status, total_amount, notes, timestamps)

### 5. Iniciar el servidor

```bash
php artisan serve
```

La aplicación estará disponible en **http://127.0.0.1:8000**

---

## Uso de la Aplicación

### Frontend (Interfaz Web)

Con el servidor corriendo, abre en tu navegador:

| URL | Descripción |
|-----|-------------|
| `http://127.0.0.1:8000/` | Página de inicio |
| `http://127.0.0.1:8000/customers` | Gestión de Clientes (listar, crear, editar, eliminar) |
| `http://127.0.0.1:8000/orders` | Gestión de Órdenes (listar, crear, editar, eliminar) |

> **Nota:** No necesitas `npm install` ni `npm run dev`. Bootstrap se carga por CDN y todo funciona con JavaScript vanilla.

### API REST (Endpoints)

#### Clientes

- `GET /api/customers` - Listar todos los clientes
- `POST /api/customers` - Crear cliente (JSON: `{name, email, phone}`)
- `GET /api/customers/{id}` - Obtener un cliente
- `PUT /api/customers/{id}` - Actualizar cliente
- `DELETE /api/customers/{id}` - Eliminar cliente

#### Órdenes

- `GET /api/orders` - Listar todas las órdenes
- `POST /api/orders` - Crear orden (JSON: `{customer_id, product, quantity, total}`)
- `GET /api/orders/{id}` - Obtener una orden
- `PUT /api/orders/{id}` - Actualizar orden
- `DELETE /api/orders/{id}` - Eliminar orden

### Ejemplos de Prueba (usando curl)

**Crear un cliente:**
```bash
curl -X POST http://127.0.0.1:8000/api/customers \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"full_name":"Juan Pérez","email":"juan@example.com","phone":"3001234567","is_active":true}'
```

**Listar clientes:**
```bash
curl http://127.0.0.1:8000/api/customers
```

**Crear una orden:**
```bash
curl -X POST http://127.0.0.1:8000/api/orders \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"customer_id":1,"order_number":"ORD-001","status":"CREATED","total_amount":150.50,"notes":"Primera orden"}'
```

**Listar órdenes:**
```bash
curl http://127.0.0.1:8000/api/orders
```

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
