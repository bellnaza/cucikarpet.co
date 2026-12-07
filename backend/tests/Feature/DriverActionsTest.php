<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Filament\Driver\Pages\TodayRoute;
use App\Models\Order;
use App\Models\Team;
use App\Services\OrderService;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

/** Driver buttons, called directly as a crafted Livewire request would. */
class DriverActionsTest extends CkTestCase
{
    private Team $team;

    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        $this->team = Team::create(['name' => 'Team A']);
    }

    private function order(OrderStatus $status, ?Team $team = null): Order
    {
        $order = app(OrderService::class)->create($this->customer(), [$this->carpet('standard', 5, 7)],
            ['pickup_date' => today(), 'delivery_date' => today(), 'team_id' => ($team ?? $this->team)->id]);
        $order->update(['status' => $status]);

        return $order->fresh();
    }

    private function driverPage()
    {
        $this->actingAs($this->user(UserRole::Driver, $this->team));

        return Livewire::test(TodayRoute::class);
    }

    /** Mount and submit an action like a crafted Livewire request, returning the test for status checks. */
    private function submit(string $action, array $data, Order $order)
    {
        $page = $this->driverPage()->call('mountAction', $action, ['order' => $order->id]);
        foreach ($data as $key => $value) {
            $page->set("mountedActionsData.0.$key", $value);
        }

        return $page->call('callMountedAction');
    }

    public function test_driver_completes_a_delivery_that_is_out_for_delivery(): void
    {
        $order = $this->order(OrderStatus::Hantar);

        $this->driverPage()->callAction('completeDelivery', ['payment_method' => 'tunai'], ['order' => $order->id])
            ->assertHasNoActionErrors();

        $order->refresh();
        $this->assertSame(OrderStatus::Selesai, $order->status);
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
    }

    public function test_driver_cannot_complete_or_mark_paid_a_new_order(): void
    {
        $order = $this->order(OrderStatus::Baru);

        $this->submit('completeDelivery', ['payment_method' => 'tunai'], $order)->assertStatus(409);

        $order->refresh();
        $this->assertSame(OrderStatus::Baru, $order->status);
        $this->assertSame(PaymentStatus::Unpaid, $order->payment_status);
    }

    public function test_driver_cannot_redo_pickup_after_collection_to_change_price(): void
    {
        $order = $this->order(OrderStatus::Cucian);
        $total = (string) $order->total;

        $this->submit('pickup', ['carpets' => [$this->carpet('velvet', 1, 1)]], $order)->assertStatus(409);

        $this->assertSame($total, (string) $order->fresh()->total);
        $this->assertSame(1, $order->items()->count());
    }

    public function test_driver_cannot_start_delivery_before_carpet_is_ready(): void
    {
        $order = $this->order(OrderStatus::Qc);

        $this->submit('startDelivery', [], $order)->assertStatus(409);

        $this->assertSame(OrderStatus::Qc, $order->fresh()->status);
    }

    public function test_driver_cannot_act_on_another_teams_order(): void
    {
        $order = $this->order(OrderStatus::Hantar, Team::create(['name' => 'Team B']));

        $this->submit('completeDelivery', ['payment_method' => 'tunai'], $order)->assertStatus(403);

        $this->assertSame(OrderStatus::Hantar, $order->fresh()->status);
    }

    public function test_driver_without_team_cannot_open_driver_panel(): void
    {
        $this->actingAs($this->user(UserRole::Driver))->get('/driver/laluan')->assertForbidden();
    }
}
