<?php

declare(strict_types=1);

namespace Etel\Identifier;

use Symfony\Component\Uid\Uuid;

/**
 * Represents identifier, based on UUID.
 */
interface UuidIdentifier extends Identifier
{
    /**
     * Contains identifier value.
     */
    public Uuid $value { get; }
}
