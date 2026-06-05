<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Unit\Implementation\String;

use Etel\Identifier\Exception\IdentifierInvalid;
use Etel\Identifier\Implementation\String\StringIdentifierTrait;
use Etel\IdentifierTests\Stub\Implementation\String\PrefixedStringIdentifierStub;
use Etel\IdentifierTests\Stub\Implementation\String\StringIdentifierStub;
use Etel\IdentifierTests\Unit\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;

/**
 * @internal
 */
#[CoversTrait(StringIdentifierTrait::class)]
final class StringIdentifierTraitTest extends UnitTestCase
{
    #[Test]
    #[TestDox('$string returns value without prefix')]
    public function testStringWithoutPrefix(): void
    {
        $this->assertSame('hello', new StringIdentifierStub(value: 'hello')->string);
    }

    #[Test]
    #[TestDox('$string returns prefix concatenated with value')]
    public function testStringWithPrefix(): void
    {
        $this->assertSame('pfx_hello', new PrefixedStringIdentifierStub(value: 'hello')->string);
    }

    #[Test]
    #[TestDox('fromString() creates instance from plain string')]
    public function testFromStringCreatesInstance(): void
    {
        $this->assertSame('hello', StringIdentifierStub::fromString(string: 'hello')->value);
    }

    #[Test]
    #[TestDox('fromString() strips prefix before storing value')]
    public function testFromStringStripsPrefix(): void
    {
        $this->assertSame('hello', PrefixedStringIdentifierStub::fromString(string: 'pfx_hello')->value);
    }

    #[Test]
    #[TestDox('fromString() throws when prefix does not match')]
    public function testFromStringThrowsOnWrongPrefix(): void
    {
        $this->expectException(IdentifierInvalid::class);

        PrefixedStringIdentifierStub::fromString(string: 'wrong_hello');
    }

    #[Test]
    #[TestDox('fromString() throws when value after prefix is empty')]
    public function testFromStringThrowsOnEmptyValueWithPrefix(): void
    {
        $this->expectException(IdentifierInvalid::class);

        PrefixedStringIdentifierStub::fromString(string: 'pfx_');
    }

    #[Test]
    #[TestDox('fromString() throws when string is empty and prefix is empty')]
    public function testFromStringThrowsOnEmptyString(): void
    {
        $this->expectException(IdentifierInvalid::class);

        StringIdentifierStub::fromString(string: '');
    }

    #[Test]
    #[TestDox('tryFromString() returns instance for valid string')]
    public function testTryFromStringReturnsInstance(): void
    {
        $this->assertNotNull(StringIdentifierStub::tryFromString(string: 'hello'));
    }

    #[Test]
    #[TestDox('tryFromString() returns null for invalid string')]
    public function testTryFromStringReturnsNull(): void
    {
        $this->assertNull(StringIdentifierStub::tryFromString(string: ''));
    }

    #[Test]
    #[TestDox('isEqualTo() returns true for same value and type')]
    public function testIsEqualToTrueForSameValue(): void
    {
        $this->assertTrue(
            new StringIdentifierStub(value: 'hello')->isEqualTo(other: new StringIdentifierStub(value: 'hello'))
        );
    }

    #[Test]
    #[TestDox('isEqualTo() returns false for different value')]
    public function testIsEqualToFalseForDifferentValue(): void
    {
        $this->assertFalse(
            new StringIdentifierStub(value: 'hello')->isEqualTo(other: new StringIdentifierStub(value: 'world'))
        );
    }

    #[Test]
    #[TestDox('isEqualTo() returns false for different Identifier type')]
    public function testIsEqualToFalseForDifferentType(): void
    {
        $this->assertFalse(
            new StringIdentifierStub(value: 'hello')->isEqualTo(other: new PrefixedStringIdentifierStub(value: 'hello'))
        );
    }
}
