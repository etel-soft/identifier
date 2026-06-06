<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Unit\Implementation\Uuid;

use Etel\Identifier\Implementation\Uuid\Uuid4Base32IdentifierTrait;
use Etel\Identifier\Implementation\Uuid\UuidBase32IdentifierTrait;
use Etel\Identifier\Implementation\Uuid\UuidIdentifierTrait;
use Etel\Identifier\UuidIdentifier;
use Etel\IdentifierTests\Stub\Implementation\Uuid\PrefixedUuid4Base32IdentifierStub;
use Etel\IdentifierTests\Stub\Implementation\Uuid\Uuid4Base32IdentifierStub;
use PHPUnit\Framework\Attributes\CoversTrait;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 */
#[CoversTrait(Uuid4Base32IdentifierTrait::class)]
#[CoversTrait(UuidBase32IdentifierTrait::class)]
#[CoversTrait(UuidIdentifierTrait::class)]
final class Uuid4Base32IdentifierTraitTest extends AbstractUuidIdentifierTraitTest
{
    protected function newInstance(): UuidIdentifier
    {
        return new Uuid4Base32IdentifierStub(value: Uuid::v4());
    }

    protected function newPrefixedInstance(): UuidIdentifier
    {
        return new PrefixedUuid4Base32IdentifierStub(value: Uuid::v4());
    }

    protected function fromString(string $string): UuidIdentifier
    {
        return Uuid4Base32IdentifierStub::fromString(string: $string);
    }

    protected function prefixedFromString(string $string): UuidIdentifier
    {
        return PrefixedUuid4Base32IdentifierStub::fromString(string: $string);
    }

    protected function tryFromString(string $string): ?UuidIdentifier
    {
        return Uuid4Base32IdentifierStub::tryFromString(string: $string);
    }

    protected function prefixedTryFromString(string $string): ?UuidIdentifier
    {
        return PrefixedUuid4Base32IdentifierStub::tryFromString(string: $string);
    }

    protected function validString(): string
    {
        return Uuid::v4()->toBase32();
    }

    protected function prefixedValidString(): string
    {
        return 'usr_' . Uuid::v4()->toBase32();
    }

    protected function invalidFormatString(): string
    {
        return 'not-a-uuid';
    }

    protected function prefixedInvalidFormatString(): string
    {
        return 'usr_not-a-uuid';
    }

    protected function wrongVersionString(): string
    {
        return Uuid::v7()->toBase32();
    }

    protected function prefixedWrongVersionString(): string
    {
        return 'usr_' . Uuid::v7()->toBase32();
    }

    protected function prefixedWrongString(): string
    {
        return 'wrong_' . Uuid::v4()->toBase32();
    }
}
