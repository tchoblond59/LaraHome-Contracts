<?php

namespace LaraHome\Contracts\Tests;

use InvalidArgumentException;
use LaraHome\Contracts\Data\WidgetDefinition;
use PHPUnit\Framework\TestCase;

final class FrontendTest extends TestCase
{
    public function testWidgetSelectsItsPrimaryState(): void
    {
        $widget = new WidgetDefinition('relay', 'Relay', 'switch', stateKey: 'on');
        self::assertSame('on', $widget->stateKey);
        $this->expectException(InvalidArgumentException::class);
        new WidgetDefinition('relay', 'Relay', 'switch', stateKey: ' ');
    }
}
