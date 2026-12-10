<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

class SocialCheckTest extends CkTestCase
{
    private const API = 'https://graph.facebook.com/v23.0/';

    private const TOKEN = 'EAAsecret-test-token-123';

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.instagram' => ['user_id' => '1784', 'access_token' => self::TOKEN, 'graph_version' => 'v23.0']]);
    }

    public function test_a_working_token_shows_the_account_permissions_and_limit(): void
    {
        Http::fake([
            self::API.'1784/content_publishing_limit*' => Http::response(['data' => [['quota_usage' => 2, 'config' => ['quota_total' => 100]]]]),
            self::API.'1784*' => Http::response(['username' => 'cucikarpet.co', 'followers_count' => 120, 'media_count' => 3]),
            self::API.'me/permissions' => Http::response(['data' => [
                ['permission' => 'instagram_basic', 'status' => 'granted'],
                ['permission' => 'instagram_content_publish', 'status' => 'granted'],
                ['permission' => 'ads_read', 'status' => 'declined'],
            ]]),
        ]);

        $this->artisan('social:check')
            ->expectsOutputToContain('@cucikarpet.co · 120 pengikut · 3 post')
            ->expectsOutputToContain('Kebenaran: instagram_basic, instagram_content_publish')
            ->expectsOutputToContain('2 / 100 dalam 24 jam')
            ->doesntExpectOutputToContain(self::TOKEN)
            ->assertExitCode(0);

        Http::assertNotSent(fn (Request $r) => $r->method() !== 'GET'); // read-only
    }

    public function test_a_missing_publish_permission_is_flagged(): void
    {
        Http::fake([
            self::API.'1784/content_publishing_limit*' => Http::response(['data' => []]),
            self::API.'1784*' => Http::response(['username' => 'cucikarpet.co']),
            self::API.'me/permissions' => Http::response(['data' => [['permission' => 'instagram_basic', 'status' => 'granted']]]),
        ]);

        $this->artisan('social:check')->expectsOutputToContain('Kebenaran kurang: instagram_content_publish');
    }

    public function test_a_unified_login_account_without_follower_counts_still_passes(): void
    {
        // What the live server saw: Meta's unified login has no followers_count on the account.
        Http::fake([
            self::API.'1784/content_publishing_limit*' => Http::response(['data' => [['quota_usage' => 0, 'config' => ['quota_total' => 100]]]]),
            self::API.'me/permissions' => Http::response(['data' => [
                ['permission' => 'instagram_basic', 'status' => 'granted'],
                ['permission' => 'instagram_content_publish', 'status' => 'granted'],
            ]]),
            self::API.'1784*' => fn (Request $r) => match ($r['fields']) {
                'id,username' => Http::response(['id' => '1784', 'username' => 'cucikarpet.co']),
                'media_count' => Http::response(['media_count' => 5]),
                default => Http::response(['error' => ['message' => '(#100) Tried accessing nonexisting field (followers_count)', 'code' => 100]], 400),
            },
        ]);

        $this->artisan('social:check')
            ->expectsOutputToContain('@cucikarpet.co · 5 post')
            ->doesntExpectOutputToContain('pengikut')
            ->expectsOutputToContain('0 / 100 dalam 24 jam')
            ->assertExitCode(0);
    }

    public function test_an_expired_token_says_what_to_do(): void
    {
        Http::fake([self::API.'*' => Http::response(['error' => ['message' => 'Error validating access token', 'code' => 190]], 400)]);

        $this->artisan('social:check')
            ->expectsOutputToContain('jana semula di Business Settings')
            ->assertExitCode(1);
    }

    public function test_an_instagram_login_token_gets_a_warning(): void
    {
        config(['services.instagram.access_token' => 'IGAAsomething']);
        Http::fake([self::API.'*' => Http::response(['error' => ['message' => 'Invalid OAuth access token', 'code' => 190]], 400)]);

        $this->artisan('social:check')->expectsOutputToContain('System User token')->assertExitCode(1);
    }

    public function test_nothing_set_says_so(): void
    {
        config(['services.instagram.access_token' => null]);
        Http::fake();

        $this->artisan('social:check')->expectsOutputToContain('Belum disambung')->assertExitCode(1);
        Http::assertNothingSent();
    }
}
