<?php

declare(strict_types=1);

namespace LesValueObject\String\Format;

use Override;
use NoDiscard;

/**
 * @psalm-immutable
 */
abstract class AbstractRegexStringFormatValueObject extends AbstractStringFormatValueObject
{
    /**
     * @psalm-pure
     *
     * @return non-empty-string
     */
    #[NoDiscard]
    abstract public static function getRegularExpression(): string;

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function isFormat(string $input): bool
    {
        return static::isLengthAllowed($input)
            && preg_match(static::getRegularExpression(), $input) === 1;
    }
}
