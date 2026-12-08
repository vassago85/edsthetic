<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\ManageBusinessSettings;
use App\Filament\Pages\ManageContentSettings;
use App\Filament\Pages\ManageHomepagePhotos;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Resources\Projects\ProjectResource;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Widget;

class SiteEditor extends Widget
{
    protected static ?int $sort = 2;

    protected string $view = 'filament.widgets.quick-actions';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'actions' => [
                [
                    'label' => 'Add gallery project',
                    'description' => 'Upload photos of a finished install',
                    'icon' => Heroicon::OutlinedPlus,
                    'url' => ProjectResource::getUrl('create'),
                ],
                [
                    'label' => 'Homepage photos',
                    'description' => 'Hero, owner portrait, hardware',
                    'icon' => Heroicon::OutlinedCamera,
                    'url' => ManageHomepagePhotos::getUrl(),
                ],
                [
                    'label' => 'Website content',
                    'description' => 'Hero, aftercare, terms',
                    'icon' => Heroicon::OutlinedPencilSquare,
                    'url' => ManageContentSettings::getUrl(),
                ],
                [
                    'label' => 'Business details',
                    'description' => 'Contact, SEO, registration',
                    'icon' => Heroicon::OutlinedBuildingOffice2,
                    'url' => ManageBusinessSettings::getUrl(),
                ],
                [
                    'label' => 'All enquiries',
                    'description' => 'Every quote request on file',
                    'icon' => Heroicon::OutlinedInbox,
                    'url' => EnquiryResource::getUrl(),
                ],
            ],
        ];
    }
}
