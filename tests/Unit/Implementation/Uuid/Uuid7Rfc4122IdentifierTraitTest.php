<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Unit\Implementation\Uuid;

use Etel\Identifier\Implementation\Uuid\Uuid7Rfc4122IdentifierTrait;
use Etel\Identifier\Implementation\Uuid\UuidIdentifierTrait;
use Etel\Identifier\Implementation\Uuid\UuidRfc4122IdentifierTrait;
use Etel\Identifier\UuidIdentifier;
use Etel\IdentifierTests\Stub\Implementation\Uuid\PrefixedUuid7Rfc4122IdentifierStub;
use Etel\IdentifierTests\Stub\Implementation\Uuid\Uuid7Rfc4122IdentifierStub;
use PHPUnit\Framework\Attributes\CoversTrait;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 */
#[CoversTrait(Uuid7Rfc4122IdentifierTrait::class)]
#[CoversTrait(UuidRfc4122IdentifierTrait::class)]
#[CoversTrait(UuidIdentifierTrait::class)]
final class Uuid7Rfc4122IdentifierTraitTest extends AbstractUuidIdentifierTraitTest
{
    protected function newInstance(): UuidIdentifier
    {
        return new Uuid7Rfc4122IdentifierStub(value: Uuid::v7());
    }

    protected function newPrefixedInstance(): UuidIdentifier
    {
        return new PrefixedUuid7Rfc4122IdentifierStub(value: Uuid::v7());
    }

    protected function fromString(string $string): UuidIdentifier
    {
        return Uuid7Rfc4122IdentifierStub::fromString(string: $string);
    }

    protected function prefixedFromString(string $string): UuidIdentifier
    {
        return PrefixedUuid7Rfc4122IdentifierStub::fromString(string: $string);
    }

    protected function tryFromString(string $string): ?UuidIdentifier
    {
        return Uuid7Rfc4122IdentifierStub::tryFromString(string: $string);
    }

    protected function prefixedTryFromString(string $string): ?UuidIdentifier
    {
        return PrefixedUuid7Rfc4122IdentifierStub::tryFromString(string: $string);
    }

    protected function validString(): string
    {
        return Uuid::v7()->toRfc4122();
    }

    protected function prefixedValidString(): string
    {
        return 'usr_' . Uuid::v7()->toRfc4122();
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
        return Uuid::v4()->toRfc4122();
    }

    protected function prefixedWrongVersionString(): string
    {
        return 'usr_' . Uuid::v4()->toRfc4122();
    }

    protected function prefixedWrongString(): string
    {
        return 'wrong_' . Uuid::v7()->toRfc4122();
    }
}
