<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Plugins;

use LaraHome\Contracts\Mqtt\MessageHandler;

interface ProvidesMqttSubscriptions extends PluginInterface
{
    /** @return array<string, class-string<MessageHandler>> MQTT filter => handler */
    public function mqttSubscriptions(): array;
}
