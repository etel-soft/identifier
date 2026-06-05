<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Unit\Implementation\Uuid;

use Etel\Identifier\Implementation\Uuid\Uuid7Base32IdentifierTrait;
use Etel\Identifier\Implementation\Uuid\UuidBase32IdentifierTrait;
use Etel\Identifier\Implementation\Uuid\UuidIdentifierTrait;
use Etel\Identifier\UuidIdentifier;
use Etel\IdentifierTests\Stub\Implementation\Uuid\Uuid7Base32IdentifierStub;
use PHPUnit\Framework\Attributes\CoversTrait;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 */
#[CoversTrait(Uuid7Base32IdentifierTrait::class)]
#[CoversTrait(UuidBase32IdentifierTrait::class)]
#[CoversTrait(UuidIdentifierTrait::class)]
final class Uuid7Base32IdentifierTraitTest extends AbstractUuidIdentifierTraitTest
{
    protected function newInstance(): UuidIdentifier
    {
        return new Uuid7Base32IdentifierStub(value: Uuid::v7());
    }

    protected function fromString(string $string): UuidIdentifier
    {
        return Uuid7Base32IdentifierStub::fromString(string: $string);
    }

    protected function tryFromString(string $string): ?UuidIdentifier
    {
        return Uuid7Base32IdentifierStub::tryFromString(string: $string);
    }

    protected function validString(): string
    {
        return Uuid::v7()->toBase32();
    }

    protected function invalidFormatString(): string
    {
        return 'not-a-uuid';
    }

    protected function wrongVersionString(): string
    {
        return Uuid::v4()->toBase32();
    }
}
