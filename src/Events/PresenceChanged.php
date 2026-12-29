<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Events;

final readonly class PresenceChanged
{
    public function __construct(public int $sensorId, public bool $present)
    {
        if ($sensorId < 1) {
            throw new \InvalidArgumentException('Expected a persisted sensor ID.');
        }
    }
}
