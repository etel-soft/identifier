<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Unit\Implementation\Uuid;

use Etel\Identifier\Implementation\Uuid\Uuid4Base58IdentifierTrait;
use Etel\Identifier\Implementation\Uuid\UuidBase58IdentifierTrait;
use Etel\Identifier\Implementation\Uuid\UuidIdentifierTrait;
use Etel\Identifier\UuidIdentifier;
use Etel\IdentifierTests\Stub\Implementation\Uuid\Uuid4Base58IdentifierStub;
use PHPUnit\Framework\Attributes\CoversTrait;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 */
#[CoversTrait(Uuid4Base58IdentifierTrait::class)]
#[CoversTrait(UuidBase58IdentifierTrait::class)]
#[CoversTrait(UuidIdentifierTrait::class)]
final class Uuid4Base58IdentifierTraitTest extends AbstractUuidIdentifierTraitTest
{
    protected function newInstance(): UuidIdentifier
    {
        return new Uuid4Base58IdentifierStub(value: Uuid::v4());
    }

    protected function fromString(string $string): UuidIdentifier
    {
        return Uuid4Base58IdentifierStub::fromString(string: $string);
    }

    protected function tryFromString(string $string): ?UuidIdentifier
    {
        return Uuid4Base58IdentifierStub::tryFromString(string: $string);
    }

    protected function validString(): string
    {
        return Uuid::v4()->toBase58();
    }

    protected function invalidFormatString(): string
    {
        return 'not-a-uuid';
    }

    protected function wrongVersionString(): string
    {
        return Uuid::v7()->toBase58();
    }
}
