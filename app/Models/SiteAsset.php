<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class SiteAsset extends Model implements HasMedia
{
    use InteractsWithMedia;

    /**
     * @var list<string>
     */
    public const HARDWARE_CAPTIONS = [
        'Hinge and soft-close',
        'Drawer runner',
        'Edging on a carcass',
        'Handle detail',
    ];

    public static function current(): self
    {
        $existing = static::query()->first();

        if ($existing !== null) {
            return $existing;
        }

        $asset = new static;
        $asset->save();

        return $asset;
    }

    public function registerMediaCollections(): void
    {
        $mimeTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
        ];

        $this->addMediaCollection('hero')
            ->singleFile()
            ->acceptsMimeTypes($mimeTypes);

        $this->addMediaCollection('owner')
            ->singleFile()
            ->acceptsMimeTypes($mimeTypes);

        $this->addMediaCollection('hardware')
            ->acceptsMimeTypes($mimeTypes);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(600)
            ->format('webp')
            ->performOnCollections('hero', 'owner', 'hardware')
            ->withResponsiveImages()
            ->nonQueued();

        $this->addMediaConversion('large')
            ->width(1600)
            ->format('webp')
            ->performOnCollections('hero', 'owner', 'hardware')
            ->withResponsiveImages()
            ->nonQueued();
    }

    public function heroUrl(): ?string
    {
        return $this->mediaUrl('hero', 'large');
    }

    public function ownerUrl(): ?string
    {
        return $this->mediaUrl('owner', 'large');
    }

    /**
     * @return list<array{url: string|null, caption: string}>
     */
    public function hardwareTiles(): array
    {
        $media = $this->getMedia('hardware')->take(4)->values();
        $tiles = [];

        foreach (self::HARDWARE_CAPTIONS as $index => $caption) {
            $item = $media->get($index);
            $customCaption = $item?->getCustomProperty('caption');

            $tiles[] = [
                'url' => $item === null
                    ? null
                    : ($item->hasGeneratedConversion('thumb') ? $item->getFullUrl('thumb') : $item->getFullUrl()),
                'caption' => filled($customCaption) ? (string) $customCaption : $caption,
            ];
        }

        return $tiles;
    }

    private function mediaUrl(string $collection, string $conversion): ?string
    {
        $media = $this->getFirstMedia($collection);

        if ($media === null) {
            return null;
        }

        return $media->hasGeneratedConversion($conversion)
            ? $media->getFullUrl($conversion)
            : $media->getFullUrl();
    }
}
