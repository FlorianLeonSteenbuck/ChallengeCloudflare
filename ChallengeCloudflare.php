<?php

namespace ChallengeCloudflare;

use Wall\BrowserThroughChallenge;

class ChallengeCloudflare extends BrowserThroughChallenge {
    public function __construct(TurnstileChallenge $challenge) {
        parent::__construct($challenge);
    }

    protected function with(
        ?$seed = null, string $useragent, ?array $params
    ): ?BrowserChallenge {
        return $this->challenge()[0];
    }
}
