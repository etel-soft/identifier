<?php

declare(strict_types=1);

namespace Etel\Identifier\Implementation\Uuid;

use Etel\Identifier\Implementation\Exception\IdentifierInvalidException;
use Etel\Identifier\UuidIdentifier;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV4;

/**
 * @phpstan-require-implements UuidIdentifier
 */
trait Uuid4Rfc4122IdentifierTrait
{
    use UuidIdentifierTrait;
    use UuidRfc4122IdentifierTrait;

    public function __construct(public readonly UuidV4 $value) {}

    protected static function makeFromUuid(Uuid $uuid): static
    {
        if (!$uuid instanceof UuidV4) {
            throw IdentifierInvalidException::notUuidV4(uuid: $uuid);
        }

        return new static(value: $uuid);
    }
}
