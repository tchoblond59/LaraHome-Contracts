<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Tests;

use LaraHome\Contracts\Actions\ActionInterface;
use LaraHome\Contracts\Actions\SupportsPreview;
use LaraHome\Contracts\Devices\BatchStateProvider;
use LaraHome\Contracts\Devices\HasState;
use LaraHome\Contracts\Plugins\HasDeviceLifecycle;
use LaraHome\Contracts\Plugins\PluginInterface;
use LaraHome\Contracts\Plugins\ProvidesMessageHandlers;
use LaraHome\Contracts\Plugins\ProvidesScheduledTasks;
use LaraHome\Contracts\Plugins\ProvidesSettings;
use PHPUnit\Framework\TestCase;

final class ExtensionsTest extends TestCase
{
    public function testExtensionsRemainOptionalAndFrameworkIndependent(): void
    {
        foreach ([HasDeviceLifecycle::class, ProvidesSettings::class, ProvidesMessageHandlers::class, ProvidesScheduledTasks::class] as $extension) {
            self::assertTrue(is_subclass_of($extension, PluginInterface::class));
        }
        self::assertTrue(is_subclass_of(BatchStateProvider::class, HasState::class));
        self::assertTrue(is_subclass_of(SupportsPreview::class, ActionInterface::class));
    }
}
