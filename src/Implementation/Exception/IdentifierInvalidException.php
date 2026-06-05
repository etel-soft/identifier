<?php

declare(strict_types=1);

namespace Etel\Identifier\Implementation\Exception;

use Etel\Identifier\Exception\IdentifierInvalid;
use InvalidArgumentException;
use Symfony\Component\Uid\Uuid;
use Throwable;

use function sprintf;

final class IdentifierInvalidException extends InvalidArgumentException implements IdentifierInvalid
{
    public static function invalidPrefix(string $string, string $identifierClass): self
    {
        return new self(message: sprintf(
            'Cannot parse "%s" as %s: string does not start with the expected prefix.',
            $string,
            $identifierClass
        ));
    }

    public static function invalidRfc4122(string $string, Throwable $previous): self
    {
        return new self(
            message: sprintf(
                'Cannot parse "%s" as a UUID: expected RFC 4122 format (xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx).',
                $string,
            ),
            previous: $previous
        );
    }

    public static function invalidBase32(string $string, Throwable $previous): self
    {
        return new self(
            message: sprintf(
                'Cannot parse "%s" as a UUID: expected Base32 format (26 Crockford characters, e.g. 01JV3BWXYZ...).',
                $string,
            ),
            previous: $previous
        );
    }

    public static function invalidBase58(string $string, Throwable $previous): self
    {
        return new self(
            message: sprintf(
                'Cannot parse "%s" as a UUID: expected Base58 format (22 characters, e.g. 1BvBMSEYstWetqTFn5Au4m).',
                $string,
            ),
            previous: $previous
        );
    }

    public static function emptyStringValue(string $identifierClass): self
    {
        return new self(message: sprintf('%s value cannot be an empty string.', $identifierClass));
    }

    public static function invalidIntegerValue(string $string): self
    {
        return new self(message: sprintf(
            'Cannot parse "%s" as an identifier: expected a positive integer (>= 1).',
            $string
        ));
    }

    public static function notUuidV4(Uuid $uuid): self
    {
        return new self(message: sprintf(
            'UUID %s is not a version 4 UUID.',
            $uuid->toRfc4122()
        ));
    }

    public static function notUuidV7(Uuid $uuid): self
    {
        return new self(message: sprintf(
            'UUID %s is not a version 7 UUID.',
            $uuid->toRfc4122()
        ));
    }
}
