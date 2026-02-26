@extends('layouts.app')

@section('title', 'Órdenes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-cart3"></i> Órdenes</h2>
    <button class="btn btn-success" onclick="openCreateOrderModal()">
        <i class="bi bi-plus-circle"></i> Nueva Orden
    </button>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" id="searchInput" class="form-control" placeholder="Buscar por # orden, notas o cliente...">
            </div>
            <div class="col-md-4">
                <select id="statusFilter" class="form-select">
                    <option value="">Todos los estados</option>
                    <option value="CREATED">CREATED</option>
                    <option value="PAID">PAID</option>
                    <option value="CANCELLED">CANCELLED</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-success w-100" onclick="loadOrders()">
                    <i class="bi bi-search"></i> Filtrar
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
                        <th># Orden</th>
                        <th>Cliente</th>
                        <th>Estado</th>
                        <th>Monto Total</th>
                        <th>Notas</th>
                        <th>Creado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody id="ordersTableBody">
                    <tr><td colspan="8" class="text-center py-4 text-muted">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="paginationContainer" class="d-flex justify-content-center mt-4"></div>

<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="orderModalTitle">Nueva Orden</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="orderId">
                <div class="mb-3">
                    <label for="customerId" class="form-label">Cliente <span class="text-danger">*</span></label>
                    <select class="form-select" id="customerId" required>
                        <option value="">Seleccionar cliente...</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="orderNumber" class="form-label"># Orden <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="orderNumber" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="totalAmount" class="form-label">Monto Total <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" min="0" class="form-control" id="totalAmount" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="orderStatus" class="form-label">Estado <span class="text-danger">*</span></label>
                        <select class="form-select" id="orderStatus" required>
                            <option value="CREATED">CREATED</option>
                            <option value="PAID">PAID</option>
                            <option value="CANCELLED">CANCELLED</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="notes" class="form-label">Notas</label>
                    <textarea class="form-control" id="notes" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="saveOrder()">
                    <i class="bi bi-save"></i> Guardar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="orderDetailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-receipt"></i> Detalle de Orden</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderDetailContent"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentPage = 1;
    const orderModal = new bootstrap.Modal(document.getElementById('orderModal'));
    const orderDetailModal = new bootstrap.Modal(document.getElementById('orderDetailModal'));

    document.getElementById('searchInput').addEventListener('keypress', e => {
        if (e.key === 'Enter') loadOrders();
    });

    async function loadCustomersForSelect() {
        try {
            const data = await apiRequest('/customers?page=1&per_page=1000');
            const select = document.getElementById('customerId');
            const current = select.value;
            select.innerHTML = '<option value="">Seleccionar cliente...</option>';
            const customers = data.data || data;
            customers.forEach(c => {
                select.innerHTML += `<option value="${c.id}">${c.full_name} (${c.email})</option>`;
            });
            if (current) select.value = current;
        } catch (err) {
            console.error('Error cargando clientes:', err);
        }
    }

    async function loadOrders(page = 1) {
        currentPage = page;
        const search = document.getElementById('searchInput').value;
        const status = document.getElementById('statusFilter').value;
        const params = new URLSearchParams({ page, ...(search && { search }), ...(status && { status }) });

        try {
            const data = await apiRequest(`/orders?${params}`);
            renderOrdersTable(data.data);
            renderPagination(data);
        } catch (err) {
            showAlert(err.message, 'danger');
        }
    }

    function renderOrdersTable(orders) {
        const tbody = document.getElementById('ordersTableBody');
        if (!orders.length) {
            tbody.innerHTML = `<tr><td colspan="8" class="text-center py-5 text-muted">
                <i class="bi bi-inbox" style="font-size:2rem;"></i><br>No se encontraron órdenes.</td></tr>`;
            return;
        }
        tbody.innerHTML = orders.map(o => `
            <tr>
                <td>${o.id}</td>
                <td><strong>${o.order_number}</strong></td>
                <td>${o.customer ? o.customer.full_name : '—'}</td>
                <td><span class="badge badge-${o.status}">${o.status}</span></td>
                <td>$${parseFloat(o.total_amount).toFixed(2)}</td>
                <td>${o.notes || '—'}</td>
                <td>${new Date(o.created_at).toLocaleDateString('es')}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-outline-info" onclick="showOrderDetail(${o.id})" title="Ver">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-warning" onclick="openEditOrderModal(${o.id})" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteOrder(${o.id}, '${o.order_number}')" title="Eliminar">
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
                <a class="page-link" href="#" onclick="loadOrders(${i}); return false;">${i}</a></li>`;
        }
        html += '</ul></nav>';
        container.innerHTML = html;
    }

    async function openCreateOrderModal() {
        document.getElementById('orderModalTitle').textContent = 'Nueva Orden';
        document.getElementById('orderId').value = '';
        document.getElementById('orderNumber').value = '';
        document.getElementById('totalAmount').value = '';
        document.getElementById('orderStatus').value = 'CREATED';
        document.getElementById('notes').value = '';
        document.getElementById('customerId').value = '';
        await loadCustomersForSelect();
        orderModal.show();
    }

    async function openEditOrderModal(id) {
        try {
            await loadCustomersForSelect();
            const order = await apiRequest(`/orders/${id}`);
            document.getElementById('orderModalTitle').textContent = 'Editar Orden';
            document.getElementById('orderId').value = order.id;
            document.getElementById('customerId').value = order.customer_id;
            document.getElementById('orderNumber').value = order.order_number;
            document.getElementById('totalAmount').value = order.total_amount;
            document.getElementById('orderStatus').value = order.status;
            document.getElementById('notes').value = order.notes || '';
            orderModal.show();
        } catch (err) {
            showAlert(err.message, 'danger');
        }
    }

    async function saveOrder() {
        const id = document.getElementById('orderId').value;
        const body = {
            customer_id: parseInt(document.getElementById('customerId').value),
            order_number: document.getElementById('orderNumber').value,
            total_amount: parseFloat(document.getElementById('totalAmount').value),
            status: document.getElementById('orderStatus').value,
            notes: document.getElementById('notes').value || null,
        };

        try {
            if (id) {
                await apiRequest(`/orders/${id}`, 'PUT', body);
                showAlert('Orden actualizada exitosamente.');
            } else {
                await apiRequest('/orders', 'POST', body);
                showAlert('Orden creada exitosamente.');
            }
            orderModal.hide();
            loadOrders(currentPage);
        } catch (err) {
            showAlert(err.message, 'danger');
        }
    }

    async function deleteOrder(id, orderNumber) {
        if (!confirm(`¿Estás seguro de eliminar la orden "${orderNumber}"?`)) return;
        try {
            await apiRequest(`/orders/${id}`, 'DELETE');
            showAlert('Orden eliminada exitosamente.');
            loadOrders(currentPage);
        } catch (err) {
            showAlert(err.message, 'danger');
        }
    }

    async function showOrderDetail(id) {
        try {
            const o = await apiRequest(`/orders/${id}`);
            document.getElementById('orderDetailContent').innerHTML = `
                <div class="row">
                    <div class="col-6 mb-3"><small class="text-muted">ID</small><p class="fw-bold">#${o.id}</p></div>
                    <div class="col-6 mb-3"><small class="text-muted"># Orden</small><p class="fw-bold">${o.order_number}</p></div>
                    <div class="col-6 mb-3"><small class="text-muted">Cliente</small><p class="fw-bold">${o.customer ? o.customer.full_name : '—'}</p></div>
                    <div class="col-6 mb-3"><small class="text-muted">Email Cliente</small><p>${o.customer ? o.customer.email : '—'}</p></div>
                    <div class="col-4 mb-3"><small class="text-muted">Estado</small><p><span class="badge badge-${o.status} fs-6">${o.status}</span></p></div>
                    <div class="col-4 mb-3"><small class="text-muted">Monto Total</small><p class="fw-bold fs-5 text-success">$${parseFloat(o.total_amount).toFixed(2)}</p></div>
                    <div class="col-4 mb-3"><small class="text-muted">Creado</small><p>${new Date(o.created_at).toLocaleString('es')}</p></div>
                    <div class="col-12"><small class="text-muted">Notas</small><p>${o.notes || '—'}</p></div>
                </div>`;
            orderDetailModal.show();
        } catch (err) {
            showAlert(err.message, 'danger');
        }
    }

    // Cargar datos
    loadOrders();
</script>
@endpush
