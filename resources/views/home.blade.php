@extends('layouts.app')

@section('title', 'Inicio — CRUD App')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 text-center">
        <h1 class="display-4 fw-bold mb-3">
            <i class="bi bi-database-fill-gear text-primary"></i><br>
            Fullstack
        </h1>
        <p class="lead text-muted mb-4">
            Aplicación Full-Stack de gestión de Clientes y Órdenes.<br>
           
        </p>
      
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-people-fill text-primary" style="font-size: 3rem;"></i>
                        <h4 class="mt-3">Clientes</h4>
                        <p class="text-muted">CRUD completo: Listar, Crear, Editar y Eliminar clientes.</p>
                        <p class="small text-muted">API: <code>GET/POST /api/customers</code></p>
                        <a href="/customers" class="btn btn-primary">
                            <i class="bi bi-arrow-right"></i> Ir a Clientes
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-cart-check-fill text-success" style="font-size: 3rem;"></i>
                        <h4 class="mt-3">Órdenes</h4>
                        <p class="text-muted">CRUD completo: Listar, Crear, Editar y Eliminar órdenes.</p>
                        <p class="small text-muted">API: <code>GET/POST /api/orders</code></p>
                        <a href="/orders" class="btn btn-success">
                            <i class="bi bi-arrow-right"></i> Ir a Órdenes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
