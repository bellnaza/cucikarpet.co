<?php

namespace App\Filament\Admin\Resources\SocialPostResource\Pages;

use App\Filament\Admin\Resources\SocialPostResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSocialPost extends CreateRecord
{
    protected static string $resource = SocialPostResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return [...SocialPostResource::applySchedule($data), 'created_by' => auth()->id()];
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
