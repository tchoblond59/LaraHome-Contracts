<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Tests;

use DateTimeImmutable;
use InvalidArgumentException;
use LaraHome\Contracts\Actions\ActionInterface;
use LaraHome\Contracts\Actions\ProvidesActions;
use LaraHome\Contracts\Data\ActionDefinition;
use LaraHome\Contracts\Data\ActionParameter;
use LaraHome\Contracts\Data\CommandResult;
use LaraHome\Contracts\Data\DeviceState;
use LaraHome\Contracts\Data\PluginDefinition;
use LaraHome\Contracts\Data\WidgetDefinition;
use LaraHome\Contracts\Devices\HasState;
use LaraHome\Contracts\Enums\CommandStatus;
use LaraHome\Contracts\Enums\ParameterType;
use LaraHome\Contracts\Widgets\ProvidesWidgets;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DashboardTest extends TestCase
{
    public function testWidgetExposesOnlyPublicMetadata(): void
    {
        $plugin = new class implements ProvidesWidgets {
            public function definition(): PluginDefinition
            {
                return new PluginDefinition('example/light', 'Light');
            }

            public function devices(): array
            {
                return ['light' => TestLight::class];
            }

            public function widgets(): array
            {
                return [new WidgetDefinition('level', 'Level', 'core.dimmer', 'dimmable')];
            }
        };

        self::assertJsonStringEqualsJsonString(
            '{"id":"level","name":"Level","component":"core.dimmer","capability":"dimmable","stateKey":null}',
            json_encode($plugin->widgets()[0]->definition(), JSON_THROW_ON_ERROR),
        );
    }

    public function testCommandAndObservedStateAreIndependent(): void
    {
        $device = new TestLight();
        $action = $device->actions()[0];
        $input = ['brightness' => 80];
        $action->definition()->validate($input);
        self::assertSame(CommandStatus::Sent, $action->execute($input)->status);
        self::assertJsonStringEqualsJsonString(
            '{"deviceId":"42","state":{"brightness":0},"available":true,"lastSeen":"2026-12-28T15:42:00.000+01:00"}',
            json_encode($device->state(), JSON_THROW_ON_ERROR),
        );
    }

    public function testEmptyMapsRemainObjects(): void
    {
        $state = json_decode(json_encode(new DeviceState('42', [])));
        self::assertIsObject($state->state);
        self::assertNull($state->available);
        self::assertNull($state->lastSeen);
        self::assertIsObject(json_decode(json_encode(new ActionDefinition('on', 'On')))->parameters);
    }

    public function testActionSchemaAndInclusiveBounds(): void
    {
        $definition = (new TestLight())->actions()[0]->definition();
        self::assertJsonStringEqualsJsonString(
            '{"id":"setBrightness","name":"Level","parameters":{"brightness":{"type":"integer","required":true,"min":0,"max":100}}}',
            json_encode($definition, JSON_THROW_ON_ERROR),
        );
        $definition->validate(['brightness' => 0]);
        $definition->validate(['brightness' => 100]);
    }

    public static function invalidInputs(): iterable
    {
        yield 'missing' => [[]];
        yield 'wrong type' => [['brightness' => '20']];
        yield 'negative' => [['brightness' => -1]];
        yield 'too high' => [['brightness' => 101]];
        yield 'unknown' => [['brightness' => 10, 'extra' => true]];
    }

    #[DataProvider('invalidInputs')]
    public function testRejectsInvalidInput(array $input): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new TestLight())->actions()[0]->definition()->validate($input);
    }

    public function testRejectsInvertedBounds(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new ActionParameter(ParameterType::Integer, min: 10, max: 1);
    }

    public function testStateCannotExposeAnInternalObject(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new DeviceState('42', ['model' => new TestLight()]);
    }
}

final class TestLight implements HasState, ProvidesActions
{
    public function id(): string
    {
        return '42';
    }

    public function state(): DeviceState
    {
        return new DeviceState($this->id(), ['brightness' => 0], true, new DateTimeImmutable('2026-12-28T15:42:00+01:00'));
    }

    public function actions(): array
    {
        return [new class implements ActionInterface {
            public function definition(): ActionDefinition
            {
                return new ActionDefinition('setBrightness', 'Level', [
                    'brightness' => new ActionParameter(ParameterType::Integer, min: 0, max: 100),
                ]);
            }

            public function execute(array $parameters = []): CommandResult
            {
                return new CommandResult('cmd-1', CommandStatus::Sent);
            }
        }];
    }
}
