<?php

declare(strict_types=1);

namespace Etel\Identifier\Implementation\String;

use Etel\Identifier\Exception\IdentifierInvalid;
use Etel\Identifier\Implementation\Exception\IdentifierInvalidException;
use Etel\Identifier\StringIdentifier;
use Override;

use function mb_strlen;
use function mb_substr;
use function str_starts_with;

/**
 * @phpstan-require-implements StringIdentifier
 */
trait StringIdentifierTrait
{
    public string $string { get => static::PREFIX . $this->value; }

    public function __construct(public readonly string $value) {}

    #[Override]
    public function isEqualTo(mixed $other): bool
    {
        return $other instanceof static && $this->value === $other->value;
    }

    #[Override]
    public static function fromString(string $string): static
    {
        if (!str_starts_with(haystack: $string, needle: static::PREFIX)) {
            throw IdentifierInvalidException::invalidPrefix(string: $string, identifierClass: static::class);
        }

        $raw = mb_substr(string: $string, start: mb_strlen(string: static::PREFIX));

        if ($raw === '') {
            throw IdentifierInvalidException::emptyStringValue(identifierClass: static::class);
        }

        return new static(value: $raw);
    }

    #[Override]
    public static function tryFromString(string $string): ?static
    {
        try {
            return static::fromString(string: $string);
        } catch (IdentifierInvalid) {
            return null;
        }
    }
}
