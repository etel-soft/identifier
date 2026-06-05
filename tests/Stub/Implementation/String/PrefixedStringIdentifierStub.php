<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Stub\Implementation\String;

use Etel\Identifier\Implementation\String\StringIdentifierTrait;
use Etel\Identifier\StringIdentifier;

final class PrefixedStringIdentifierStub implements StringIdentifier
{
    use StringIdentifierTrait;

    public const string PREFIX = 'pfx_';
}
