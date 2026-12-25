<?php

declare(strict_types=1);

namespace LesValueObject\String\Format;

use Override;
use NoDiscard;
use RuntimeException;
use LesValueObject\Attribute\DocExample;

/**
 * @psalm-immutable
 */
#[DocExample('1970-01-01')]
#[DocExample('2468-09-15')]
final class Date extends AbstractStringFormatValueObject
{
    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function isFormat(string $input): bool
    {
        $length = self::getStringLength($input);

        if ($length < self::getMinimumLength() || $length > self::getMaximumLength()) {
            return false;
        }

        if (preg_match('/^(?<year>\d{4})-(?<month>\d{1,2})-(?<day>\d{1,2})$/', $input, $matches) !== 1) {
            return false;
        }

        return checkdate((int)$matches['month'], (int)$matches['day'], (int)$matches['year']);
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMinimumLength(): int
    {
        return 8;
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMaximumLength(): int
    {
        return 10;
    }

    #[NoDiscard]
    public function getYear(): int
    {
        if (preg_match('/^(?<year>\d{4})-(?<month>\d{1,2})-(?<day>\d{1,2})$/', (string)$this, $matches) !== 1) {
            throw new RuntimeException();
        }

        return (int)$matches['year'];
    }

    #[NoDiscard]
    public function getMonth(): int
    {
        if (preg_match('/^(?<year>\d{4})-(?<month>\d{1,2})-(?<day>\d{1,2})$/', (string)$this, $matches) !== 1) {
            throw new RuntimeException();
        }

        return (int)$matches['month'];
    }

    #[NoDiscard]
    public function getDay(): int
    {
        if (preg_match('/^(?<year>\d{4})-(?<month>\d{1,2})-(?<day>\d{1,2})$/', (string)$this, $matches) !== 1) {
            throw new RuntimeException();
        }

        return (int)$matches['day'];
    }
}
