<?php

namespace ChallengeCloudflare;

use Wall\ChallengeFormDecorator;

final class TurnstileFormDecorator extends ChallengeFormDecorator {
    public function __construct(
        TurnstileChallenge $challenge,
        private string $siteKey,
        array $buttons = [],
        string $type = "hidden",
        array $types = [],
        string...$inputs
    ) {
        parent::__construct(
            $challenge, $buttons, $type, $types, ...$inputs
        );
    }

    protected function fragment(string $method, string $mime) {
        $data = parent::fragment($method, $mime);
        if (!is_array($data)) {
            return $data;
        }
        $data["sitekey"] = $this->siteKey;
        return $data;
    }

    protected function close(string $method, string $mime): string {
        $closure = parent::close($method, $mime);
        $snippet = "function(){this.parent.form.submit()};";
        return "<div class=\"cf-turnstile\"" .
            " data-sitekey=\"{$this->siteKey}\"" .
            " data-expired-callback=\"$snippet\"" .
            " data-unsupported-callback=\"$snippet\"" .
            " data-timeout-callback=\"$snippet\"" .
            " data-callback=\"$snippet\"" .
            " data-response-field=\"true\"" .
            " data-response-field-name=\"cf-turnstile-response\">" .
            "</div>" .
            $closure;
    }
} 
