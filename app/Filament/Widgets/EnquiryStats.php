<?php

namespace App\Filament\Widgets;

use App\Enums\EnquiryStatus;
use App\Models\Enquiry;
use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EnquiryStats extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        return [
            Stat::make(
                'New enquiries',
                (string) Enquiry::query()->where('status', EnquiryStatus::New)->count(),
            )->description('Not yet actioned'),
            Stat::make(
                'This month',
                (string) Enquiry::query()->where('created_at', '>=', now()->startOfMonth())->count(),
            )->description('Total enquiries since the 1st'),
            Stat::make(
                'Published projects',
                (string) Project::query()->where('is_published', true)->count(),
            )->description('Visible in the public gallery'),
        ];
    }
}
