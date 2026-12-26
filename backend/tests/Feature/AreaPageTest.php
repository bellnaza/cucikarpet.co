<?php

namespace Tests\Feature;

use App\Models\CarpetType;
use App\Support\Referral;

/** The service area pages, /cuci-karpet-{area}. */
class AreaPageTest extends CkTestCase
{
    public function test_each_area_has_its_own_title_heading_and_structured_data(): void
    {
        config(['app.url' => 'https://cucikarpet.co']);
        $titles = [];
        foreach (config('areas') as $slug => $area) {
            $html = $this->get('/cuci-karpet-'.$slug)->assertOk()->assertDontSee('hreflang="en"', false)->getContent();
            preg_match('#<title>(.*?)</title>#', $html, $title);
            $titles[] = $title[1];
            $this->assertLessThanOrEqual(60, mb_strlen(html_entity_decode($title[1])));
            $this->assertLessThanOrEqual(160, mb_strlen($area['description']), $slug);
            $this->assertSame(1, substr_count($html, '<h1'));
            $this->assertStringContainsString("<em>{$area['name']}</em>", $html);

            preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
            $graph = json_decode($m[1], true, flags: JSON_THROW_ON_ERROR)['@graph'];
            $this->assertSame($area['name'], $graph[0]['areaServed']['name']);
            $this->assertSame('https://cucikarpet.co/cuci-karpet-'.$slug, $graph[1]['itemListElement'][1]['item']);
        }
        $this->assertSame($titles, array_unique($titles));
    }

    public function test_no_two_areas_share_their_text(): void
    {
        $text = [];
        foreach (config('areas') as $area) {
            array_push($text, $area['description'], $area['intro'], $area['topic'][0], ...$area['topic'][1], ...array_merge(...$area['faq']));
        }
        $this->assertSame($text, array_values(array_unique($text)));
    }

    public function test_the_example_follows_the_admins_prices_and_the_pickup_fee(): void
    {
        $this->get('/cuci-karpet-subang-jaya')->assertSee('RM15.00')->assertSee('RM63.00'); // 4×6 velvet RM48 + RM15
        CarpetType::where('code', 'standard')->update(['rate_per_sqft' => 4]);
        $this->get('/cuci-karpet-shah-alam')->assertSee('RM320.00')->assertSee('Percuma'); // 8×10 × RM4
    }

    public function test_the_home_page_links_to_every_area_and_referrals_are_remembered(): void
    {
        $home = $this->get('/');
        foreach (array_keys(config('areas')) as $slug) {
            $home->assertSee('href="'.route('area', $slug).'"', false);
        }
        $this->get('/cuci-karpet-klang?ref=flyers')->assertCookie(Referral::COOKIE);
        $this->get('/cuci-karpet-johor')->assertNotFound();
    }
}
