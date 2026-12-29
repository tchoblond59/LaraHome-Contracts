<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Tests;

use LaraHome\Contracts\Events\IlluminanceChanged;
use LaraHome\Contracts\Events\MotionDetected;
use LaraHome\Contracts\Events\PresenceChanged;
use PHPUnit\Framework\TestCase;

final class ObservationTest extends TestCase
{
    public function testEventsPreserveAbsenceAndDarkness(): void
    {
        self::assertFalse((new PresenceChanged(2, false))->present);
        self::assertSame(0.0, (new IlluminanceChanged(2, 0))->lux);
        self::assertSame(2, (new MotionDetected(2))->sensorId);
        $this->expectException(\InvalidArgumentException::class);
        new MotionDetected(0);
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('invalidLux')]
    public function testInvalidLux(float $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new IlluminanceChanged(1, $value);
    }

    public static function invalidLux(): array
    {
        return [[-1.0], [INF], [NAN]];
    }
}
