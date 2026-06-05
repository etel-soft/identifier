<?php

declare(strict_types=1);

namespace Etel\Identifier\Implementation\Uuid;

use Etel\Identifier\Exception\IdentifierInvalid;
use Etel\Identifier\Identifier;
use Override;
use Symfony\Component\Uid\Uuid;

/**
 * @phpstan-require-implements Identifier
 *
 * @property Uuid $value
 */
trait UuidIdentifierTrait
{
    #[Override]
    public function isEqualTo(mixed $other): bool
    {
        if (!$other instanceof self) {
            return false;
        }

        return $this->value->equals(other: $other->value);
    }

    #[Override]
    public static function tryFromString(string $string): ?static
    {
        try {
            return static::fromString(string: $string);
        } catch (IdentifierInvalid) {
            return null;
        }
    }
}
