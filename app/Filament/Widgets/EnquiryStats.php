<?php

namespace App\Filament\Widgets;

use App\Enums\EnquiryStatus;
use App\Models\Enquiry;
use App\Models\Project;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EnquiryStats extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $newEnquiries = Enquiry::query()->where('status', EnquiryStatus::New)->count();
        $thisMonth = Enquiry::query()->where('created_at', '>=', now()->startOfMonth())->count();
        $followUps = Enquiry::query()
            ->whereNotNull('follow_up_at')
            ->where('follow_up_at', '<=', now())
            ->whereNotIn('status', [EnquiryStatus::Won, EnquiryStatus::Lost])
            ->count();
        $published = Project::query()->where('is_published', true)->count();

        return [
            Stat::make('New enquiries', (string) $newEnquiries)
                ->descriptionIcon(Heroicon::OutlinedInbox)
                ->description('Awaiting first contact'),
            Stat::make('Follow-up due', (string) $followUps)
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->description($followUps > 0 ? 'Overdue or due today' : 'None overdue')
                ->color($followUps > 0 ? 'warning' : 'gray'),
            Stat::make('This month', (string) $thisMonth)
                ->descriptionIcon(Heroicon::OutlinedCalendarDays)
                ->description('Enquiries since the 1st'),
            Stat::make('Published projects', (string) $published)
                ->descriptionIcon(Heroicon::OutlinedPhoto)
                ->description('Visible on the gallery'),
        ];
    }
}
