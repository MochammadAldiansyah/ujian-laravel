<x-layouts.dashboard>
    <x-slot:title>My Orders</x-slot:title>
    <x-slot:header>Order History</x-slot:header>

    <div class="rounded-2xl bg-slate-900/50 border border-white/5 overflow-hidden">
        <div class="divide-y divide-white/5">
            @forelse($orders as $order)
            <a href="{{ route('patient.orders.show', $order) }}" class="px-6 py-4 flex items-center justify-between hover:bg-white/[0.02] transition-colors block">
                <div>
                    <div class="font-medium text-white">{{ $order->order_number }}</div>
                    <div class="text-xs text-slate-400">{{ $order->created_at->format('d M Y, H:i') }} · {{ $order->items->count() }} items</div>
                </div>
                <div class="text-right">
                    <div class="text-sm font-bold text-emerald-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                    <span class="px-2.5 py-1 text-xs rounded-full font-medium bg-{{ $order->status->color() }}-500/15 text-{{ $order->status->color() }}-400">{{ $order->status->label() }}</span>
                </div>
            </a>
            @empty
            <div class="px-6 py-12 text-center text-slate-500">No orders yet. <a href="{{ route('patient.pharmacy.index') }}" class="text-blue-400 hover:underline">Browse pharmacy</a></div>
            @endforelse
        </div>
        @if($orders->hasPages())
        <div class="px-6 py-4 border-t border-white/5">{{ $orders->links() }}</div>
        @endif
    </div>
</x-layouts.dashboard>
