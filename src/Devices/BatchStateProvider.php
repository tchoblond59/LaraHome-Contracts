<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Devices;

interface BatchStateProvider extends HasState
{
    /** @param list<int|string> $sensorIds @return iterable<int|string, mixed> Indexed by sensor ID. */
    public static function readings(array $sensorIds): iterable;
}
