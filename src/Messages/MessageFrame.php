<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Messages;

final readonly class MessageFrame
{
    public function __construct(
        public int $node,
        public int $child,
        public int $command,
        public int $type,
        public int $ack,
        public string $value,
        public ?string $deviceType = null,
        public ?string $sensorName = null,
    ) {}
}
