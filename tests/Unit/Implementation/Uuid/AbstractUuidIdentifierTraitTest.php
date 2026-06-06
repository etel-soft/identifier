<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Unit\Implementation\Uuid;

use Etel\Identifier\Exception\IdentifierInvalid;
use Etel\Identifier\UuidIdentifier;
use Etel\IdentifierTests\Stub\Implementation\Integer\IntegerIdentifierStub;
use Etel\IdentifierTests\Unit\UnitTestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;

/**
 * @internal
 */
abstract class AbstractUuidIdentifierTraitTest extends UnitTestCase
{
    #[Test]
    #[TestDox('$string returns a non-empty string')]
    public function testStringPropertyIsNonEmpty(): void
    {
        $this->assertNotEmpty($this->newInstance()->string);
        $this->assertNotEmpty($this->newPrefixedInstance()->string);
    }

    #[Test]
    #[TestDox('fromString() round-trips through $string')]
    public function testFromStringRoundTrips(): void
    {
        $instance = $this->newInstance();

        $this->assertTrue($instance->isEqualTo(other: $this->fromString(string: $instance->string)));

        $instance = $this->newPrefixedInstance();

        $this->assertTrue($instance->isEqualTo(other: $this->prefixedFromString(string: $instance->string)));
    }

    #[Test]
    #[TestDox('fromString() throws for invalid format')]
    public function testFromStringThrowsOnInvalidFormat(): void
    {
        $this->expectException(IdentifierInvalid::class);

        $this->fromString(string: $this->invalidFormatString());
    }

    #[Test]
    #[TestDox('fromString() throws for invalid format for prefixed version')]
    public function testFromStringThrowsOnInvalidFormatPrefixed(): void
    {
        $this->expectException(IdentifierInvalid::class);

        $this->fromString(string: $this->prefixedInvalidFormatString());
    }

    #[Test]
    #[TestDox('fromString() throws for wrong UUID version')]
    public function testFromStringThrowsOnWrongVersion(): void
    {
        $this->expectException(IdentifierInvalid::class);

        $this->fromString(string: $this->wrongVersionString());
    }

    #[Test]
    #[TestDox('fromString() throws for wrong UUID version for prefixed version')]
    public function testFromStringThrowsOnWrongVersionPrefixed(): void
    {
        $this->expectException(IdentifierInvalid::class);

        $this->prefixedFromString(string: $this->prefixedWrongVersionString());
    }

    #[Test]
    #[TestDox('tryFromString() returns instance for valid string')]
    public function testTryFromStringReturnsInstance(): void
    {
        $this->assertNotNull($this->tryFromString(string: $this->validString()));
    }

    #[Test]
    #[TestDox('tryFromString() returns instance for valid string for prefixed version')]
    public function testTryFromStringReturnsInstancePrefixed(): void
    {
        $this->assertNotNull($this->prefixedTryFromString(string: $this->prefixedValidString()));
    }

    #[Test]
    #[TestDox('tryFromString() returns null for invalid string')]
    public function testTryFromStringReturnsNull(): void
    {
        $this->assertNull($this->tryFromString(string: $this->invalidFormatString()));
    }

    #[Test]
    #[TestDox('tryFromString() returns null for invalid string for prefixed version')]
    public function testTryFromStringReturnsNullPrefixed(): void
    {
        $this->assertNull($this->prefixedTryFromString(string: $this->prefixedInvalidFormatString()));
    }

    #[Test]
    #[TestDox('fromString() throws when string does not start with PREFIX')]
    public function testFromStringThrowsOnWrongPrefix(): void
    {
        $this->expectException(IdentifierInvalid::class);

        $this->prefixedFromString(string: $this->prefixedWrongString());
    }

    #[Test]
    #[TestDox('isEqualTo() returns true for same UUID value and type')]
    public function testIsEqualToTrueForSameValue(): void
    {
        $instance = $this->newInstance();

        $this->assertTrue($instance->isEqualTo(other: $instance));
    }

    #[Test]
    #[TestDox('isEqualTo() returns true for same UUID value and type for prefixed version')]
    public function testIsEqualToTrueForSameValuePrefixed(): void
    {
        $instance = $this->newPrefixedInstance();

        $this->assertTrue($instance->isEqualTo(other: $instance));
    }

    #[Test]
    #[TestDox('isEqualTo() returns false for different UUID value')]
    public function testIsEqualToFalseForDifferentValue(): void
    {
        $this->assertFalse($this->newInstance()->isEqualTo(other: $this->newInstance()));
    }

    #[Test]
    #[TestDox('isEqualTo() returns false for different UUID value for prefixed version')]
    public function testIsEqualToFalseForDifferentValuePrefixed(): void
    {
        $this->assertFalse($this->newPrefixedInstance()->isEqualTo(other: $this->newPrefixedInstance()));
    }

    #[Test]
    #[TestDox('isEqualTo() returns false for different Identifier type')]
    public function testIsEqualToFalseForDifferentType(): void
    {
        $this->assertFalse($this->newInstance()->isEqualTo(other: new IntegerIdentifierStub(value: 1)));
    }

    abstract protected function newInstance(): UuidIdentifier;

    abstract protected function newPrefixedInstance(): UuidIdentifier;

    abstract protected function fromString(string $string): UuidIdentifier;

    abstract protected function prefixedFromString(string $string): UuidIdentifier;

    abstract protected function tryFromString(string $string): ?UuidIdentifier;

    abstract protected function prefixedTryFromString(string $string): ?UuidIdentifier;

    abstract protected function validString(): string;

    abstract protected function prefixedValidString(): string;

    abstract protected function invalidFormatString(): string;

    abstract protected function prefixedInvalidFormatString(): string;

    abstract protected function wrongVersionString(): string;

    abstract protected function prefixedWrongVersionString(): string;

    abstract protected function prefixedWrongString(): string;
}
