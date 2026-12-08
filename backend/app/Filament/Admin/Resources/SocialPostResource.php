<?php

namespace App\Filament\Admin\Resources;

use App\Enums\SocialPostStatus;
use App\Enums\SocialPostType;
use App\Filament\Admin\Resources\SocialPostResource\Pages;
use App\Models\SocialPost;
use App\Services\Instagram;
use App\Services\SocialPublisher;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SocialPostResource extends Resource
{
    protected static ?string $model = SocialPost::class;

    protected static ?string $navigationIcon = 'heroicon-o-camera';

    protected static ?string $navigationGroup = 'Pemasaran';

    protected static ?string $navigationLabel = 'Instagram';

    protected static ?string $modelLabel = 'post Instagram';

    protected static ?string $pluralModelLabel = 'Jadual Instagram';

    public static function form(Form $form): Form
    {
        $type = fn (Get $get): SocialPostType => SocialPostType::tryFrom((string) $get('type')) ?? SocialPostType::Feed;

        return $form->schema([
            Forms\Components\Section::make()->columns(2)->schema([
                Forms\Components\TextInput::make('title')->label('Tajuk (untuk team sahaja)')->required()->maxLength(120)
                    ->placeholder('cth. Carousel Harga'),
                Forms\Components\Select::make('type')->label('Jenis')->options(SocialPostType::class)->default(SocialPostType::Feed->value)
                    ->required()->live()->native(false),
                Forms\Components\FileUpload::make('media')->label('Fail')->columnSpanFull()
                    ->disk('public')->directory('social')->visibility('public')
                    ->multiple()->reorderable()->appendFiles()->panelLayout('grid')->imagePreviewHeight('180')
                    ->acceptedFileTypes(fn (Get $get) => $type($get)->accepts())
                    ->minFiles(fn (Get $get) => $type($get)->fileCount()[0])
                    ->maxFiles(fn (Get $get) => $type($get)->fileCount()[1])
                    ->maxSize(100 * 1024) // KB; the host's upload_max_filesize must allow it too
                    ->required()
                    ->helperText(fn (Get $get) => match ($type($get)) {
                        SocialPostType::Feed => 'Satu gambar 1080×1350 (4:5). PNG ditukar ke JPEG semasa terbit.',
                        SocialPostType::Carousel => '2–10 gambar atau video. Seret untuk susun; susunan di sini ialah susunan slaid.',
                        SocialPostType::Reel => 'Satu video MP4 menegak 9:16, 3 saat hingga 15 minit.',
                        SocialPostType::Story => 'Satu gambar atau video menegak 1080×1920. Story tiada caption.',
                    }),
                Forms\Components\Textarea::make('caption')->label('Caption')->columnSpanFull()->rows(10)->maxLength(2200)
                    ->visible(fn (Get $get) => $type($get)->hasCaption())->live(debounce: 600)
                    ->helperText(fn (?string $state) => 'Ayat pertama: '.Str::length(Str::before((string) $state, "\n")).' aksara (125 pertama sahaja nampak sebelum "... more"). Jumlah: '.Str::length((string) $state).' / 2200.'),
                Forms\Components\DateTimePicker::make('scheduled_at')->label('Masa terbit (waktu Malaysia)')->seconds(false)->native(false)
                    ->displayFormat('D, j M Y · g:i A')->minutesStep(5)
                    ->helperText('Kosongkan untuk simpan sebagai draf.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('scheduled_at')->label('Masa')->dateTime('D, j M · g:i A')->sortable()->placeholder('Draf'),
                Tables\Columns\TextColumn::make('type')->label('Jenis')->badge(),
                Tables\Columns\TextColumn::make('title')->label('Tajuk')->weight('medium')->searchable()
                    ->description(fn (SocialPost $r) => Str::limit((string) $r->caption, 70)),
                Tables\Columns\TextColumn::make('media')->label('Fail')->state(fn (SocialPost $r) => count($r->media ?? [])),
                Tables\Columns\TextColumn::make('status')->label('Status')->badge()
                    ->description(fn (SocialPost $r) => $r->error ? Str::limit($r->error, 80) : null)
                    ->tooltip(fn (SocialPost $r) => $r->error),
            ])
            ->defaultSort('scheduled_at')
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(SocialPostStatus::class),
                Tables\Filters\SelectFilter::make('type')->label('Jenis')->options(SocialPostType::class),
            ])
            ->actions([
                Tables\Actions\Action::make('open')->label('Buka di IG')->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (SocialPost $r) => $r->permalink, shouldOpenInNewTab: true)->visible(fn (SocialPost $r) => filled($r->permalink)),
                Tables\Actions\Action::make('publishNow')->label('Terbit sekarang')->icon('heroicon-o-paper-airplane')->color('success')
                    ->visible(fn (SocialPost $r) => $r->status->editable())
                    ->requiresConfirmation()->modalDescription('Post ini akan dihantar ke Instagram sekarang, bukan ikut jadual.')
                    ->action(fn (SocialPost $r) => static::publishNow($r)),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()->visible(fn (SocialPost $r) => $r->status !== SocialPostStatus::Publishing),
            ]);
    }

    public static function canEdit(Model $record): bool
    {
        return $record->status->editable();
    }

    /** Status follows the form: a time means Scheduled, none means Draft. Editing clears a failure. */
    public static function applySchedule(array $data): array
    {
        return [...$data,
            'status' => filled($data['scheduled_at'] ?? null) ? SocialPostStatus::Scheduled : SocialPostStatus::Draft,
            'error' => null, 'attempts' => 0, 'ig_container_id' => null, 'container_created_at' => null,
        ];
    }

    public static function publishNow(SocialPost $post): void
    {
        if (! app(Instagram::class)->configured()) {
            Notification::make()->danger()->title('Instagram belum disambung')
                ->body('Isi INSTAGRAM_USER_ID dan INSTAGRAM_ACCESS_TOKEN dalam .env.')->send();

            return;
        }
        $post->fill(static::applySchedule(['scheduled_at' => now()]))->save();
        app(SocialPublisher::class)->run($post);

        match ($post->status) {
            SocialPostStatus::Published => Notification::make()->success()->title('Diterbitkan di Instagram')->send(),
            SocialPostStatus::Publishing => Notification::make()->info()->title('Instagram sedang memproses video')
                ->body('Ia akan diterbitkan sendiri dalam beberapa minit.')->send(),
            default => Notification::make()->danger()->title('Gagal')->body($post->error)->send(),
        };
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSocialPosts::route('/'),
            'create' => Pages\CreateSocialPost::route('/create'),
            'edit' => Pages\EditSocialPost::route('/{record}/edit'),
        ];
    }
}
