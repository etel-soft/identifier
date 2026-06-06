<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Unit\Implementation\Uuid;

use Etel\Identifier\Implementation\Uuid\Uuid4Rfc4122IdentifierTrait;
use Etel\Identifier\Implementation\Uuid\UuidIdentifierTrait;
use Etel\Identifier\Implementation\Uuid\UuidRfc4122IdentifierTrait;
use Etel\Identifier\UuidIdentifier;
use Etel\IdentifierTests\Stub\Implementation\Uuid\PrefixedUuid4Rfc4122IdentifierStub;
use Etel\IdentifierTests\Stub\Implementation\Uuid\Uuid4Rfc4122IdentifierStub;
use PHPUnit\Framework\Attributes\CoversTrait;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 */
#[CoversTrait(Uuid4Rfc4122IdentifierTrait::class)]
#[CoversTrait(UuidRfc4122IdentifierTrait::class)]
#[CoversTrait(UuidIdentifierTrait::class)]
final class Uuid4Rfc4122IdentifierTraitTest extends AbstractUuidIdentifierTraitTest
{
    protected function newInstance(): UuidIdentifier
    {
        return new Uuid4Rfc4122IdentifierStub(value: Uuid::v4());
    }

    protected function newPrefixedInstance(): UuidIdentifier
    {
        return new PrefixedUuid4Rfc4122IdentifierStub(value: Uuid::v4());
    }

    protected function fromString(string $string): UuidIdentifier
    {
        return Uuid4Rfc4122IdentifierStub::fromString(string: $string);
    }

    protected function prefixedFromString(string $string): UuidIdentifier
    {
        return PrefixedUuid4Rfc4122IdentifierStub::fromString(string: $string);
    }

    protected function tryFromString(string $string): ?UuidIdentifier
    {
        return Uuid4Rfc4122IdentifierStub::tryFromString(string: $string);
    }

    protected function prefixedTryFromString(string $string): ?UuidIdentifier
    {
        return PrefixedUuid4Rfc4122IdentifierStub::tryFromString(string: $string);
    }

    protected function validString(): string
    {
        return Uuid::v4()->toRfc4122();
    }

    protected function prefixedValidString(): string
    {
        return 'usr_' . Uuid::v4()->toRfc4122();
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
        return Uuid::v7()->toRfc4122();
    }

    protected function prefixedWrongVersionString(): string
    {
        return 'usr_' . Uuid::v7()->toRfc4122();
    }

    protected function prefixedWrongString(): string
    {
        return 'wrong_' . Uuid::v4()->toRfc4122();
    }
}
