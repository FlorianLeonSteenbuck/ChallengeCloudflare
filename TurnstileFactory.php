<?php

namespace ChallengeCloudflare;

class TurnstileFactory {
    public function challenge(
        KeyCache $cache, string $siteKey, string $secretKey,
        string $type = "hidden", array $types = [], array $buttons = [],
        array $inputs, string $ipname = "REMOTE_ADDR",
        string $localscript = __DIR__ . "/include/api.js",
        string $remotescript =
        "https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit"
    ): TurnstileFormDecorator {
        return new TurnstileFormDecorator(
            $siteKey,
            new ChallengeCloudflare(
                new TurnstileChallenge(
                    $siteKey, $secretKey,
                    $ipname, $cache,
                    $localscript, $remotescript
                )
            ),
            $buttons, $type, $types, ...$inputs
        );
    }
}
