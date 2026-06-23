<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // استقبال طلب جديد من الـ Checkout
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'    => 'required|string',
            'customer_email'   => 'required|email',
            'customer_phone'   => 'required|string',
            'address'          => 'required|string',
            'items'            => 'required|array',
            'items.*.name'     => 'required|string',
            'items.*.price'    => 'required|numeric',
            'items.*.quantity' => 'required|integer',
            'total'            => 'required|numeric',
        ]);

        $order = Order::create($validated);

        return response()->json([
            'message' => 'تم استلام الطلب بنجاح',
            'order'   => $order,
        ], 201);
    }

    // جلب كل الطلبات للـ Dashboard
    public function index(Request $request)
    {
        $orders = Order::query()
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10);

        return response()->json($orders);
    }

    // تغيير حالة الطلب
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return response()->json([
            'message' => 'تم تحديث الحالة',
            'order'   => $order,
        ]);
    }
}