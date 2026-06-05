<?php

declare(strict_types=1);

namespace Etel\Identifier;

/**
 * Represents identifier, based on string.
 */
interface StringIdentifier extends Identifier
{
    /**
     * Contains identifier value.
     */
    public string $value { get; }
}
