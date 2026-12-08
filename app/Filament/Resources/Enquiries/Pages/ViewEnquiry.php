<?php

namespace App\Filament\Resources\Enquiries\Pages;

use App\Enums\EnquiryStatus;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use App\Support\Phone;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewEnquiry extends ViewRecord
{
    protected static string $resource = EnquiryResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        $enquiry = $this->getRecord();

        if ($enquiry instanceof Enquiry) {
            $enquiry->markRead();
        }
    }

    protected function getHeaderActions(): array
    {
        /** @var Enquiry $record */
        $record = $this->getRecord();
        $whatsapp = Phone::whatsapp($record->phone);

        return [
            Action::make('call')
                ->label('Call')
                ->icon(Heroicon::OutlinedPhone)
                ->color('gray')
                ->url(Phone::tel($record->phone)),
            Action::make('whatsapp')
                ->label('WhatsApp')
                ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                ->color('gray')
                ->visible($whatsapp !== null)
                ->url($whatsapp ?? '', true),
            Action::make('email')
                ->label('Email')
                ->icon(Heroicon::OutlinedEnvelope)
                ->color('gray')
                ->visible(! empty($record->email))
                ->url('mailto:'.($record->email ?? '')),
            Action::make('markContacted')
                ->label('Mark contacted')
                ->icon(Heroicon::OutlinedCheck)
                ->color('primary')
                ->requiresConfirmation(false)
                ->visible(fn (): bool => $record->status === EnquiryStatus::New)
                ->action(function () use ($record): void {
                    $record->update(['status' => EnquiryStatus::Contacted]);
                    $this->dispatch('refresh');
                }),
            EditAction::make(),
        ];
    }
}
