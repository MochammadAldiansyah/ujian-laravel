<x-layouts.dashboard>
    <x-slot:title>Order {{ $order->order_number }}</x-slot:title>
    <x-slot:header>Order {{ $order->order_number }}</x-slot:header>

    <div class="max-w-2xl space-y-6">
        <div class="rounded-2xl bg-slate-900/50 border border-white/5 p-6 space-y-3">
            <div class="flex justify-between items-start">
                <div>
                    <div class="text-lg font-bold text-white">{{ $order->order_number }}</div>
                    <div class="text-sm text-slate-400">{{ $order->created_at->format('d M Y, H:i') }}</div>
                </div>
                <span class="px-3 py-1 text-xs rounded-full font-medium bg-{{ $order->status->color() }}-500/15 text-{{ $order->status->color() }}-400">{{ $order->status->label() }}</span>
            </div>
            @if($order->shipping_address)
            <div class="pt-3 border-t border-white/5"><span class="text-xs text-slate-500">Shipping Address</span><p class="text-sm text-slate-300 mt-1">{{ $order->shipping_address }}</p></div>
            @endif
        </div>

        <div class="rounded-2xl bg-slate-900/50 border border-white/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-white/5"><h3 class="text-sm font-semibold text-white">Order Items</h3></div>
            <div class="divide-y divide-white/5">
                @foreach($order->items as $item)
                <div class="px-6 py-3 flex items-center justify-between">
                    <div>
                        <div class="text-sm text-white">{{ $item->medicine->name }}</div>
                        <div class="text-xs text-slate-400">{{ $item->quantity }}x @ Rp {{ number_format($item->unit_price, 0, ',', '.') }}</div>
                    </div>
                    <div class="text-sm font-medium text-emerald-400">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                </div>
                @endforeach
            </div>
            <div class="px-6 py-4 border-t border-white/5 flex justify-between">
                <span class="font-semibold text-white">Total</span>
                <span class="text-lg font-bold text-emerald-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
        <a href="{{ route('patient.orders.index') }}" class="inline-block text-sm text-blue-400 hover:text-blue-300">← Back to orders</a>
    </div>
</x-layouts.dashboard>
