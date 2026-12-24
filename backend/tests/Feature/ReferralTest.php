<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Filament\Admin\Resources\CustomerResource\Pages\ListCustomers;
use App\Filament\Admin\Resources\OrderResource\Pages\CreateOrder;
use App\Filament\Admin\Resources\OrderResource\Pages\EditOrder;
use App\Filament\Admin\Resources\OrderResource\Pages\ListOrders;
use App\Filament\Admin\Widgets\ReferralChart;
use App\Models\Customer;
use App\Models\Order;
use App\Services\OrderService;
use App\Support\Referral;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

class ReferralTest extends CkTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        config(['cucikarpet.deposit_percent' => 0]);
    }

    private function book(?string $cookie, string $phone = '019-876 5432'): Order
    {
        if ($cookie) {
            $this->withCookie(Referral::COOKIE, $cookie);
        }
        $this->post('/tempah', [
            'name' => 'Kawan', 'phone' => $phone, 'email' => 'kawan@example.com', 'address' => '2, Jalan Ujian',
            'pickup_date' => today()->addDay()->toDateString(), 'pickup_slot' => 'Pagi (9–12)',
            'items_json' => json_encode([['type' => 'standard', 'w' => 6, 'l' => 9, 'q' => 1]]),
        ])->assertSessionHasNoErrors()->assertRedirect();

        return Order::latest('id')->first();
    }

    public function test_a_flyer_visit_is_remembered_for_30_days_and_saved_on_the_booking(): void
    {
        $response = $this->get('/?ref=flyers')->assertOk()->assertCookie(Referral::COOKIE, 'flyers');
        $this->assertEqualsWithDelta(now()->addDays(30)->timestamp, $response->getCookie(Referral::COOKIE)->getExpiresTime(), 60);

        $order = $this->book('flyers');
        $this->assertSame('flyers', $order->referral);
        $this->assertEquals(172.80, (float) $order->total); // tracking only: the price doesn't change
    }

    public function test_a_customer_link_credits_that_customer(): void
    {
        $sharer = $this->customer();
        $this->get('/?ref='.strtolower($sharer->referral_code))->assertCookie(Referral::COOKIE, $sharer->referral_code);

        $order = $this->book($sharer->referral_code);
        $this->assertTrue($order->referrer->is($sharer));
        $this->assertSame(1, $sharer->referredOrders()->count());
    }

    public function test_the_latest_link_gets_the_credit(): void
    {
        $code = $this->customer()->referral_code;

        $this->withCookie(Referral::COOKIE, 'flyers')->get('/?ref='.$code)->assertCookie(Referral::COOKIE, $code);
        $this->withCookie(Referral::COOKIE, $code)->get('/?ref=flyers')->assertCookie(Referral::COOKIE, 'flyers');
        Cookie::flushQueuedCookies(); // the queue outlives a request inside one test
        $this->withCookie(Referral::COOKIE, $code)->get('/')->assertCookieMissing(Referral::COOKIE); // a plain visit changes nothing
    }

    public function test_unknown_codes_are_ignored(): void
    {
        foreach (['ZZZZZZ', 'google', '', '<script>'] as $bad) {
            $this->get('/?ref='.urlencode($bad))->assertOk()->assertCookieMissing(Referral::COOKIE);
        }
        $this->get('/?ref[]=flyers')->assertOk()->assertCookieMissing(Referral::COOKIE);
        $this->assertNull($this->book('ZZZZZZ')->referral);
    }

    public function test_the_same_phone_has_one_code_and_cannot_refer_itself(): void
    {
        $sharer = $this->customer(); // 012-345 6789
        $order = $this->book($sharer->referral_code, '+60 12 345 6789');

        $this->assertSame($sharer->referral_code, $order->customer->referral_code);
        $this->assertNull($order->referral);
    }

    public function test_the_tracking_page_shows_the_link_except_when_cancelled(): void
    {
        $order = app(OrderService::class)->create($this->customer(), [$this->carpet('standard', 6, 9)]);
        $link = Referral::url($order->customer->referral_code);
        $this->get($order->trackingUrl())->assertOk()->assertSee($link);

        $order->update(['status' => OrderStatus::Batal]);
        $this->get($order->trackingUrl())->assertOk()->assertDontSee($link);
    }

    public function test_the_admin_can_record_filter_and_change_a_referral(): void
    {
        $this->actingAs($this->user(UserRole::Admin));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $sharer = $this->customer();
        $friend = Customer::create(['name' => 'Kawan', 'phone' => '0198765432', 'address' => 'KL']);

        Livewire::test(CreateOrder::class)->fillForm([
            'customer_id' => $friend->id, 'referral' => $sharer->referral_code,
            'carpets' => [$this->carpet('standard', 6, 9)], 'notify_customer' => false,
        ])->call('create')->assertHasNoFormErrors();
        $order = Order::sole();
        $this->assertSame($sharer->referral_code, $order->referral);

        Livewire::test(ListOrders::class)->assertSee('Pelanggan Ujian')
            ->filterTable('referral', 'customer')->assertCanSeeTableRecords([$order])
            ->filterTable('referral', 'flyers')->assertCanNotSeeTableRecords([$order]);
        Livewire::test(ListCustomers::class)->assertTableColumnStateSet('referred_orders_count', 1, $sharer->id);

        Livewire::test(EditOrder::class, ['record' => $order->id])->assertFormSet(['referral' => $sharer->referral_code])
            ->fillForm(['referral' => 'flyers'])->call('save')->assertHasNoFormErrors();
        $this->assertSame('flyers', $order->fresh()->referral);

        Livewire::test(ReferralChart::class)->assertOk()->assertSee('Dari mana order datang');
    }
}
