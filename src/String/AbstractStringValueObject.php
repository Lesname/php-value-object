<?php

declare(strict_types=1);

namespace LesValueObject\String;

use Override;
use NoDiscard;
use RuntimeException;
use LesValueObject\String\Exception\TooLong;
use LesValueObject\String\Exception\TooShort;

/**
 * @psalm-immutable
 */
abstract class AbstractStringValueObject implements StringValueObject
{
    #[Override]
    public readonly string $value;

    /**
     * @throws TooShort
     * @throws TooLong
     *
     * @psalm-pure
     */
    public function __construct(StringValueObject|string $value)
    {
        if ($value instanceof StringValueObject) {
            $value = $value->value;
        }

        $length = static::getStringLength($value);

        if ($length < static::getMinimumLength()) {
            throw new TooShort(static::getMinimumLength(), $length);
        }

        if ($length > static::getMaximumLength()) {
            throw new TooLong(static::getMaximumLength(), $length);
        }

        $this->value = $value;
    }

    #[Override]
    #[NoDiscard]
    public function isEqual(StringValueObject|string $value): bool
    {
        $compareValue = (string)$value;

        return $this->value === $compareValue;
    }

    /**
     * @psalm-pure
     */
    #[NoDiscard]
    public static function getStringLength(string $input): int
    {
        $length = grapheme_strlen($input);

        if (!is_int($length)) {
            throw new RuntimeException();
        }

        return $length;
    }

    /**
     * @psalm-capabilities read-props
     */
    #[Override]
    #[NoDiscard]
    public function __toString(): string
    {
        return $this->value;
    }

    /**
     * @psalm-capabilities read-props
     */
    #[Override]
    #[NoDiscard]
    public function jsonSerialize(): string
    {
        return $this->value;
    }
}
