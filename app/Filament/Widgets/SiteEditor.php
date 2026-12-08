<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\ManageBusinessSettings;
use App\Filament\Pages\ManageContentSettings;
use App\Filament\Pages\ManageHomepagePhotos;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Resources\Projects\ProjectResource;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiteEditor extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Enquiries', 'View')
                ->description('Quote requests from customers')
                ->icon(Heroicon::OutlinedInbox)
                ->url(EnquiryResource::getUrl()),
            Stat::make('Gallery', 'Manage')
                ->description('Add and publish completed projects')
                ->icon(Heroicon::OutlinedPhoto)
                ->url(ProjectResource::getUrl()),
            Stat::make('Homepage photos', 'Upload')
                ->description('Hero, owner portrait, hardware close-ups')
                ->icon(Heroicon::OutlinedCamera)
                ->url(ManageHomepagePhotos::getUrl()),
            Stat::make('Website content', 'Edit')
                ->description('Hero, aftercare and terms')
                ->icon(Heroicon::OutlinedDocumentText)
                ->url(ManageContentSettings::getUrl()),
        ];
    }
}
