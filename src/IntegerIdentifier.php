<?php

declare(strict_types=1);

namespace Etel\Identifier;

/**
 * Represents identifier, based on integer.
 */
interface IntegerIdentifier extends Identifier
{
    /**
     * Contains identifier value.
     */
    public int $value { get; }
}
