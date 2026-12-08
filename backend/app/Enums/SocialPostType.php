<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum SocialPostType: string implements HasColor, HasLabel
{
    case Feed = 'feed';         // one image on the grid
    case Carousel = 'carousel'; // 2–10 images or videos, swiped
    case Reel = 'reel';         // one vertical video
    case Story = 'story';       // one image or video, gone after 24 hours

    public function getLabel(): string
    {
        return match ($this) {
            self::Feed => 'Feed (1 gambar)',
            self::Carousel => 'Carousel',
            self::Reel => 'Reel',
            self::Story => 'Story',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Feed => 'info',
            self::Carousel => 'primary',
            self::Reel => 'danger',
            self::Story => 'gray',
        };
    }

    /** How many files the post takes: [min, max]. */
    public function fileCount(): array
    {
        return $this === self::Carousel ? [2, 10] : [1, 1];
    }

    /** MIME types the upload field accepts. Images are turned into JPEG on publish. */
    public function accepts(): array
    {
        $images = ['image/jpeg', 'image/png'];
        $videos = ['video/mp4', 'video/quicktime'];

        return match ($this) {
            self::Feed => $images,
            self::Reel => $videos,
            self::Carousel, self::Story => [...$images, ...$videos],
        };
    }

    public function hasCaption(): bool
    {
        return $this !== self::Story; // Instagram ignores captions on Stories
    }
}
