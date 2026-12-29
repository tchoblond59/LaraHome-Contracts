<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Plugins;

use LaraHome\Contracts\Messages\MessageDescription;
use LaraHome\Contracts\Messages\MessageFrame;

interface ProvidesMessageDescriptions extends PluginInterface
{
    /** Pure interpretation only. Return null for unknown frames. */
    public function describeMessage(MessageFrame $frame): ?MessageDescription;
}
