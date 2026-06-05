<?php

declare(strict_types=1);

namespace Etel\Identifier\Implementation\Integer;

use Etel\Identifier\Exception\IdentifierInvalid;
use Etel\Identifier\Implementation\Exception\IdentifierInvalidException;
use Etel\Identifier\IntegerIdentifier;
use Override;

use const FILTER_VALIDATE_INT;

use function filter_var;
use function mb_strlen;
use function mb_substr;
use function str_starts_with;

/**
 * @phpstan-require-implements IntegerIdentifier
 */
trait IntegerIdentifierTrait
{
    public string $string { get => static::PREFIX . $this->value; }

    public function __construct(public readonly int $value) {}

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
        $int = filter_var(value: $raw, filter: FILTER_VALIDATE_INT, options: ['options' => ['min_range' => 1]]);

        if ($int === false) {
            throw IdentifierInvalidException::invalidIntegerValue(string: $string);
        }

        return new static(value: $int);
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
