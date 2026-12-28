<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Plugins;

interface ProvidesMessageHandlers extends PluginInterface
{
    /** @return list<class-string> Listener classes for incoming messages. */
    public function messageHandlers(): array;
}
