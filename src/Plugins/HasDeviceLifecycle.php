<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Plugins;

interface HasDeviceLifecycle extends PluginInterface
{
    /** Called inside the host transaction after the device has been saved. */
    public function deviceCreated(string $type, string $id): void;

    /** Remove associated configuration before deleting the device. */
    public function deviceDeleting(string $type, string $id): void;
}
