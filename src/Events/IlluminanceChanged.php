<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Events;

final readonly class IlluminanceChanged
{
    public function __construct(public int $sensorId, public float $lux)
    {
        if (!is_finite($lux) || $lux < 0) {
            throw new \InvalidArgumentException("Expected finite non-negative lux.");
        }
        if ($sensorId < 1) {
            throw new \InvalidArgumentException('Expected a persisted sensor ID.');
        }
    }
}
