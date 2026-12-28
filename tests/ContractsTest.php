<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Tests;

use InvalidArgumentException;
use LaraHome\Contracts\Capabilities\Switchable;
use LaraHome\Contracts\Data\CommandResult;
use LaraHome\Contracts\Data\PluginDefinition;
use LaraHome\Contracts\Devices\DeviceInterface;
use LaraHome\Contracts\Enums\CommandStatus;
use LaraHome\Contracts\Plugins\HasLifecycle;
use LaraHome\Contracts\Plugins\PluginInterface;
use PHPUnit\Framework\TestCase;

final class ContractsTest extends TestCase
{
    public function testRelayCanBeDiscoveredWithoutLifecycleHooks(): void
    {
        $plugin = new class implements PluginInterface {
            public function definition(): PluginDefinition
            {
                return new PluginDefinition('example/relay', 'Relay');
            }

            public function devices(): array
            {
                return ['relay' => TestRelay::class];
            }
        };

        self::assertNotInstanceOf(HasLifecycle::class, $plugin);
        self::assertSame('example/relay', $plugin->definition()->id);
        $class = $plugin->devices()['relay'];
        $device = new $class('kitchen');
        self::assertInstanceOf(DeviceInterface::class, $device);
        self::assertInstanceOf(Switchable::class, $device);
        self::assertSame('kitchen', $device->id());
    }

    public function testSentCommandDoesNotConfirmDeviceState(): void
    {
        $relay = new TestRelay('kitchen');
        self::assertSame(CommandStatus::Sent, $relay->turnOn()->status);
        self::assertNull($relay->isOn());
        $relay->report(true);
        self::assertSame(CommandStatus::Sent, $relay->turnOff()->status);
        self::assertTrue($relay->isOn());
        $relay->report(false);
        self::assertFalse($relay->isOn());
    }

    public function testBlankPluginIdIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new PluginDefinition(' ', 'Relay');
    }

    public function testBlankNameIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new PluginDefinition('example/relay', '');
    }

    public function testBlankCommandIdIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new CommandResult('', CommandStatus::Pending);
    }
}

final class TestRelay implements DeviceInterface, Switchable
{
    private ?bool $state = null;

    public function __construct(private readonly string $id) {}

    public function id(): string
    {
        return $this->id;
    }

    public function turnOn(): CommandResult
    {
        return new CommandResult('cmd-1', CommandStatus::Sent);
    }

    public function turnOff(): CommandResult
    {
        return new CommandResult('cmd-2', CommandStatus::Sent);
    }

    public function report(bool $state): void
    {
        $this->state = $state;
    }

    public function isOn(): ?bool
    {
        return $this->state;
    }
}
