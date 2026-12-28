<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Plugins;

interface ProvidesScheduledTasks extends PluginInterface
{
    /** @return array<string, string> Command name => cron expression. */
    public function scheduledTasks(): array;
}
