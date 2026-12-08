<?php

namespace Tests\Feature;

use App\Enums\ProjectCategory;
use App\Models\Project;
use App\Models\SiteAsset;
use App\Settings\BusinessSettings;
use App\Settings\ContentSettings;
use App\Support\WebsiteReadiness;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_site_is_not_ready_and_flags_each_outstanding_item(): void
    {
        $outstanding = WebsiteReadiness::outstanding();
        $labels = array_column($outstanding, 'label');

        $this->assertContains('Workshop address set', $labels);
        $this->assertContains('Hero photo uploaded', $labels);
        $this->assertContains('Owner portrait uploaded', $labels);
        $this->assertContains('Terms have real numbers, not placeholders', $labels);
        $this->assertContains('At least one published gallery project', $labels);
        $this->assertLessThan(100, WebsiteReadiness::completionPercentage());
    }

    public function test_filling_in_everything_marks_the_site_ready(): void
    {
        Storage::fake('public');

        $business = app(BusinessSettings::class);
        $business->address = '12 Example Road, Pretoria';
        $business->registration_number = '2024/123456/07';
        $business->save();

        $content = app(ContentSettings::class);
        $content->owner_bio = '<p>Edwin Bell has been building cabinets since 2020. He picks hardware that outlasts the finish.</p>';
        $content->terms = array_map(function (array $term): array {
            $term['body'] = preg_replace('/\[[^\]]+\]/', 'confirmed', (string) ($term['body'] ?? ''));

            return $term;
        }, $content->terms);
        $content->save();

        Project::factory()->create([
            'is_published' => true,
            'category' => ProjectCategory::Kitchen,
        ]);

        $asset = SiteAsset::current();
        $asset->addMedia(UploadedFile::fake()->image('hero.jpg', 1600, 1200))->toMediaCollection('hero');
        $asset->addMedia(UploadedFile::fake()->image('owner.jpg', 800, 1000))->toMediaCollection('owner');

        $this->assertSame([], WebsiteReadiness::outstanding());
        $this->assertSame(100, WebsiteReadiness::completionPercentage());
    }
}
