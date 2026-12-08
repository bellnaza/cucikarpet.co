<?php

namespace App\Filament\Admin\Resources\SocialPostResource\Pages;

use App\Filament\Admin\Resources\SocialPostResource;
use App\Services\Instagram;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSocialPosts extends ListRecords
{
    protected static string $resource = SocialPostResource::class;

    public function getSubheading(): ?string
    {
        return app(Instagram::class)->configured()
            ? 'Post diterbitkan sendiri pada masa yang dijadualkan (waktu Malaysia).'
            : 'Instagram belum disambung: post boleh disediakan, tetapi tidak akan diterbitkan sehingga INSTAGRAM_USER_ID dan INSTAGRAM_ACCESS_TOKEN diisi dalam .env.';
    }

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('Post baru')];
    }
}
