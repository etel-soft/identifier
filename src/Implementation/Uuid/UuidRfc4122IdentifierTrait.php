<?php

declare(strict_types=1);

namespace Etel\Identifier\Implementation\Uuid;

use Etel\Identifier\Identifier;
use Etel\Identifier\Implementation\Exception\IdentifierInvalidException;
use InvalidArgumentException;
use Override;
use Symfony\Component\Uid\Uuid;

use function mb_strlen;
use function mb_substr;
use function str_starts_with;

/**
 * @phpstan-require-implements Identifier
 *
 * @property Uuid $value
 */
trait UuidRfc4122IdentifierTrait
{
    public string $string { get => static::PREFIX . $this->value->toRfc4122(); }

    #[Override]
    public static function fromString(string $string): static
    {
        if (!str_starts_with(haystack: $string, needle: static::PREFIX)) {
            throw IdentifierInvalidException::invalidPrefix(string: $string, identifierClass: static::class);
        }

        $raw = mb_substr(string: $string, start: mb_strlen(string: static::PREFIX));

        try {
            $uuid = Uuid::fromRfc4122(uid: $raw);
        } catch (InvalidArgumentException $exception) {
            throw IdentifierInvalidException::invalidRfc4122(string: $string, previous: $exception);
        }

        return static::makeFromUuid(uuid: $uuid);
    }

    abstract protected static function makeFromUuid(Uuid $uuid): static;
}
