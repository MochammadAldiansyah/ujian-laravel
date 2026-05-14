<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display patient's order history.
     */
    public function index(): View
    {
        $orders = Order::with('items.medicine')
            ->where('patient_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('patient.orders.index', compact('orders'));
    }

    /**
     * Place a new order.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'items'                => ['required', 'array', 'min:1'],
            'items.*.medicine_id'  => ['required', 'exists:medicines,id'],
            'items.*.quantity'     => ['required', 'integer', 'min:1'],
            'shipping_address'     => ['required', 'string', 'max:500'],
        ]);

        return DB::transaction(function () use ($validated) {
            $totalAmount = 0;
            $orderItems  = [];

            foreach ($validated['items'] as $item) {
                $medicine = Medicine::active()->findOrFail($item['medicine_id']);

                if ($medicine->stock < $item['quantity']) {
                    return back()->withErrors([
                        'items' => "Insufficient stock for {$medicine->name}. Available: {$medicine->stock}",
                    ])->withInput();
                }

                $subtotal = $medicine->price * $item['quantity'];
                $totalAmount += $subtotal;

                $orderItems[] = [
                    'medicine_id' => $medicine->id,
                    'quantity'    => $item['quantity'],
                    'unit_price'  => $medicine->price,
                    'subtotal'    => $subtotal,
                ];

                // Deduct stock
                $medicine->decrement('stock', $item['quantity']);
            }

            $order = Order::create([
                'patient_id'       => auth()->id(),
                'total_amount'     => $totalAmount,
                'shipping_address' => $validated['shipping_address'],
            ]);

            foreach ($orderItems as $item) {
                $order->items()->create($item);
            }

            return redirect()->route('patient.orders.show', $order)
                ->with('success', 'Order placed successfully! Order #' . $order->order_number);
        });
    }

    /**
     * Display a specific order.
     */
    public function show(Order $order): View
    {
        abort_if($order->patient_id !== auth()->id(), 403);

        $order->load('items.medicine');

        return view('patient.orders.show', compact('order'));
    }
}
