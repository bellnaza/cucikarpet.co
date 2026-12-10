<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Thin client for the Instagram Graph API content publishing endpoints.
 * Publishing is two steps: create a media container from a public URL, then publish it.
 * Videos (Reels, video Stories, carousel videos) need processing time in between.
 */
class Instagram
{
    public function configured(): bool
    {
        return filled(config('services.instagram.user_id')) && filled(config('services.instagram.access_token'));
    }

    private function client(): PendingRequest
    {
        return Http::baseUrl('https://graph.facebook.com/'.config('services.instagram.graph_version'))
            ->withToken((string) config('services.instagram.access_token'))
            ->acceptJson()->timeout(30)->connectTimeout(5);
    }

    private function user(): string
    {
        return (string) config('services.instagram.user_id');
    }

    /**
     * Read-only: the connected account, e.g. ['username' => 'cucikarpet.co', 'media_count' => 3].
     * Only `username` is required. Which other fields exist depends on how the account is
     * connected (through a Facebook Page or Meta's unified login), so each is asked for on its own
     * and quietly left out when Meta says it does not exist (#100).
     */
    public function account(): array
    {
        $a = $this->call('account', fn (PendingRequest $c) => $c->get($this->user(), ['fields' => 'id,username']));
        foreach (['followers_count', 'media_count'] as $field) {
            try {
                $a += $this->call($field, fn (PendingRequest $c) => $c->get($this->user(), ['fields' => $field]));
            } catch (InstagramException) {
                // not available on this kind of connection; not needed to publish
            }
        }

        return $a;
    }

    /** Read-only: posts published through the API in the last 24 hours, and the cap. */
    public function publishingLimit(): array
    {
        $d = $this->call('publishing limit', fn (PendingRequest $c) => $c->get($this->user().'/content_publishing_limit', ['fields' => 'config,quota_usage']))['data'][0] ?? [];

        return ['used' => (int) ($d['quota_usage'] ?? 0), 'max' => (int) ($d['config']['quota_total'] ?? 0)];
    }

    /** Read-only: permissions the token was granted, e.g. ['instagram_basic', 'instagram_content_publish']. */
    public function permissions(): array
    {
        $d = $this->call('permissions', fn (PendingRequest $c) => $c->get('me/permissions'));

        return collect($d['data'] ?? [])->where('status', 'granted')->pluck('permission')->values()->all();
    }

    /** @param  array<string, scalar>  $params  e.g. image_url, video_url, media_type, caption, children */
    public function createContainer(array $params): string
    {
        return (string) $this->call('create container', fn (PendingRequest $c) => $c->asForm()->post($this->user().'/media', array_filter($params, fn ($v) => $v !== null)))['id'];
    }

    /** IN_PROGRESS, FINISHED, PUBLISHED, ERROR or EXPIRED. */
    public function containerStatus(string $containerId): string
    {
        return (string) ($this->call('container status', fn (PendingRequest $c) => $c->get($containerId, ['fields' => 'status_code']))['status_code'] ?? 'IN_PROGRESS');
    }

    /** Publish a finished container; returns the new media id. */
    public function publish(string $containerId): string
    {
        return (string) $this->call('publish', fn (PendingRequest $c) => $c->asForm()->post($this->user().'/media_publish', ['creation_id' => $containerId]))['id'];
    }

    public function permalink(string $mediaId): ?string
    {
        try {
            $r = $this->client()->get($mediaId, ['fields' => 'permalink']);
        } catch (ConnectionException) {
            return null;
        }

        return $r->successful() ? $r->json('permalink') : null; // Stories have none; never worth failing over
    }

    /** Run one request; no reply at all (timeout, DNS) becomes httpStatus 0 instead of escaping. */
    private function call(string $what, callable $request): array
    {
        try {
            $r = $request($this->client());
        } catch (ConnectionException $e) {
            throw new InstagramException("Instagram {$what}: tiada jawapan ({$e->getMessage()})", 0, 0, false);
        }

        return $this->check($r, $what);
    }

    private function check(Response $r, string $what): array
    {
        if ($r->successful() && is_array($r->json())) {
            return $r->json();
        }
        // Meta's error object, e.g. {"error":{"message":"...","code":190,"error_subcode":463}}
        $e = (array) $r->json('error', []);
        $message = $e['error_user_msg'] ?? $e['message'] ?? Str::limit(trim($r->body()), 200);

        throw new InstagramException("Instagram {$what}: {$message}", $r->status(), (int) ($e['code'] ?? 0), (bool) ($e['is_transient'] ?? false));
    }
}
