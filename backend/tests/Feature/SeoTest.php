<?php

namespace Tests\Feature;

use App\Models\CarpetType;
use App\Support\Referral;

class SeoTest extends CkTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.url' => 'https://cucikarpet.co']);
    }

    public function test_every_address_of_the_home_page_names_the_same_original(): void
    {
        foreach (['/', '/?ref=flyers', 'https://www.cucikarpet.co/'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('<link rel="canonical" href="https://cucikarpet.co/">', $html);
            foreach (['<title>', 'name="description"', '<h1'] as $once) {
                $this->assertSame(1, substr_count($html, $once), $once);
            }
        }
    }

    public function test_each_address_holds_one_language_and_names_the_other(): void
    {
        $pages = [
            '/' => ['ms', 'https://cucikarpet.co/', 'en', 'Bagaimana harga dikira?', 'How is the price worked out?'],
            '/en' => ['en', 'https://cucikarpet.co/en', 'ms', 'How is the price worked out?', 'Bagaimana harga dikira?'],
        ];

        foreach ($pages as $path => [$lang, $canonical, $other, $own, $foreign]) {
            $this->get($path)->assertOk()
                ->assertSee('<html lang="'.$lang.'">', false)
                ->assertSee('<link rel="canonical" href="'.$canonical.'">', false)
                ->assertSee('<link rel="alternate" hreflang="ms" href="https://cucikarpet.co/">', false)
                ->assertSee('<link rel="alternate" hreflang="en" href="https://cucikarpet.co/en">', false)
                ->assertSee($own)
                ->assertDontSee($foreign)
                ->assertDontSee('<span class="'.$other.'">', false);
        }
    }

    public function test_the_two_languages_stay_in_plain_pairs(): void
    {
        // home() cuts one language out with a regex, which a <span> inside one of these would break.
        $view = file_get_contents(resource_path('views/site.blade.php'));
        $pairs = preg_match_all('#<span class="ms">(?:(?!</?span).)*</span>\s*<span class="en">(?:(?!</?span).)*</span>#s', $view);

        $this->assertSame(substr_count($view, '<span class="ms">'), $pairs);
        $this->assertSame(substr_count($view, '<span class="en">'), $pairs);
    }

    public function test_the_english_page_remembers_a_referral_and_gets_its_form_errors_back(): void
    {
        $this->get('/en?ref=flyers')->assertCookie(Referral::COOKIE);
        $this->get('/en')->assertSee('<option value="Pagi (9–12)" >Morning (9–12)</option>', false);
        $this->from('/en')->post('/tempah', [])->assertRedirect('/en');
    }

    public function test_prices_from_the_admin_are_in_the_html_and_the_structured_data(): void
    {
        CarpetType::where('code', 'shaggy')->update(['rate_per_sqft' => 4.10]);

        $html = $this->get('/')->assertSee('RM4.10 <small>/ sqft</small>', false)->assertSee('RM143.50')->getContent();

        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $graph = json_decode($m[1], true, flags: JSON_THROW_ON_ERROR)['@graph'];
        $offers = $graph[2]['hasOfferCatalog']['itemListElement'];
        $this->assertSame(['5.00', '4.10', '3.20', '2.00'], array_column(array_column($offers, 'priceSpecification'), 'price'));
    }

    public function test_the_sitemap_lists_the_home_page_and_private_pages_stay_out_of_google(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=utf-8')->getContent();
        $locs = [];
        foreach (simplexml_load_string($xml)->url as $url) {
            $locs[] = (string) $url->loc;
        }
        $this->assertSame([
            'https://cucikarpet.co/', 'https://cucikarpet.co/en',
            'https://cucikarpet.co/cuci-karpet-kuala-lumpur', 'https://cucikarpet.co/cuci-karpet-shah-alam',
            'https://cucikarpet.co/cuci-karpet-petaling-jaya', 'https://cucikarpet.co/cuci-karpet-subang-jaya',
            'https://cucikarpet.co/cuci-karpet-klang',
        ], $locs);
        foreach ($locs as $loc) {
            $this->get($loc)->assertOk()->assertSee('<link rel="canonical" href="'.$loc.'">', false);
        }

        $this->get('/semak')->assertSee('<meta name="robots" content="noindex">', false);
        $this->get('/admin/login')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get('/')->assertHeaderMissing('X-Robots-Tag');
    }
}
