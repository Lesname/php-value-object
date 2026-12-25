<?php

declare(strict_types=1);

namespace LesValueObject\Number\Int;

use Override;
use NoDiscard;
use LesValueObject\Number\NumberValueObject;

/**
 * @psalm-immutable
 */
interface IntValueObject extends NumberValueObject
{
    #[Override]
    public int $value { get; }

    /**
     * @psalm-mutation-free
     */
    public function __construct(IntValueObject|int $value);

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function format(string $thousandSeparator = ','): string;

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMinimumValue(): int;

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMaximumValue(): int;
}
