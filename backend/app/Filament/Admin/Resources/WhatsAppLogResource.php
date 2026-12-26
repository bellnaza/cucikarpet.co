<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\WhatsAppLogResource\Pages;
use App\Models\WhatsAppLog;
use App\Services\OrderService;
use App\Support\OrderWhatsApp;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class WhatsAppLogResource extends Resource
{
    protected static ?string $model = WhatsAppLog::class;

    protected static ?string $slug = 'whatsapp-logs';

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationGroup = 'Operasi';

    protected static ?string $modelLabel = 'WhatsApp';

    protected static ?string $pluralModelLabel = 'WhatsApp pelanggan';

    protected static ?int $navigationSort = 5;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('order.customer');
    }

    public static function getNavigationBadge(): ?string
    {
        $failed = WhatsAppLog::where('status', 'failed')->count();

        return $failed ? (string) $failed : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order.customer.name')->label('Pelanggan')->searchable()->weight('medium')->placeholder('—')
                    ->description(fn (WhatsAppLog $r) => $r->to ? '+'.$r->to : null),
                Tables\Columns\TextColumn::make('order.number')->label('Order')->searchable()->placeholder('—'),
                Tables\Columns\TextColumn::make('template')->label('Mesej')->badge()->color('gray')
                    ->formatStateUsing(fn ($state) => OrderWhatsApp::TEMPLATES[$state] ?? $state),
                Tables\Columns\TextColumn::make('status')->label('Status')->badge()
                    ->color(fn ($state) => WhatsAppLog::COLORS[$state] ?? 'gray')
                    ->formatStateUsing(fn ($state) => WhatsAppLog::STATUSES[$state] ?? $state)
                    ->wrap()->description(fn (WhatsAppLog $r) => $r->error ? Str::limit($r->error, 120)
                        : ($r->status === 'queued' && $r->send_at?->isFuture() ? 'Akan dihantar '.$r->send_at->translatedFormat('j M, g:i a') : null)),
                Tables\Columns\TextColumn::make('created_at')->label('Dicipta')->dateTime('j M, g:i a')->sortable()
                    ->description(fn (WhatsAppLog $r) => $r->sent_at ? 'Dihantar '.$r->sent_at->translatedFormat('j M, g:i a') : null),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(WhatsAppLog::STATUSES),
                Tables\Filters\SelectFilter::make('template')->label('Mesej')->options(OrderWhatsApp::TEMPLATES),
            ])
            ->actions([
                Tables\Actions\Action::make('message')->label('Lihat mesej')->iconButton()->tooltip('Lihat mesej')->icon('heroicon-o-eye')->color('gray')
                    ->visible(fn (WhatsAppLog $r) => filled($r->text))
                    ->modalHeading(fn (WhatsAppLog $r) => OrderWhatsApp::TEMPLATES[$r->template] ?? $r->template)
                    ->modalDescription(fn (WhatsAppLog $r) => 'Kepada +'.$r->to)
                    ->modalContent(fn (WhatsAppLog $r) => new HtmlString('<div style="white-space:pre-wrap;overflow-wrap:anywhere">'.e($r->text).'</div>'))
                    ->modalSubmitAction(false)->modalCancelActionLabel('Tutup'),
                Tables\Actions\Action::make('resend')->label('Hantar semula')->iconButton()->tooltip('Hantar semula')->icon('heroicon-o-arrow-path')
                    ->visible(fn (WhatsAppLog $r) => $r->status === 'failed' && $r->order_id !== null)
                    ->action(function (WhatsAppLog $r) {
                        app(OrderService::class)->resendWhatsApp($r);
                        Notification::make()->title('WhatsApp dimasukkan semula ke baris gilir')->success()->send();
                    }),
            ])
            ->recordUrl(fn (WhatsAppLog $r) => $r->order_id ? OrderResource::getUrl('view', ['record' => $r->order_id]) : null)
            ->emptyStateHeading('Belum ada WhatsApp')
            ->emptyStateDescription('Mesej automatik kepada pelanggan akan disenaraikan di sini.')
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListWhatsAppLogs::route('/')];
    }
}
