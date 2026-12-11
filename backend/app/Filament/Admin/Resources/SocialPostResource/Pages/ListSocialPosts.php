<?php

namespace App\Filament\Admin\Resources\SocialPostResource\Pages;

use App\Filament\Admin\Resources\SocialPostResource;
use App\Services\Instagram;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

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
        return [
            Actions\Action::make('importSchedule')->label('Import jadual')->icon('heroicon-o-calendar-days')->color('gray')
                ->modalHeading('Import jadual kandungan')
                ->modalDescription(fn () => $this->manifestSummary())
                ->form([
                    Forms\Components\Toggle::make('schedule')->label('Terus jadualkan (post keluar sendiri ikut masa)')->default(true)
                        ->helperText('Tutup untuk masukkan sebagai draf dulu. Import semula dengan ini dihidupkan untuk jadualkan draf tersebut.'),
                ])
                ->modalSubmitActionLabel('Import')
                ->action(fn (array $data) => $this->importSchedule((bool) $data['schedule'])),
            Actions\CreateAction::make()->label('Post baru'),
        ];
    }

    private function manifest(): string
    {
        return (string) config('cucikarpet.social_manifest');
    }

    private function manifestSummary(): string
    {
        $data = is_file($this->manifest()) ? json_decode((string) file_get_contents($this->manifest()), true) : null;
        if (! is_array($data['posts'] ?? null)) {
            return 'Fail jadual belum ada di server. Deploy commit terbaru dulu (cPanel › Git Version Control › Deploy HEAD Commit).';
        }
        $times = array_filter(array_column($data['posts'], 'at'));
        sort($times);

        return count($data['posts']).' post dari social/schedule/posts.json'
            .($times ? ', '.reset($times).' hingga '.end($times) : '')
            .'. Post yang sudah ada (tajuk sama) tidak ditambah dua kali, dan masa yang sudah lepas kekal sebagai draf.';
    }

    private function importSchedule(bool $schedule): void
    {
        if (! is_file($this->manifest())) {
            Notification::make()->danger()->title('Fail jadual tiada')->body($this->manifestSummary())->send();

            return;
        }

        $code = Artisan::call('social:import', ['manifest' => $this->manifest(), '--schedule' => $schedule]);
        $lines = array_values(array_filter(array_map('trim', explode("\n", Artisan::output()))));
        $last = end($lines) ?: '';

        $code === 0
            ? Notification::make()->success()->title('Jadual diimport')->body($last)->send()
            : Notification::make()->danger()->title('Import gagal, tiada post ditambah')->body(Str::limit($last, 300))->persistent()->send();
    }
}
