<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Stub\Implementation\Integer;

use Etel\Identifier\Implementation\Integer\IntegerIdentifierTrait;
use Etel\Identifier\IntegerIdentifier;

final class IntegerIdentifierStub implements IntegerIdentifier
{
    use IntegerIdentifierTrait;
}
