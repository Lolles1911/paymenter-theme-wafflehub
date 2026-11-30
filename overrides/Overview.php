<?php
namespace App\Admin\Widgets;

use App\Enums\InvoiceTransactionStatus;
use App\Models\InvoiceTransaction;
use App\Models\Service;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;
use App\Models\Ticket;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class Overview extends BaseWidget
{
    protected string $view = 'admin.widgets.wafflehub-overview';

    protected function getViewData(): array
    {
        $orders = collect();
        $services = collect();
        $orderResource = 'App\\Admin\\Resources\\OrderResource';
        $serviceResource = 'App\\Admin\\Resources\\ServiceResource';
        if (class_exists($orderResource) && $orderResource::canAccess() && $orderResource::canViewAny()) {
            $orders = $orderResource::getEloquentQuery()->with(['user', 'services.product'])->latest('created_at')->limit(5)->get();
        }
        if (class_exists($serviceResource) && $serviceResource::canAccess() && $serviceResource::canViewAny()) {
            $services = $serviceResource::getEloquentQuery()->selectRaw('status, count(*) as total')->groupBy('status')->get();
        }
        return ['metrics' => $this->getStats(), 'recentOrders' => $orders, 'serviceBreakdown' => $services];
    }

    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $revenue = InvoiceTransaction::query()
            ->where('invoice_transactions.status', InvoiceTransactionStatus::Succeeded)
            ->where('is_credit_transaction', false)
            ->where('invoice_transactions.created_at', '>=', now()->subDays(30))
            ->join('invoices', 'invoices.id', '=', 'invoice_transactions.invoice_id')
            ->selectRaw('invoices.currency_code, SUM(invoice_transactions.amount) as total')
            ->groupBy('invoices.currency_code')->pluck('total', 'currency_code')
            ->map(fn ($amount, $currency) => number_format((float) $amount, 2) . ' ' . $currency)->implode(' / ');
        $revenue = $revenue ?: '0';

        $stats = [
            Stat::make('Revenue', $revenue)
                ->description('Successful payments · last 30 days')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info'),
            Stat::make('Active services', Service::query()->where('status', 'active')->count())
                ->description('Currently active subscriptions')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Open tickets', Ticket::query()->where('status', '!=', 'closed')->count())
                ->description('Unresolved support requests')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('warning'),
            Stat::make('Pending invoices', Invoice::query()->where('status', 'pending')->count())
                ->description('Awaiting payment')->descriptionIcon('heroicon-m-document-text')->color('warning'),
            Stat::make('New orders', Order::query()->where('created_at', '>=', now()->subDays(30))->count())
                ->description('Orders · last 30 days')->descriptionIcon('heroicon-m-shopping-bag')->color('info'),
            Stat::make('Registered users', User::query()->count())
                ->description('Registered user accounts')->descriptionIcon('heroicon-m-users')->color('gray'),
        ];
        foreach (['InvoiceResource', 'ServiceResource', 'TicketResource', 'InvoiceResource', 'OrderResource', 'UserResource'] as $index => $resource) {
            $class = 'App\\Admin\\Resources\\' . $resource;
            if (class_exists($class) && $class::canAccess() && $class::canViewAny()) {
                $stats[$index]->url($class::getUrl('index'));
            }
        }
        return $stats;
    }

    public static function canView(): bool
    {
        return auth()->user()->hasPermission('admin.widgets.overview');
    }
}
