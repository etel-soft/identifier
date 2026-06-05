<?php

declare(strict_types=1);

namespace Etel\Identifier;

use Etel\Identifier\Exception\IdentifierInvalid;

/**
 * Resolves an identifier from its string representation by delegating to registered identifier types.
 *
 * Implementations determine how identifier types are registered and which PREFIX is used
 * to dispatch the string to the correct type.
 */
interface IdentifierResolver
{
    /**
     * @throws IdentifierInvalid When identifier is invalid or represents unregistered identifier type
     */
    public function fromString(string $string): Identifier;

    public function tryFromString(string $string): ?Identifier;
}
