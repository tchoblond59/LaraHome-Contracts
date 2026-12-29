<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Messages;

enum Severity: int
{
    case Info = 0;
    case Warning = 1;
    case Error = 2;
}
