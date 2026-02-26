@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Clientes</h2>
    <button class="btn btn-primary" onclick="openCreateModal()">
        <i class="bi bi-plus-circle"></i> Nuevo Cliente
    </button>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-10">
                <input type="text" id="searchInput" class="form-control" placeholder="Buscar por nombre, email o teléfono...">
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary w-100" onclick="loadCustomers()">
                    <i class="bi bi-search"></i> Buscar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Activo</th>
                        <th>Órdenes</th>
                        <th>Creado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody id="customersTableBody">
                    <tr><td colspan="8" class="text-center py-4 text-muted">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="paginationContainer" class="d-flex justify-content-center mt-4"></div>

<div class="modal fade" id="customerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Nuevo Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="customerId">
                <div class="mb-3">
                    <label for="fullName" class="form-label">Nombre Completo <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="fullName" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="phone">
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="isActive" checked>
                    <label class="form-check-label" for="isActive">Activo</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="saveCustomer()">
                    <i class="bi bi-save"></i> Guardar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-person-lines-fill"></i> Detalle del Cliente</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailContent"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentPage = 1;
    const modal = new bootstrap.Modal(document.getElementById('customerModal'));
    const detailModalEl = new bootstrap.Modal(document.getElementById('detailModal'));

    document.getElementById('searchInput').addEventListener('keypress', e => {
        if (e.key === 'Enter') loadCustomers();
    });

    async function loadCustomers(page = 1) {
        currentPage = page;
        const search = document.getElementById('searchInput').value;
        const params = new URLSearchParams({ page, ...(search && { search }) });

        try {
            const data = await apiRequest(`/customers?${params}`);
            renderTable(data.data);
            renderPagination(data);
        } catch (err) {
            showAlert(err.message, 'danger');
        }
    }

    function renderTable(customers) {
        const tbody = document.getElementById('customersTableBody');
        if (!customers.length) {
            tbody.innerHTML = `<tr><td colspan="8" class="text-center py-5 text-muted">
                <i class="bi bi-inbox" style="font-size:2rem;"></i><br>No se encontraron clientes.</td></tr>`;
            return;
        }
        tbody.innerHTML = customers.map(c => `
            <tr>
                <td>${c.id}</td>
                <td><strong>${c.full_name}</strong></td>
                <td>${c.email}</td>
                <td>${c.phone || '—'}</td>
                <td>${c.is_active
                    ? '<span class="badge bg-success">Sí</span>'
                    : '<span class="badge bg-secondary">No</span>'}</td>
                <td><span class="badge bg-info">${c.orders_count ?? 0}</span></td>
                <td>${new Date(c.created_at).toLocaleDateString('es')}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-outline-info" onclick="showDetail(${c.id})" title="Ver">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-warning" onclick="openEditModal(${c.id})" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteCustomer(${c.id}, '${c.full_name}')" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    function renderPagination(data) {
        const container = document.getElementById('paginationContainer');
        if (data.last_page <= 1) { container.innerHTML = ''; return; }
        let html = '<nav><ul class="pagination">';
        for (let i = 1; i <= data.last_page; i++) {
            html += `<li class="page-item ${i === data.current_page ? 'active' : ''}">
                <a class="page-link" href="#" onclick="loadCustomers(${i}); return false;">${i}</a></li>`;
        }
        html += '</ul></nav>';
        container.innerHTML = html;
    }

    function openCreateModal() {
        document.getElementById('modalTitle').textContent = 'Nuevo Cliente';
        document.getElementById('customerId').value = '';
        document.getElementById('fullName').value = '';
        document.getElementById('email').value = '';
        document.getElementById('phone').value = '';
        document.getElementById('isActive').checked = true;
        modal.show();
    }

    async function openEditModal(id) {
        try {
            const customer = await apiRequest(`/customers/${id}`);
            document.getElementById('modalTitle').textContent = 'Editar Cliente';
            document.getElementById('customerId').value = customer.id;
            document.getElementById('fullName').value = customer.full_name;
            document.getElementById('email').value = customer.email;
            document.getElementById('phone').value = customer.phone || '';
            document.getElementById('isActive').checked = customer.is_active;
            modal.show();
        } catch (err) {
            showAlert(err.message, 'danger');
        }
    }

    async function saveCustomer() {
        const id = document.getElementById('customerId').value;
        const body = {
            full_name: document.getElementById('fullName').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value || null,
            is_active: document.getElementById('isActive').checked,
        };

        try {
            if (id) {
                await apiRequest(`/customers/${id}`, 'PUT', body);
                showAlert('Cliente actualizado exitosamente.');
            } else {
                await apiRequest('/customers', 'POST', body);
                showAlert('Cliente creado exitosamente.');
            }
            modal.hide();
            loadCustomers(currentPage);
        } catch (err) {
            showAlert(err.message, 'danger');
        }
    }

    async function deleteCustomer(id, name) {
        if (!confirm(`¿Estás seguro de eliminar al cliente "${name}"?`)) return;
        try {
            await apiRequest(`/customers/${id}`, 'DELETE');
            showAlert('Cliente eliminado exitosamente.');
            loadCustomers(currentPage);
        } catch (err) {
            showAlert(err.message, 'danger');
        }
    }

    async function showDetail(id) {
        try {
            const c = await apiRequest(`/customers/${id}`);
            let ordersHtml = '<p class="text-muted">Sin órdenes.</p>';
            if (c.orders && c.orders.length) {
                ordersHtml = `<table class="table table-sm"><thead><tr>
                    <th>ID</th><th># Orden</th><th>Estado</th><th>Total</th><th>Fecha</th></tr></thead><tbody>
                    ${c.orders.map(o => `<tr>
                        <td>${o.id}</td>
                        <td>${o.order_number}</td>
                        <td><span class="badge badge-${o.status}">${o.status}</span></td>
                        <td>$${parseFloat(o.total_amount).toFixed(2)}</td>
                        <td>${new Date(o.created_at).toLocaleDateString('es')}</td>
                    </tr>`).join('')}</tbody></table>`;
            }
            document.getElementById('detailContent').innerHTML = `
                <div class="row mb-3">
                    <div class="col-md-6"><small class="text-muted">Nombre</small><p class="fw-bold">${c.full_name}</p></div>
                    <div class="col-md-6"><small class="text-muted">Email</small><p class="fw-bold">${c.email}</p></div>
                    <div class="col-md-6"><small class="text-muted">Teléfono</small><p>${c.phone || '—'}</p></div>
                    <div class="col-md-6"><small class="text-muted">Activo</small><p>${c.is_active ? '<span class="badge bg-success">Sí</span>' : '<span class="badge bg-secondary">No</span>'}</p></div>
                    <div class="col-md-6"><small class="text-muted">Creado</small><p>${new Date(c.created_at).toLocaleString('es')}</p></div>
                </div>
                <h6><i class="bi bi-cart3"></i> Órdenes (${c.orders ? c.orders.length : 0})</h6>
                ${ordersHtml}`;
            detailModalEl.show();
        } catch (err) {
            showAlert(err.message, 'danger');
        }
    }

    // Cargar datos
    loadCustomers();
</script>
@endpush
