<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Stub\Implementation\Uuid;

use Etel\Identifier\Implementation\Uuid\Uuid4Base32IdentifierTrait;
use Etel\Identifier\UuidIdentifier;

final class Uuid4Base32IdentifierStub implements UuidIdentifier
{
    use Uuid4Base32IdentifierTrait;
}
