<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Plugins;

interface ProvidesSettings extends PluginInterface
{
    /** @return array<string, string> Local device type => named route accepting a widget ID. */
    public function settingsRoutes(): array;
}
