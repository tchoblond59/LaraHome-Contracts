<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Messages;

use InvalidArgumentException;

final readonly class MessageDescription
{
    public function __construct(
        public string $title,
        public MessageMatch $match,
        public string $icon = 'info',
        public Severity $severity = Severity::Info,
    ) {
        if (trim($title) === '' || strlen($title) > 512 || !preg_match('//u', $title)
            || !preg_match('/^[a-z][a-z0-9-]{0,47}$/D', $icon)) {
            throw new InvalidArgumentException('Invalid description title or icon.');
        }
    }
}
