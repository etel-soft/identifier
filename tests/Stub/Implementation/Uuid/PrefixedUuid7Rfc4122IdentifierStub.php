<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Stub\Implementation\Uuid;

use Etel\Identifier\Implementation\Uuid\Uuid7Rfc4122IdentifierTrait;
use Etel\Identifier\UuidIdentifier;

final class PrefixedUuid7Rfc4122IdentifierStub implements UuidIdentifier
{
    use Uuid7Rfc4122IdentifierTrait;

    public const string PREFIX = 'usr_';
}
