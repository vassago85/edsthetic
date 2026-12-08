<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageHomepagePhotos;
use App\Models\SiteAsset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class HomepagePhotosTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_photos_can_be_uploaded_in_admin_and_shown_publicly(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create());

        $page = Livewire::test(ManageHomepagePhotos::class)
            ->assertOk();

        $record = SiteAsset::current();

        $record->addMedia(UploadedFile::fake()->image('hero.jpg', 1600, 1200))
            ->toMediaCollection('hero');
        $record->addMedia(UploadedFile::fake()->image('owner.jpg', 800, 1000))
            ->toMediaCollection('owner');
        $record->addMedia(UploadedFile::fake()->image('hinge.jpg', 800, 800))
            ->toMediaCollection('hardware');

        $heroUrl = $record->fresh()->heroUrl();
        $ownerUrl = $record->fresh()->ownerUrl();
        $hardwareUrl = $record->fresh()->hardwareTiles()[0]['url'];

        $this->assertNotNull($heroUrl);
        $this->assertNotNull($ownerUrl);
        $this->assertNotNull($hardwareUrl);

        $this->get('/')
            ->assertOk()
            ->assertSee($heroUrl, false)
            ->assertSee($ownerUrl, false)
            ->assertSee($hardwareUrl, false)
            ->assertSee('Hinge and soft-close')
            ->assertSee('Edwin Bell in the workshop');

        $page->call('save')->assertHasNoErrors();
    }
}
