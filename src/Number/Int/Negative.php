<?php

declare(strict_types=1);

namespace LesValueObject\Number\Int;

use Override;
use NoDiscard;

/**
 * @psalm-immutable
 */
final class Negative extends AbstractIntValueObject
{
    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMinimumValue(): int
    {
        return PHP_INT_MIN;
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMaximumValue(): int
    {
        return -1;
    }
}
