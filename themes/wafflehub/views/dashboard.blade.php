<div class="hub hub-dashboard">
    <x-navigation.breadcrumb />
    <header class="hub-tile hub-welcome">
        <div><span class="hub-kicker">{{ config('app.name') }}</span><h1>{{ auth()->user()->name }}</h1><p>{{ __('dashboard.dashboard_description') }}</p></div>
        <a class="hub-cta" href="{{ route('services') }}" wire:navigate>{{ __('dashboard.active_services') }} ↗</a>
    </header>
    <div class="hub-dashboard-grid">
        <section class="hub-tile hub-stat">
            <span class="hub-symbol"><x-ri-archive-stack-fill class="size-5" /></span>
            <strong class="hub-number">{{ Auth::user()->services()->where('status', 'active')->count() }}</strong>
            <h2>{{ __('dashboard.active_services') }}</h2>
            <div class="space-y-4"><livewire:services.widget status="active" /></div>
            <a class="hub-product-link" href="{{ route('services') }}" wire:navigate>{{ __('dashboard.view_all') }} <span>↗</span></a>
        </section>
        <section class="hub-tile hub-stat">
            <span class="hub-symbol"><x-ri-receipt-fill class="size-5" /></span>
            <strong class="hub-number">{{ Auth::user()->invoices()->where('status', 'pending')->count() }}</strong>
            <h2>{{ __('dashboard.unpaid_invoices') }}</h2>
            <div class="space-y-4"><livewire:invoices.widget :limit="3" /></div>
            <a class="hub-product-link" href="{{ route('invoices') }}" wire:navigate>{{ __('dashboard.view_all') }} <span>↗</span></a>
        </section>
        @if(!config('settings.tickets_disabled', false))
        <section class="hub-tile hub-stat">
            <div class="hub-stat-top"><span class="hub-symbol"><x-ri-customer-service-fill class="size-5" /></span><a class="hub-symbol" href="{{ route('tickets.create') }}" wire:navigate aria-label="{{ __('dashboard.open_tickets') }}"><x-ri-add-fill class="size-5" /></a></div>
            <strong class="hub-number">{{ Auth::user()->tickets()->where('status', '!=', 'closed')->count() }}</strong>
            <h2>{{ __('dashboard.open_tickets') }}</h2>
            <div class="space-y-4"><livewire:tickets.widget /></div>
            <a class="hub-product-link" href="{{ route('tickets') }}" wire:navigate>{{ __('dashboard.view_all') }} <span>↗</span></a>
        </section>
        @endif
    </div>
    {!! hook('pages.dashboard') !!}
</div>
