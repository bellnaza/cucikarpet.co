<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GtmTest extends TestCase
{
    use RefreshDatabase;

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
}
