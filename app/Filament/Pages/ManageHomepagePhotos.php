<?php

namespace App\Filament\Pages;

use App\Models\SiteAsset;
use App\Settings\BusinessSettings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\CanUseDatabaseTransactions;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Exposed;
use Filament\Support\Components\Attributes\Unexposed;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Icons\Heroicon;
use Throwable;

/**
 * @property-read Schema $form
 */
class ManageHomepagePhotos extends Page
{
    use CanUseDatabaseTransactions;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCamera;

    protected static ?string $navigationLabel = 'Homepage photos';

    protected static string|\UnitEnum|null $navigationGroup = 'Site settings';

    protected static ?int $navigationSort = 12;

    protected static ?string $title = 'Homepage photos';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public SiteAsset $record;

    #[Unexposed]
    public function mount(): void
    {
        $this->record = SiteAsset::current();
        $this->form->fill();
    }

    #[Unexposed]
    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->model($this->record)
            ->statePath('data');
    }

    #[Unexposed]
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Hero')->schema([
                SpatieMediaLibraryFileUpload::make('hero')
                    ->collection('hero')
                    ->image()
                    ->imageEditor()
                    ->maxFiles(1)
                    ->conversion('large')
                    ->helperText('Full-height photo on the homepage. Also used when the site is shared.')
                    ->columnSpanFull(),
            ]),
            Section::make('Owner')->schema([
                SpatieMediaLibraryFileUpload::make('owner')
                    ->collection('owner')
                    ->image()
                    ->imageEditor()
                    ->maxFiles(1)
                    ->conversion('large')
                    ->helperText('Tall portrait of Edwin in the workshop.')
                    ->columnSpanFull(),
            ]),
            Section::make('Hardware details')->schema([
                SpatieMediaLibraryFileUpload::make('hardware')
                    ->collection('hardware')
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->appendFiles()
                    ->maxFiles(4)
                    ->panelLayout('grid')
                    ->conversion('thumb')
                    ->helperText('Up to 4 close-ups, in this order: hinge and soft-close, drawer runner, edging on a carcass, handle detail.')
                    ->columnSpanFull(),
            ]),
        ]);
    }

    #[Unexposed]
    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->label('Save photos')
                            ->submit('save')
                            ->keyBindings(['mod+s']),
                    ])->key('form-actions'),
                ]),
        ]);
    }

    #[Exposed]
    public function save(): void
    {
        try {
            $this->beginDatabaseTransaction();
            $this->form->getState();
            $this->syncOpenGraphImage();
            $this->commitDatabaseTransaction();
        } catch (Halt) {
            $this->rollBackDatabaseTransaction();

            return;
        } catch (Throwable $exception) {
            $this->rollBackDatabaseTransaction();

            throw $exception;
        }

        Notification::make()
            ->title('Photos saved')
            ->success()
            ->send();
    }

    private function syncOpenGraphImage(): void
    {
        $hero = $this->record->fresh()->getFirstMedia('hero');
        $settings = app(BusinessSettings::class);
        $settings->og_image = $hero === null ? null : (string) $hero->getKey();
        $settings->save();
    }
}
