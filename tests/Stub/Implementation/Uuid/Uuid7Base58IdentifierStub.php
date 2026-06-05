<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Stub\Implementation\Uuid;

use Etel\Identifier\Implementation\Uuid\Uuid7Base58IdentifierTrait;
use Etel\Identifier\UuidIdentifier;

final class Uuid7Base58IdentifierStub implements UuidIdentifier
{
    use Uuid7Base58IdentifierTrait;
}
