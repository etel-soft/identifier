<?php

declare(strict_types=1);

namespace Etel\IdentifierTests\Unit\Implementation\Exception;

use Etel\Identifier\Exception\IdentifierInvalid;
use Etel\Identifier\Implementation\Exception\IdentifierInvalidException;
use Etel\IdentifierTests\Unit\UnitTestCase;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use RuntimeException;
use Symfony\Component\Uid\UuidV4;
use Symfony\Component\Uid\UuidV7;

use function sprintf;

/**
 * @internal
 */
#[CoversClass(IdentifierInvalidException::class)]
final class IdentifierInvalidExceptionTest extends UnitTestCase
{
    #[Test]
    #[TestDox('Implements required contracts')]
    public function testImplementsContracts(): void
    {
        $exception = new IdentifierInvalidException(message: 'Some error.');

        /* @noinspection PhpConditionAlreadyCheckedInspection */
        $this->assertInstanceOf(IdentifierInvalid::class, $exception);
        /* @noinspection PhpConditionAlreadyCheckedInspection */
        $this->assertInstanceOf(InvalidArgumentException::class, $exception);
    }

    #[Test]
    #[TestDox('Method emptyStringValue() creates exception with correct message')]
    public function testEmptyStringValue(): void
    {
        $this->assertSame(
            'UserId value cannot be an empty string.',
            IdentifierInvalidException::emptyStringValue(identifierClass: 'UserId')->getMessage()
        );
    }

    #[Test]
    #[TestDox('Method invalidIntegerValue() creates exception with correct message')]
    public function testInvalidIntegerValue(): void
    {
        $this->assertSame(
            'Cannot parse "usr_abc" as an identifier: expected a positive integer (>= 1).',
            IdentifierInvalidException::invalidIntegerValue(string: 'usr_abc')->getMessage()
        );
    }

    #[Test]
    #[TestDox('Method invalidPrefix() creates exception with correct message')]
    public function testInvalidPrefix(): void
    {
        $this->assertSame(
            'Cannot parse "usr_abc" as UserId: string does not start with the expected prefix.',
            IdentifierInvalidException::invalidPrefix(string: 'usr_abc', identifierClass: 'UserId')->getMessage()
        );
    }

    #[Test]
    #[TestDox('Method invalidRfc4122() creates exception with correct message and previous')]
    public function testInvalidRfc4122(): void
    {
        $previous = new RuntimeException(message: 'cause');
        $exception = IdentifierInvalidException::invalidRfc4122(string: 'not-a-uuid', previous: $previous);

        $this->assertSame(
            'Cannot parse "not-a-uuid" as a UUID: expected RFC 4122 format (xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx).',
            $exception->getMessage()
        );
        $this->assertSame($previous, $exception->getPrevious());
    }

    #[Test]
    #[TestDox('Method invalidBase32() creates exception with correct message and previous')]
    public function testInvalidBase32(): void
    {
        $previous = new RuntimeException(message: 'cause');
        $exception = IdentifierInvalidException::invalidBase32(string: 'not-a-uuid', previous: $previous);

        $this->assertSame(
            'Cannot parse "not-a-uuid" as a UUID: expected Base32 format (26 Crockford characters, e.g. 01JV3BWXYZ...).',
            $exception->getMessage()
        );
        $this->assertSame($previous, $exception->getPrevious());
    }

    #[Test]
    #[TestDox('Method invalidBase58() creates exception with correct message and previous')]
    public function testInvalidBase58(): void
    {
        $previous = new RuntimeException(message: 'cause');
        $exception = IdentifierInvalidException::invalidBase58(string: 'not-a-uuid', previous: $previous);

        $this->assertSame(
            'Cannot parse "not-a-uuid" as a UUID: expected Base58 format (22 characters, e.g. 1BvBMSEYstWetqTFn5Au4m).',
            $exception->getMessage()
        );
        $this->assertSame($previous, $exception->getPrevious());
    }

    #[Test]
    #[TestDox('Method notUuidV4() creates exception with correct message')]
    public function testNotUuidV4(): void
    {
        $uuid = new UuidV7();

        $this->assertSame(
            sprintf('UUID %s is not a version 4 UUID.', $uuid->toRfc4122()),
            IdentifierInvalidException::notUuidV4(uuid: $uuid)->getMessage()
        );
    }

    #[Test]
    #[TestDox('Method notUuidV7() creates exception with correct message')]
    public function testNotUuidV7(): void
    {
        $uuid = new UuidV4();

        $this->assertSame(
            sprintf('UUID %s is not a version 7 UUID.', $uuid->toRfc4122()),
            IdentifierInvalidException::notUuidV7(uuid: $uuid)->getMessage()
        );
    }
}
