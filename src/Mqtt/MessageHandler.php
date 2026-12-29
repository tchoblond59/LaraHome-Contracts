<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Mqtt;

interface MessageHandler
{
    /** Live messages only. The handler validates its own payload format. */
    public function handle(string $topic, string $payload): void;
}
