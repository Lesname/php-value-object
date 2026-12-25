<?php

declare(strict_types=1);

namespace LesValueObject\String\Format;

use Override;
use NoDiscard;
use LesValueObject\Attribute\DocExample;

/**
 * @psalm-immutable
 */
#[DocExample('Fiz biz')]
final class SearchTerm extends AbstractRegexStringFormatValueObject
{
    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getRegularExpression(): string
    {
        return '/^.*[a-zA-Z0-9]{2}.*$/';
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMinimumLength(): int
    {
        return 2;
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMaximumLength(): int
    {
        return 50;
    }

    /**
     * @param class-string<StringFormatValueObject> $format
     *
     */
    #[NoDiscard]
    public function matchesFormat(string $format): bool
    {
        return $format::isFormat((string)$this);
    }

    /**
     * @param string $regex
     */
    #[NoDiscard]
    public function matchesRegex(string $regex): bool
    {
        return preg_match($regex, (string)$this) === 1;
    }

    /**
     * @param class-string<T> $format
     *
     * @return T
     *
     * @template T of StringFormatValueObject
     */
    #[NoDiscard]
    public function toFormat(string $format): object
    {
        return new $format((string)$this);
    }
}
