<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Messages;

enum MessageMatch: int
{
    case Native = 0;
    case Generic = 100;
    case DeviceType = 200;
    case Signature = 300;
    case AssociatedSensor = 400;
}
