<?php

namespace Cashback\Support;

use LogicException;

/**
 * Thrown by use cases that are designed but not built yet, so that a caller
 * never mistakes a missing money movement for a successful one.
 */
final class NotImplemented extends LogicException
{
    public static function method(string $method): self
    {
        return new self("{$method} is not implemented yet.");
    }
}
