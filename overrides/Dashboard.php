<?php
namespace App\Admin\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = 'ri-function-line';
    protected static string|\BackedEnum|null $activeNavigationIcon = 'ri-function-fill';

    public function getTitle(): string|Htmlable
    {
        return 'Control Center';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Operations overview · subscriptions, billing and customer support.';
    }

    public function getColumns(): int|array
    {
        return ['md' => 1, 'xl' => 2];
    }
}
