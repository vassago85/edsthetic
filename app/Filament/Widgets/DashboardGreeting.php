<?php

namespace App\Filament\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\Widget;

class DashboardGreeting extends Widget
{
    protected static ?int $sort = -1;

    protected string $view = 'filament.widgets.dashboard-greeting';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $hour = (int) now()->format('G');
        $greeting = match (true) {
            $hour < 12 => 'Good morning',
            $hour < 17 => 'Good afternoon',
            default => 'Good evening',
        };

        $name = Filament::auth()->user()?->name ?? 'there';
        $firstName = trim((string) str($name)->before(' ')) ?: $name;

        return [
            'greeting' => $greeting,
            'name' => $firstName,
        ];
    }
}
