<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Events;

final readonly class MotionDetected
{
    public function __construct(public int $sensorId)
    {
        if ($sensorId < 1) {
            throw new \InvalidArgumentException('Expected a persisted sensor ID.');
        }
    }
}
