<?php

namespace App\Support;

use App\Filament\Pages\ManageBusinessSettings;
use App\Filament\Pages\ManageContentSettings;
use App\Filament\Pages\ManageHomepagePhotos;
use App\Filament\Resources\Projects\ProjectResource;
use App\Models\Project;
use App\Models\SiteAsset;
use App\Settings\BusinessSettings;
use App\Settings\ContentSettings;

class WebsiteReadiness
{
    /**
     * @return list<array{label: string, done: bool, hint: string, url: string}>
     */
    public static function checks(): array
    {
        $business = app(BusinessSettings::class);
        $content = app(ContentSettings::class);
        $asset = SiteAsset::query()->first();

        return [
            [
                'label' => 'Workshop address set',
                'done' => self::hasValue($business->address) && ! self::isPlaceholder($business->address),
                'hint' => 'Business details → Contact',
                'url' => ManageBusinessSettings::getUrl(),
            ],
            [
                'label' => 'Business phone and WhatsApp filled in',
                'done' => self::hasValue($business->phone) && self::hasValue($business->whatsapp_number),
                'hint' => 'Business details → Contact',
                'url' => ManageBusinessSettings::getUrl(),
            ],
            [
                'label' => 'Hero photo uploaded',
                'done' => $asset !== null && $asset->heroUrl() !== null,
                'hint' => 'Homepage photos → Hero',
                'url' => ManageHomepagePhotos::getUrl(),
            ],
            [
                'label' => 'Owner portrait uploaded',
                'done' => $asset !== null && $asset->ownerUrl() !== null,
                'hint' => 'Homepage photos → Owner',
                'url' => ManageHomepagePhotos::getUrl(),
            ],
            [
                'label' => 'Owner biography written',
                'done' => self::hasValue($content->owner_bio) && ! self::isPlaceholder($content->owner_bio),
                'hint' => 'Page content → Owner',
                'url' => ManageContentSettings::getUrl(),
            ],
            [
                'label' => 'Lead times confirmed',
                'done' => self::leadTimesComplete($content->lead_times),
                'hint' => 'Page content → Lead times',
                'url' => ManageContentSettings::getUrl(),
            ],
            [
                'label' => 'Terms have real numbers, not placeholders',
                'done' => self::termsComplete($content->terms),
                'hint' => 'Page content → Terms',
                'url' => ManageContentSettings::getUrl(),
            ],
            [
                'label' => 'At least one published gallery project',
                'done' => Project::query()->where('is_published', true)->exists(),
                'hint' => 'Gallery → Add project',
                'url' => ProjectResource::getUrl(),
            ],
            [
                'label' => 'Search title and description set',
                'done' => self::hasValue($business->meta_title) && self::hasValue($business->meta_description),
                'hint' => 'Business details → Search and sharing',
                'url' => ManageBusinessSettings::getUrl(),
            ],
        ];
    }

    public static function completionPercentage(): int
    {
        $checks = self::checks();

        if ($checks === []) {
            return 100;
        }

        $done = 0;

        foreach ($checks as $check) {
            if ($check['done']) {
                $done++;
            }
        }

        return (int) round(($done / count($checks)) * 100);
    }

    /**
     * @return list<array{label: string, done: bool, hint: string, url: string}>
     */
    public static function outstanding(): array
    {
        return array_values(array_filter(self::checks(), fn (array $check): bool => ! $check['done']));
    }

    private static function hasValue(?string $value): bool
    {
        return $value !== null && trim($value) !== '';
    }

    private static function isPlaceholder(?string $value): bool
    {
        if ($value === null) {
            return false;
        }

        return (bool) preg_match('/\[(owner name|year|x|x months|x weeks|x days|address|registration number|in his own words)/i', $value);
    }

    /**
     * @param  array<int, array<string, mixed>>|null  $leadTimes
     */
    private static function leadTimesComplete(?array $leadTimes): bool
    {
        if (empty($leadTimes)) {
            return false;
        }

        foreach ($leadTimes as $row) {
            $duration = (string) ($row['duration'] ?? '');
            if ($duration === '' || self::isPlaceholder($duration)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  array<int, array<string, mixed>>|null  $terms
     */
    private static function termsComplete(?array $terms): bool
    {
        if (empty($terms)) {
            return false;
        }

        foreach ($terms as $row) {
            $body = (string) ($row['body'] ?? '');
            if (self::isPlaceholder($body)) {
                return false;
            }
        }

        return true;
    }
}
