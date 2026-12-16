<?php

namespace App\Filament\Admin\Resources\OrderResource;

use App\Enums\DepositStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Order;
use App\Services\DepositService;
use App\Services\OrderPricing;
use App\Services\OrderService;
use App\Services\WhatsAppHub;
use App\Support\OrderWhatsApp;
use Filament\Actions\Action as PageAction;
use Filament\Forms;
use Filament\Notifications\Actions\Action as NotificationAction;
use Filament\Notifications\Notification;

/**
 * Order actions shared by the table (Filament\Tables\Actions\Action) and the
 * view page (Filament\Actions\Action). Pass the action class to build.
 */
class OrderActions
{
    public static function next(string $class = PageAction::class)
    {
        return $class::make('nextStatus')
            ->label(fn (Order $record) => 'Tukar ke: '.$record->status->next()?->getLabel())
            ->icon('heroicon-o-arrow-right-circle')
            ->color('primary')
            ->visible(fn (Order $record) => $record->status !== OrderStatus::Batal && $record->status->next() !== null)
            ->modalHeading(fn (Order $record) => $record->number.' → '.$record->status->next()?->getLabel())
            ->modalSubmitActionLabel('Tukar status')
            ->form(fn (Order $record) => ($record->status->next()?->emailTemplate() && $record->customer?->email)
                ? [Forms\Components\Toggle::make('notify')->label('Emel pelanggan ('.$record->customer->email.')')->default(true)]
                : [Forms\Components\Placeholder::make('info')->label('')->content('Tiada emel dihantar untuk langkah ini.')])
            ->action(function (Order $record, array $data) {
                $to = $record->status->next();
                app(OrderService::class)->changeStatus($record, $to, auth()->user(), null, (bool) ($data['notify'] ?? false));
                Notification::make()->title($record->number.': '.$to->getLabel())->success()->send();
            });
    }

    public static function setStatus(string $class = PageAction::class)
    {
        return $class::make('setStatus')
            ->label('Tetapkan status')
            ->icon('heroicon-o-adjustments-horizontal')
            ->color('gray')
            ->fillForm(fn (Order $record) => ['status' => $record->status->value, 'notify' => false])
            ->form([
                Forms\Components\Select::make('status')->label('Status')->options(OrderStatus::options())->required(),
                Forms\Components\TextInput::make('note')->label('Nota (pilihan)')->maxLength(200),
                Forms\Components\Toggle::make('notify')->label('Emel pelanggan jika ada templat untuk status ini'),
            ])
            ->action(function (Order $record, array $data) {
                $to = OrderStatus::from($data['status']);
                app(OrderService::class)->changeStatus($record, $to, auth()->user(), $data['note'] ?? null, (bool) $data['notify']);
                Notification::make()->title($record->number.': '.$to->getLabel())->success()->send();
            });
    }

    public static function markPaid(string $class = PageAction::class)
    {
        return $class::make('markPaid')
            ->label(fn (Order $record) => 'Tanda dibayar '.OrderPricing::rm($record->balanceDue()))
            ->icon('heroicon-o-banknotes')
            ->color('success')
            ->visible(fn (Order $record) => ! $record->isPaid() && ! in_array($record->status, [OrderStatus::Batal, OrderStatus::Deposit], true))
            ->form([
                Forms\Components\Select::make('payment_method')->label('Kaedah bayaran')->options(PaymentMethod::class)->required(),
            ])
            ->action(function (Order $record, array $data) {
                $method = $data['payment_method'] instanceof PaymentMethod ? $data['payment_method'] : PaymentMethod::from($data['payment_method']);
                app(OrderService::class)->markPaid($record, $method, auth()->user());
                Notification::make()->title($record->number.' ditanda dibayar')->success()->send();
            });
    }

    public static function markUnpaid(string $class = PageAction::class)
    {
        return $class::make('markUnpaid')
            ->label('Tanda belum bayar')
            ->icon('heroicon-o-arrow-uturn-left')
            ->color('gray')
            ->visible(fn (Order $record) => $record->isPaid())
            ->requiresConfirmation()
            ->action(fn (Order $record) => app(OrderService::class)->markUnpaid($record, auth()->user()));
    }

    /** After transferring a cancelled booking's deposit back to the customer. */
    public static function markRefunded(string $class = PageAction::class)
    {
        return $class::make('markRefunded')
            ->label(fn (Order $record) => 'Deposit '.OrderPricing::rm($record->deposit_amount).' sudah dipulangkan')
            ->icon('heroicon-o-receipt-refund')
            ->color('danger')
            ->visible(fn (Order $record) => $record->deposit_status === DepositStatus::RefundDue)
            ->modalHeading(fn (Order $record) => 'Pulangkan deposit '.$record->number)
            ->modalDescription(fn (Order $record) => 'Pindahkan '.OrderPricing::rm($record->deposit_amount).' ke: '.($record->refund_details ?: '(tiada butiran bank: hubungi pelanggan)').'. Pelanggan akan diemel selepas ditanda.')
            ->modalSubmitActionLabel('Sudah dipindahkan')
            ->action(function (Order $record) {
                app(DepositService::class)->markRefunded($record, auth()->user());
                Notification::make()->title($record->number.': deposit ditanda dipulangkan')->success()->send();
            });
    }

    /** For orders keyed in from a WhatsApp lead: ask for the deposit and send the payment link. */
    public static function requestDeposit(string $class = PageAction::class)
    {
        return $class::make('requestDeposit')
            ->label(fn (Order $record) => $record->deposit_status === DepositStatus::Pending ? 'Pautan deposit' : 'Minta deposit')
            ->icon('heroicon-o-credit-card')
            ->color('warning')
            ->visible(fn (Order $record) => app(DepositService::class)->canRequest($record))
            ->modalHeading(fn (Order $record) => 'Deposit untuk '.$record->number)
            ->modalDescription(fn (Order $record) => 'Anggaran '.OrderPricing::rm($record->total).'. Pelanggan bayar melalui FPX di halaman semak order, dan deposit ditanda dibayar secara automatik.')
            ->fillForm(fn (Order $record) => [
                'amount' => self::suggestedDeposit($record),
                'send' => app(WhatsAppHub::class)->enabled(),
            ])
            ->form([
                Forms\Components\TextInput::make('amount')->label('Deposit (RM)')->numeric()->minValue(0)->maxValue(fn (Order $record) => max(0, (float) $record->total))
                    ->required()->prefix('RM')
                    ->default(fn (Order $record) => self::suggestedDeposit($record))
                    ->placeholder(fn (Order $record) => number_format(OrderPricing::depositFor((float) $record->total), 2, '.', ''))
                    ->hintAction(Forms\Components\Actions\Action::make('usePercent')
                        ->label(fn (Order $record) => 'Isi '.(float) config('cucikarpet.deposit_percent').'% ('.OrderPricing::rm(OrderPricing::depositFor((float) $record->total)).')')
                        ->action(fn (Forms\Set $set, Order $record) => $set('amount', OrderPricing::depositFor((float) $record->total))))
                    ->helperText(fn (Order $record) => (float) config('cucikarpet.deposit_percent').'% daripada anggaran '.OrderPricing::rm($record->total).'. Isi 0 untuk batalkan permintaan.'),
                Forms\Components\Toggle::make('send')->label('Hantar WhatsApp automatik dari nombor cucikarpet')
                    ->visible(fn () => app(WhatsAppHub::class)->enabled()),
            ])
            ->modalSubmitActionLabel('Simpan')
            ->action(function (Order $record, array $data) {
                $order = app(DepositService::class)->request($record, (float) $data['amount'], auth()->user());
                if (! $order->awaitsDeposit()) {
                    Notification::make()->title($order->number.': permintaan deposit dibatalkan')->success()->send();

                    return;
                }
                if ($data['send'] ?? false) {
                    app(OrderService::class)->queueWhatsApp($order, 'deposit', (string) round($order->deposit_amount * 100));
                }
                $text = OrderWhatsApp::text($order, 'deposit');
                Notification::make()->success()->persistent()
                    ->title($order->number.': deposit '.OrderPricing::rm($order->deposit_amount).' diminta')
                    ->body(($data['send'] ?? false) ? 'Pautan bayaran sedang dihantar melalui WhatsApp.' : 'Hantar pautan bayaran kepada pelanggan melalui WhatsApp.')
                    ->actions([
                        NotificationAction::make('wa')->label('Buka WhatsApp dengan mesej')->button()
                            ->url('https://wa.me/'.$order->customer->whatsappNumber().'?text='.rawurlencode($text), shouldOpenInNewTab: true),
                        NotificationAction::make('link')->label('Buka halaman bayaran')->link()
                            ->url($order->trackingUrl(), shouldOpenInNewTab: true),
                    ])->send();
            });
    }

    /** After checking a DuitNow QR / bank transfer receipt the customer sent on WhatsApp. */
    public static function confirmDeposit(string $class = PageAction::class)
    {
        return $class::make('confirmDeposit')
            ->label('Sahkan deposit manual')
            ->icon('heroicon-o-check-badge')
            ->color('success')
            ->visible(fn (Order $record) => $record->canConfirmDepositManually())
            ->modalHeading(fn (Order $record) => 'Sahkan deposit '.$record->number)
            ->modalDescription('Semak resit dahulu: nama penerima, jumlah dan tarikh mesti betul, dan wang sudah masuk ke akaun. Deposit akan ditanda dibayar dan ditolak daripada jumlah akhir.')
            ->fillForm(fn (Order $record) => ['amount' => (float) $record->deposit_amount, 'method' => 'DuitNow QR'])
            ->form([
                Forms\Components\TextInput::make('amount')->label('Jumlah diterima (RM)')->prefix('RM')->numeric()->minValue(0.01)
                    ->maxValue(fn (Order $record) => max(0.01, (float) $record->total))->required(),
                Forms\Components\Select::make('method')->label('Kaedah')->required()
                    ->options(['DuitNow QR' => 'DuitNow QR', 'Pindahan bank' => 'Pindahan bank']),
                Forms\Components\TextInput::make('reference')->label('No. rujukan resit (pilihan)')->maxLength(64),
            ])
            ->modalSubmitActionLabel('Sahkan deposit')
            ->action(function (Order $record, array $data) {
                $order = app(DepositService::class)->confirmManually($record, (float) $data['amount'], $data['method'], $data['reference'] ?? null, auth()->user());
                Notification::make()->success()->title($order->number.': deposit '.OrderPricing::rm($order->deposit_amount).' disahkan')->send();
            });
    }

    /** The amount already asked for, or the deposit percentage of the estimate. */
    private static function suggestedDeposit(Order $order): float
    {
        $asked = $order->deposit_status === DepositStatus::Pending ? (float) $order->deposit_amount : 0.0;

        return $asked > 0 ? $asked : OrderPricing::depositFor((float) $order->total);
    }

    public static function whatsapp(string $class = PageAction::class)
    {
        return $class::make('whatsapp')
            ->label('WhatsApp')
            ->icon('heroicon-o-chat-bubble-left-right')
            ->color('gray')
            ->url(fn (Order $record) => 'https://wa.me/'.$record->customer->whatsappNumber())
            ->openUrlInNewTab();
    }
}
