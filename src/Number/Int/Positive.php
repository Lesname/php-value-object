<?php

declare(strict_types=1);

namespace LesValueObject\Number\Int;

use Override;
use NoDiscard;

/**
 * @psalm-immutable
 */
final class Positive extends AbstractIntValueObject
{
    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMinimumValue(): int
    {
        return 1;
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMaximumValue(): int
    {
        return PHP_INT_MAX;
    }
}
