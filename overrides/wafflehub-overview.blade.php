<x-filament-widgets::widget class="wa-studio-widget fi-wi-stats-overview">
    <div class="wa-studio" wire:poll.60s>
        <div class="wa-intro"><div><span class="wa-eyebrow">WAFFLEHUB / OPERATIONS</span><h2>Business overview</h2><p>Subscriptions, payments and customer activity in one workspace.</p></div><span class="wa-period">30-day reporting window</span></div>
        <div class="wa-metrics">
            @foreach($metrics as $metric)
                <div class="wa-metric"><span>{{ $metric->getLabel() }}</span><strong>{{ $metric->getValue() }}</strong><small>{{ $metric->getDescription() }}</small></div>
            @endforeach
        </div>
        <div class="wa-detail-grid">
            <section class="wa-detail"><h3>Recent orders</h3><p>Latest five orders</p>
                @forelse($recentOrders as $order)
                    <div class="wa-data-row"><strong>Order #{{ $order->getKey() }}</strong><span>{{ $order->created_at }}</span></div>
                @empty
                    <div class="wa-empty">No orders available to display.</div>
                @endforelse
            </section>
            <section class="wa-detail"><h3>Subscription breakdown</h3><p>Services grouped by current status</p>
                @forelse($serviceBreakdown as $service)
                    <div class="wa-data-row"><span>{{ $service->status instanceof \BackedEnum ? $service->status->value : $service->status }}</span><strong>{{ $service->total }}</strong></div>
                @empty
                    <div class="wa-empty">No service data available to display.</div>
                @endforelse
            </section>
        </div>
    </div>
</x-filament-widgets::widget>
