<?php

declare(strict_types=1);

namespace Etel\Identifier;

/**
 * Base interface for representing any data object as identifiable by Identifier.
 */
interface Identifiable
{
    /**
     * Contains object identifier.
     */
    public Identifier $id { get; }
}
