<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fullstack CRUD App')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: 700; }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,.075); }
        .table th { background-color: #f1f3f5; }
        .badge-CREATED { background-color: #ffc107; color: #212529; }
        .badge-PAID { background-color: #198754; color: #fff; }
        .badge-CANCELLED { background-color: #dc3545; color: #fff; }
        .spinner-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255,255,255,.7); z-index: 9999;
            display: none; align-items: center; justify-content: center;
        }
        .spinner-overlay.active { display: flex; }
    </style>
</head>
<body>

<div class="spinner-overlay" id="loading">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Cargando...</span>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">
            <i class="bi bi-database-fill-gear"></i> CRUD App
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">
                        <i class="bi bi-house-door"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('customers*') ? 'active' : '' }}" href="/customers">
                        <i class="bi bi-people"></i> Clientes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('orders*') ? 'active' : '' }}" href="/orders">
                        <i class="bi bi-cart3"></i> Órdenes
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container mb-5">
    <div id="alert-container"></div>
    @yield('content')
</main>

<footer class="bg-dark text-white text-center py-3 mt-auto">
    <div class="container">
        <small>&copy; {{ date('Y') }} Fullstack CRUD App — Laravel {{ app()->version() }}</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const API_BASE = '/api';

    function showLoading() { document.getElementById('loading').classList.add('active'); }
    function hideLoading() { document.getElementById('loading').classList.remove('active'); }

    function showAlert(message, type = 'success') {
        const container = document.getElementById('alert-container');
        const id = 'alert-' + Date.now();
        container.innerHTML = `
            <div id="${id}" class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`;
        setTimeout(() => { const el = document.getElementById(id); if (el) el.remove(); }, 4000);
    }

    async function apiRequest(url, method = 'GET', body = null) {
        showLoading();
        try {
            const options = {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
            };
            if (body) options.body = JSON.stringify(body);
            const response = await fetch(API_BASE + url, options);
            const data = await response.json();
            if (!response.ok) {
                const errors = data.errors ? Object.values(data.errors).flat().join('<br>') : (data.message || 'Error desconocido');
                throw new Error(errors);
            }
            return data;
        } finally {
            hideLoading();
        }
    }
</script>
@stack('scripts')
</body>
</html>
