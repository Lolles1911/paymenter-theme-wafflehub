<x-filament-widgets::widget class="wa-studio-widget fi-wi-stats-overview">
    <div class="wa-studio" wire:poll.60s>
        <div class="wa-metrics">
            @foreach($metrics as $metric)
                @if($metric->getUrl())<a href="{{ $metric->getUrl() }}" class="wa-metric wa-metric-{{ $loop->index }}">@else<div class="wa-metric wa-metric-{{ $loop->index }}">@endif
                    <div class="wa-metric-top"><span>{{ $metric->getLabel() }}</span><span class="wa-metric-icon" aria-hidden="true">@svg(['heroicon-o-banknotes','heroicon-o-server-stack','heroicon-o-chat-bubble-left-right','heroicon-o-document-text','heroicon-o-shopping-bag','heroicon-o-users'][$loop->index])</span></div>
                    <strong>{{ $metric->getValue() }}</strong><small>{{ $metric->getDescription() }}</small>
                @if($metric->getUrl())</a>@else</div>@endif
            @endforeach
        </div>
        <div class="wa-detail-grid">
            <section class="wa-detail"><h3>Recent orders</h3><p>Latest five orders</p>
                @forelse($recentOrders as $order)
                    <div class="wa-order-row">
                        <div><strong>Order #{{ $order->getKey() }} · {{ $order->user?->name ?? 'Unknown customer' }}</strong><small>{{ $order->services->map(fn ($service) => $service->product?->name ?? 'Unknown product')->unique()->implode(', ') ?: 'No services' }}</small></div>
                        <div><strong>{{ number_format((float) $order->total, 2) }} {{ $order->currency_code }}</strong><small>{{ $order->services->map(fn ($service) => ucfirst($service->status instanceof \BackedEnum ? $service->status->value : $service->status))->unique()->implode(' / ') ?: 'No services' }}</small></div>
                        <small>{{ $order->created_at?->format('d M · H:i') }}</small>
                    </div>
                @empty
                    <div class="wa-empty">No orders available to display.</div>
                @endforelse
            </section>
            <section class="wa-detail"><h3>Subscription breakdown</h3><p>Services grouped by current status</p>
                @php
                    $total = (int) $serviceBreakdown->sum('total');
                    $offset = 0;
                    $palette = ['active'=>'#55d9aa','suspended'=>'#ffc66d','cancelled'=>'#f08090','canceled'=>'#f08090','pending'=>'#a99aff'];
                @endphp
                <div class="wa-breakdown">
                    <div class="wa-donut" role="img" aria-label="{{ $total }} subscriptions">
                        <svg viewBox="0 0 42 42" aria-hidden="true">
                            <circle cx="21" cy="21" r="15.9155" fill="none" stroke="#303c50" stroke-width="5"/>
                            @foreach($serviceBreakdown as $segment)
                                @php
                                    $status = $segment->status instanceof \BackedEnum ? $segment->status->value : $segment->status;
                                    $portion = $total > 0 ? 100 * (int) $segment->total / $total : 0;
                                @endphp
                                <circle cx="21" cy="21" r="15.9155" fill="none" stroke="{{ $palette[$status] ?? '#8293ae' }}" stroke-width="5" stroke-dasharray="{{ $portion }} {{ 100 - $portion }}" stroke-dashoffset="{{ -$offset }}" transform="rotate(-90 21 21)"/>
                                @php $offset += $portion; @endphp
                            @endforeach
                        </svg><strong>{{ $total }}</strong>
                    </div>
                    <div class="wa-legend">
                @forelse($serviceBreakdown as $service)
                    <div class="wa-data-row"><span>{{ ucfirst($service->status instanceof \BackedEnum ? $service->status->value : $service->status) }}</span><strong>{{ $service->total }}</strong></div>
                @empty
                    <div class="wa-empty">No service data available to display.</div>
                @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-filament-widgets::widget>
