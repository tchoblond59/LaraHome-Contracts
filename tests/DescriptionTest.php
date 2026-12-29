<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Tests;

use LaraHome\Contracts\Messages\MessageDescription;
use LaraHome\Contracts\Messages\MessageMatch;
use LaraHome\Contracts\Messages\Severity;
use PHPUnit\Framework\TestCase;

final class DescriptionTest extends TestCase
{
    public function testPriorityAndSeverityAreIndependent(): void
    {
        self::assertSame([0, 100, 200, 300, 400], array_column(MessageMatch::cases(), 'value'));
        $description = new MessageDescription('Alerte', MessageMatch::Signature, severity: Severity::Error);
        self::assertSame(Severity::Error, $description->severity);
        self::assertLessThan(MessageMatch::AssociatedSensor->value, $description->match->value);
    }

    public function testRejectsMarkupAsAnIcon(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new MessageDescription('Test', MessageMatch::Generic, '<svg>');
    }
}
