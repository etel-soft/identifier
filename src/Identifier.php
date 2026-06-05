<?php

declare(strict_types=1);

namespace Etel\Identifier;

use Etel\Comparable\Equatable;
use Etel\Identifier\Exception\IdentifierInvalid;

/**
 * Represents an identifier.
 *
 * @extends Equatable<Identifier>
 */
interface Identifier extends Equatable
{
    /**
     * Contains prefix, used in string representation.
     * Can be any string, for example "usr_", "order-" or empty string when prefix is not needed.
     *
     * Note: if PREFIX is an empty string, {@see IdentifierResolver} will not be able to resolve
     * this identifier type by string, because the stringified form carries no type information.
     */
    public const string PREFIX = '';

    /**
     * Contains full string representation of the identifier, including the prefix.
     * For example: "usr_01JV3BWXYZ" or "e0c1b121-1c9b-4c2e-99e6-0ba716a521a6" when PREFIX is empty.
     */
    public string $string { get; }

    /**
     * Creates a new identifier instance from its string representation.
     *
     * @throws IdentifierInvalid when the string is not a valid representation of this identifier type
     */
    public static function fromString(string $string): static;

    /**
     * Creates a new identifier instance from its string representation,
     * or returns null when the string is not a valid representation of this identifier type.
     */
    public static function tryFromString(string $string): ?static;
}
