<?php

namespace ChallengeCloudflare;

use Wall\BrowserChallenge;
use CacheMore\LazyResource;
use Catcher\KeyCache;

use Symfony\Component\HttpClient\Psr18Client;
use Turnstile\Client\Client;
use Turnstile\Error\Code;
use Turnstile\Turnstile;

class TurnstileChallenge implements BrowserChallenge {
    private Turnstile $turnstile;
    private LazyResource $api;
    private ?string $ip = null;

    public function __construct(
        private string $siteKey,
        private string $secretKey,
        private string $ipname = "REMOTE_ADDR",
        KeyCache $cache,
        string $localscript = __DIR__ . "/include/api.js",
        string $remotescript =
        "https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit"
    ) {
        $this->api = new LazyResource($cache, $localscript, $remotescript);
    }

    public function support(string $useragent, ?array $params): bool {
        return true;
    }

    public function boot(string $useragent, ?array $params): void {
        $this->turnstile = new Turnstile(
            client: new Client(
                new Psr18Client(),
            ),
            secretKey: $this->secretKey,
        );

        if (is_array($params) && array_key_exists($this->ipname, $params)) {
            $this->ip = $params[$this->ipname];
        }
    }

    public function creation() {
        return $this->siteKey;
    }

    public function target() {
        return "Browser";
    }

    public function select($solve) {
        if (is_array($solve)) {
            return $solve["cf-turnstile-response"];
        }
        return $solve;
    }

    public function verify($select): bool {
        if (!is_string($select)) {
            return false;
        }
        return (bool) $turnstile->verify($select, $this->ip)->success;
    }

    public function serve(string $method, string $mime, $creation) {
        return $this->api->contents();
    }
}
