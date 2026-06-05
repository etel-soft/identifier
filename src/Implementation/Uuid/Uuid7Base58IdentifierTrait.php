<?php

declare(strict_types=1);

namespace Etel\Identifier\Implementation\Uuid;

use Etel\Identifier\Implementation\Exception\IdentifierInvalidException;
use Etel\Identifier\UuidIdentifier;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

/**
 * @phpstan-require-implements UuidIdentifier
 */
trait Uuid7Base58IdentifierTrait
{
    use UuidIdentifierTrait;
    use UuidBase58IdentifierTrait;

    public function __construct(public readonly UuidV7 $value) {}

    protected static function makeFromUuid(Uuid $uuid): static
    {
        if (!$uuid instanceof UuidV7) {
            throw IdentifierInvalidException::notUuidV7(uuid: $uuid);
        }

        return new static(value: $uuid);
    }
}
