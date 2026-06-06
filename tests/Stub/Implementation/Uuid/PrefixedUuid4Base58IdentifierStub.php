<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Stub\Implementation\Uuid;

use Etel\Identifier\Implementation\Uuid\Uuid4Base58IdentifierTrait;
use Etel\Identifier\UuidIdentifier;

final class PrefixedUuid4Base58IdentifierStub implements UuidIdentifier
{
    use Uuid4Base58IdentifierTrait;

    public const string PREFIX = 'usr_';
}
