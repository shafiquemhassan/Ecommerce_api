<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id'
        ]);

        $order = Order::find($validated['order_id']);

       
        if ($order->user_id !== $request->user()->id) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($order->status === 'paid') {
            return response()->json(['status' => false, 'message' => 'Order already paid'], 400);
        }

        
        $mockIntentId = 'pi_' . Str::random(12); 

        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'stripe',
            'payment_intent_id' => $mockIntentId,
            'amount' => $order->total_amount,
            'status' => 'success', 
        ]);

        
        $order->update(['status' => 'paid']);

        return response()->json([
            'status' => true,
            'message' => 'Payment successful (mock)',
            'payment' => $payment,
            'order' => $order->load('items.product')
        ], 201);
    }

    
    public function index(Request $request)
    {
        $payments = Payment::whereHas('order', function ($q) use ($request) {
            $q->where('user_id', $request->user()->id);
        })->with('order.items.product')->latest()->get();

        return response()->json([
            'status' => true,
            'payments' => $payments
        ]);
    }
}
