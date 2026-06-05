<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Unit\Implementation\Integer;

use Etel\Identifier\Exception\IdentifierInvalid;
use Etel\Identifier\Implementation\Integer\IntegerIdentifierTrait;
use Etel\IdentifierTests\Stub\Implementation\Integer\IntegerIdentifierStub;
use Etel\IdentifierTests\Stub\Implementation\Integer\PrefixedIntegerIdentifierStub;
use Etel\IdentifierTests\Unit\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\Attributes\TestWith;

/**
 * @internal
 */
#[CoversTrait(IntegerIdentifierTrait::class)]
final class IntegerIdentifierTraitTest extends UnitTestCase
{
    #[Test]
    #[TestDox('Property $string contains right value')]
    public function testStringProperty(): void
    {
        $this->assertSame('42', new IntegerIdentifierStub(value: 42)->string);
        $this->assertSame('usr_42', new PrefixedIntegerIdentifierStub(value: 42)->string);
    }

    #[Test]
    #[TestDox('Method fromString() returns right instance')]
    public function testFromStringCreatesInstance(): void
    {
        $this->assertEquals(new IntegerIdentifierStub(value: 42), IntegerIdentifierStub::fromString(string: '42'));
        $this->assertEquals(
            new PrefixedIntegerIdentifierStub(value: 42),
            PrefixedIntegerIdentifierStub::fromString(string: 'usr_42')
        );
    }

    #[TestWith(['42'])]
    #[TestWith(['usr_0'])]
    #[TestWith(['usr_-1'])]
    #[TestWith(['usr_abc'])]
    #[TestWith(['wrong_42'])]
    #[TestDox('Method fromString() throws when value is not valid for prefixed identifier')]
    public function testFromStringThrowsOnInvalidStringIdentifierForPrefixedIdentifier(string $identifier): void
    {
        $this->expectException(IdentifierInvalid::class);

        PrefixedIntegerIdentifierStub::fromString(string: $identifier);
    }

    #[TestWith(['0'])]
    #[TestWith(['-1'])]
    #[TestWith(['abc'])]
    #[TestDox('Method fromString() throws when value is not valid')]
    public function testFromStringThrowsOnInvalidStringIdentifier(string $identifier): void
    {
        $this->expectException(IdentifierInvalid::class);

        IntegerIdentifierStub::fromString(string: $identifier);
    }

    #[Test]
    #[TestDox('Method tryFromString() returns instance for valid string identifier')]
    public function testTryFromStringReturnsInstance(): void
    {
        $this->assertEquals(new IntegerIdentifierStub(value: 42), IntegerIdentifierStub::tryFromString(string: '42'));
        $this->assertEquals(
            new PrefixedIntegerIdentifierStub(value: 42),
            PrefixedIntegerIdentifierStub::tryFromString(string: 'usr_42')
        );
    }

    #[Test]
    #[TestDox('Method tryFromString() returns null for invalid string identifier')]
    public function testTryFromStringReturnsNull(): void
    {
        $this->assertNull(IntegerIdentifierStub::tryFromString(string: 'not-a-number'));
        $this->assertNull(PrefixedIntegerIdentifierStub::tryFromString(string: 'not-a-number'));
        $this->assertNull(PrefixedIntegerIdentifierStub::tryFromString(string: 'usr_number'));
    }

    #[Test]
    #[TestDox('Method isEqualTo() returns true for same value and type')]
    public function testIsEqualToTrueForSameValue(): void
    {
        $this->assertTrue(new IntegerIdentifierStub(value: 42)->isEqualTo(other: new IntegerIdentifierStub(value: 42)));
        $this->assertTrue(
            new PrefixedIntegerIdentifierStub(value: 42)
                ->isEqualTo(other: new PrefixedIntegerIdentifierStub(value: 42))
        );
    }

    #[Test]
    #[TestDox('Method isEqualTo() returns false for different value')]
    public function testIsEqualToFalseForDifferentValue(): void
    {
        $this->assertFalse(
            new IntegerIdentifierStub(value: 42)->isEqualTo(other: new IntegerIdentifierStub(value: 99))
        );
    }

    #[Test]
    #[TestDox('Method isEqualTo() returns false for different Identifier type')]
    public function testIsEqualToFalseForDifferentType(): void
    {
        $this->assertFalse(
            new IntegerIdentifierStub(value: 42)->isEqualTo(other: new PrefixedIntegerIdentifierStub(value: 42))
        );
    }
}
