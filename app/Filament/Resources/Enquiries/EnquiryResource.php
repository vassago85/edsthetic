<?php

namespace App\Filament\Resources\Enquiries;

use App\Enums\EnquiryStatus;
use App\Enums\JobType;
use App\Filament\Resources\Enquiries\Pages\EditEnquiry;
use App\Filament\Resources\Enquiries\Pages\ListEnquiries;
use App\Filament\Resources\Enquiries\Pages\ViewEnquiry;
use App\Models\Enquiry;
use App\Support\Phone;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class EnquiryResource extends Resource
{
    protected static ?string $model = Enquiry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInbox;

    protected static ?string $navigationLabel = 'Enquiries';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Customer')->icon(Heroicon::OutlinedUser)->schema([
                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('phone')->tel()->required()->maxLength(40),
                TextInput::make('email')->email()->maxLength(255),
                TextInput::make('suburb')->maxLength(120),
                Select::make('job_type')
                    ->label('Job type')
                    ->options(JobType::class)
                    ->required(),
                Textarea::make('message')->rows(5)->columnSpanFull(),
            ])->columns(2),
            Section::make('Follow-up')->icon(Heroicon::OutlinedCalendarDays)->schema([
                Select::make('status')
                    ->options(EnquiryStatus::class)
                    ->required(),
                DateTimePicker::make('follow_up_at')
                    ->label('Follow-up due')
                    ->seconds(false)
                    ->minutesStep(15)
                    ->helperText('When do you need to get back to this customer?'),
                Textarea::make('internal_notes')
                    ->label('Internal notes')
                    ->rows(4)
                    ->columnSpanFull()
                    ->helperText('Visible to admins only. Not sent to the customer.'),
            ])->columns(2),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Customer')->icon(Heroicon::OutlinedUser)->schema([
                TextEntry::make('name')->weight('bold'),
                TextEntry::make('phone')->icon(Heroicon::OutlinedPhone)->copyable(),
                TextEntry::make('email')->icon(Heroicon::OutlinedEnvelope)->copyable()->placeholder('Not given'),
                TextEntry::make('suburb')->icon(Heroicon::OutlinedMapPin)->placeholder('Not given'),
                TextEntry::make('job_type')->label('Job type')->badge(),
                TextEntry::make('created_at')->icon(Heroicon::OutlinedClock)->dateTime()->label('Received'),
                TextEntry::make('message')->placeholder('Not given')->columnSpanFull(),
            ])->columns(2),
            Section::make('Follow-up')->icon(Heroicon::OutlinedCalendarDays)->schema([
                TextEntry::make('status')->badge(),
                TextEntry::make('follow_up_at')
                    ->label('Follow-up due')
                    ->dateTime()
                    ->placeholder('No follow-up scheduled'),
                TextEntry::make('read_at')->label('First opened')->dateTime()->placeholder('Unread'),
                TextEntry::make('internal_notes')->label('Internal notes')->placeholder('None')->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable()->weight('medium'),
                TextColumn::make('phone')->searchable()->toggleable(),
                TextColumn::make('job_type')->label('Job')->badge(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (EnquiryStatus $state): string => $state->getColor())
                    ->sortable(),
                TextColumn::make('follow_up_at')
                    ->label('Follow-up')
                    ->dateTime('j M, H:i')
                    ->placeholder('—')
                    ->sortable()
                    ->color(fn (?\Carbon\CarbonInterface $state): ?string => $state && $state->isPast() ? 'warning' : null)
                    ->toggleable(),
                TextColumn::make('created_at')->label('Received')->dateTime('j M Y, H:i')->sortable(),
                TextColumn::make('read_at')
                    ->label('Read')
                    ->badge()
                    ->state(fn (Enquiry $record): string => $record->read_at ? 'Read' : 'Unread')
                    ->color(fn (string $state): string => $state === 'Read' ? 'gray' : 'warning')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options(EnquiryStatus::class),
                SelectFilter::make('job_type')->label('Job type')->options(JobType::class),
            ])
            ->recordActions([
                ViewAction::make()->iconButton(),
                EditAction::make()->iconButton(),
                Action::make('call')
                    ->label('Call')
                    ->iconButton()
                    ->icon(Heroicon::OutlinedPhone)
                    ->tooltip('Call this customer')
                    ->url(fn (Enquiry $record): string => Phone::tel($record->phone)),
                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->iconButton()
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->tooltip('Open WhatsApp')
                    ->url(
                        fn (Enquiry $record): string => Phone::whatsapp($record->phone) ?? '',
                        true,
                    )
                    ->visible(fn (Enquiry $record): bool => Phone::whatsapp($record->phone) !== null),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('status')
                        ->label('Change status')
                        ->icon(Heroicon::OutlinedArrowPath)
                        ->schema([
                            Select::make('status')
                                ->options(EnquiryStatus::class)
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $records->each(fn (Model $record) => $record->update([
                                'status' => $data['status'],
                            ]));
                        })
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Enquiry::query()->whereNull('read_at')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEnquiries::route('/'),
            'view' => ViewEnquiry::route('/{record}'),
            'edit' => EditEnquiry::route('/{record}/edit'),
        ];
    }
}
