<?php

namespace App\Filament\Widgets;

use App\Support\WebsiteReadiness as ReadinessChecker;
use Filament\Widgets\Widget;

class WebsiteReadiness extends Widget
{
    protected static ?int $sort = 3;

    protected string $view = 'filament.widgets.website-readiness';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $checks = ReadinessChecker::checks();
        $outstanding = array_values(array_filter($checks, fn (array $check): bool => ! $check['done']));
        $completed = array_values(array_filter($checks, fn (array $check): bool => $check['done']));

        return [
            'checks' => $checks,
            'outstanding' => $outstanding,
            'completed' => $completed,
            'total' => count($checks),
            'done' => count($completed),
            'percentage' => ReadinessChecker::completionPercentage(),
        ];
    }
}
