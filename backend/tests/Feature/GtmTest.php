<?php

namespace Tests\Feature;

use App\Services\OrderService;

class GtmTest extends CkTestCase
{
    public function test_home_page_loads_gtm_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->get('/')->assertOk()
            ->assertSee('googletagmanager.com/gtm.js', false)
            ->assertSee('"GTM-P2QSFLPM"', false)
            ->assertSee('ns.html?id=GTM-P2QSFLPM', false);
    }

    public function test_gtm_is_off_outside_production(): void
    {
        $this->get('/')->assertOk()->assertDontSee('googletagmanager.com', false);
    }

    public function test_gtm_can_be_turned_off(): void
    {
        $this->app['env'] = 'production';
        config(['cucikarpet.gtm_id' => '']);

        $this->get('/')->assertOk()->assertDontSee('googletagmanager.com', false);
    }

    public function test_the_tracking_page_loads_gtm_without_its_secret_token(): void
    {
        $this->app['env'] = 'production';
        $order = app(OrderService::class)->create($this->customer(), [$this->carpet('standard', 6, 9)], []);

        $html = $this->get($order->trackingUrl())->assertOk()
            ->assertSee('googletagmanager.com/gtm.js', false)
            ->assertSee('<meta name="referrer" content="strict-origin">', false)
            ->getContent();

        preg_match_all('#<script>(.*?)</script>#s', $html, $scripts);
        $this->assertStringContainsString('"page_location":'.json_encode(route('track.form')), implode($scripts[1]));
        $this->assertStringNotContainsString($order->tracking_token, implode($scripts[1]));
    }
}
