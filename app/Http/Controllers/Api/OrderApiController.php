<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderApiController extends Controller
{
    /**
     * GET /api/orders
     * Listado de órdenes con filtro opcional.
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $orders = Order::with('customer:id,full_name,email')
            ->when($search, function ($query, $search) {
                return $query->where('order_number', 'like', "%{$search}%")
                             ->orWhere('notes', 'like', "%{$search}%")
                             ->orWhereHas('customer', function ($q) use ($search) {
                                 $q->where('full_name', 'like', "%{$search}%");
                             });
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json($orders);
    }

    /**
     * POST /api/orders
     * Crear una nueva orden.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id'  => 'required|exists:customers,id',
            'order_number' => 'required|string|max:50|unique:orders,order_number',
            'status'       => 'sometimes|in:CREATED,PAID,CANCELLED',
            'total_amount' => 'required|numeric|min:0',
            'notes'        => 'nullable|string|max:500',
        ]);

        $order = Order::create($validated);
        $order->load('customer:id,full_name,email');

        return response()->json([
            'message' => 'Orden creada exitosamente.',
            'data'    => $order,
        ], 201);
    }

    /**
     * GET /api/orders/{id}
     * Obtener una orden específica.
     */
    public function show(Order $order): JsonResponse
    {
        $order->load('customer');

        return response()->json($order);
    }

    /**
     * PUT /api/orders/{id}
     * Actualizar una orden existente.
     */
    public function update(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'customer_id'  => 'required|exists:customers,id',
            'order_number' => 'required|string|max:50|unique:orders,order_number,' . $order->id,
            'status'       => 'required|in:CREATED,PAID,CANCELLED',
            'total_amount' => 'required|numeric|min:0',
            'notes'        => 'nullable|string|max:500',
        ]);

        $order->update($validated);

        return response()->json([
            'message' => 'Orden actualizada exitosamente.',
            'data'    => $order->fresh()->load('customer:id,full_name,email'),
        ]);
    }

    /**
     * DELETE /api/orders/{id}
     * Eliminar una orden.
     */
    public function destroy(Order $order): JsonResponse
    {
        $order->delete();

        return response()->json([
            'message' => 'Orden eliminada exitosamente.',
        ]);
    }
}
