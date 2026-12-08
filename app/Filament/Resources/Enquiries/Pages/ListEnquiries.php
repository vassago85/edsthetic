<?php

namespace App\Filament\Resources\Enquiries\Pages;

use App\Enums\EnquiryStatus;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListEnquiries extends ListRecords
{
    protected static string $resource = EnquiryResource::class;

    public function getTabs(): array
    {
        $tabs = [
            'all' => Tab::make('All')
                ->badge(Enquiry::query()->count()),
        ];

        foreach (EnquiryStatus::cases() as $status) {
            $label = $status->getLabel();

            $tabs[$status->value] = Tab::make($label)
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', $status))
                ->badge(Enquiry::query()->where('status', $status)->count())
                ->badgeColor($status->getColor());
        }

        $tabs['follow_up'] = Tab::make('Follow up due')
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->whereNotNull('follow_up_at')
                ->where('follow_up_at', '<=', now())
                ->whereNotIn('status', [EnquiryStatus::Won, EnquiryStatus::Lost]))
            ->badge(Enquiry::query()
                ->whereNotNull('follow_up_at')
                ->where('follow_up_at', '<=', now())
                ->whereNotIn('status', [EnquiryStatus::Won, EnquiryStatus::Lost])
                ->count())
            ->badgeColor('warning');

        return $tabs;
    }
}
