<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerApiController extends Controller
{
    /**
     * GET /api/customers
     * Listado de clientes con filtro opcional por texto.
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->input('search');

        $customers = Customer::when($search, function ($query, $search) {
            return $query->where('full_name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
        })
        ->withCount('orders')
        ->orderBy('created_at', 'desc')
        ->paginate(15);

        return response()->json($customers);
    }

    /**
     * POST /api/customers
     * Crear un nuevo cliente.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:customers,email',
            'phone'     => 'nullable|string|max:20',
            'is_active' => 'sometimes|boolean',
        ]);

        $customer = Customer::create($validated);

        return response()->json([
            'message' => 'Cliente creado exitosamente.',
            'data'    => $customer,
        ], 201);
    }

    /**
     * GET /api/customers/{id}
     * Obtener un cliente específico con sus órdenes.
     */
    public function show(Customer $customer): JsonResponse
    {
        $customer->load('orders');
        $customer->loadCount('orders');

        return response()->json($customer);
    }

    /**
     * PUT /api/customers/{id}
     * Actualizar un cliente existente.
     */
    public function update(Request $request, Customer $customer): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:customers,email,' . $customer->id,
            'phone'     => 'nullable|string|max:20',
            'is_active' => 'sometimes|boolean',
        ]);

        $customer->update($validated);

        return response()->json([
            'message' => 'Cliente actualizado exitosamente.',
            'data'    => $customer->fresh(),
        ]);
    }

    /**
     * DELETE /api/customers/{id}
     * Eliminar un cliente.
     */
    public function destroy(Customer $customer): JsonResponse
    {
        $customer->delete();

        return response()->json([
            'message' => 'Cliente eliminado exitosamente.',
        ]);
    }
}
