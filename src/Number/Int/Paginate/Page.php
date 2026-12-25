<?php

declare(strict_types=1);

namespace LesValueObject\Number\Int\Paginate;

use Override;
use NoDiscard;
use LesValueObject\Number\Int\AbstractIntValueObject;

/**
 * @psalm-immutable
 */
final class Page extends AbstractIntValueObject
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
