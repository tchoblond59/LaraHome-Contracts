<?php

declare(strict_types=1);

namespace LaraHome\Contracts\Actions;

interface SupportsPreview extends ActionInterface
{
    /** Return the simulated change without performing I/O or changing persistent state. */
    public function preview(array $parameters = []): array;
}
