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
    }

    #[Test]
    #[TestDox('fromString() round-trips through $string')]
    public function testFromStringRoundTrips(): void
    {
        $instance = $this->newInstance();

        $this->assertTrue($instance->isEqualTo(other: $this->fromString(string: $instance->string)));
    }

    #[Test]
    #[TestDox('fromString() throws for invalid format')]
    public function testFromStringThrowsOnInvalidFormat(): void
    {
        $this->expectException(IdentifierInvalid::class);

        $this->fromString(string: $this->invalidFormatString());
    }

    #[Test]
    #[TestDox('fromString() throws for wrong UUID version')]
    public function testFromStringThrowsOnWrongVersion(): void
    {
        $this->expectException(IdentifierInvalid::class);

        $this->fromString(string: $this->wrongVersionString());
    }

    #[Test]
    #[TestDox('tryFromString() returns instance for valid string')]
    public function testTryFromStringReturnsInstance(): void
    {
        $this->assertNotNull($this->tryFromString(string: $this->validString()));
    }

    #[Test]
    #[TestDox('tryFromString() returns null for invalid string')]
    public function testTryFromStringReturnsNull(): void
    {
        $this->assertNull($this->tryFromString(string: $this->invalidFormatString()));
    }

    #[Test]
    #[TestDox('isEqualTo() returns true for same UUID value and type')]
    public function testIsEqualToTrueForSameValue(): void
    {
        $instance = $this->newInstance();

        $this->assertTrue($instance->isEqualTo(other: $instance));
    }

    #[Test]
    #[TestDox('isEqualTo() returns false for different UUID value')]
    public function testIsEqualToFalseForDifferentValue(): void
    {
        $this->assertFalse($this->newInstance()->isEqualTo(other: $this->newInstance()));
    }

    #[Test]
    #[TestDox('isEqualTo() returns false for different Identifier type')]
    public function testIsEqualToFalseForDifferentType(): void
    {
        $this->assertFalse($this->newInstance()->isEqualTo(other: new IntegerIdentifierStub(value: 1)));
    }

    abstract protected function newInstance(): UuidIdentifier;

    abstract protected function fromString(string $string): UuidIdentifier;

    abstract protected function tryFromString(string $string): ?UuidIdentifier;

    abstract protected function validString(): string;

    abstract protected function invalidFormatString(): string;

    abstract protected function wrongVersionString(): string;
}
