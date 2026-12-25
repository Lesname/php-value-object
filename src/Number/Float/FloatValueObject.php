<?php

declare(strict_types=1);

namespace LesValueObject\Number\Float;

use Override;
use NoDiscard;
use RoundingMode;
use LesValueObject\Number\NumberValueObject;

/**
 * @psalm-immutable
 */
interface FloatValueObject extends NumberValueObject
{
    #[Override]
    public float $value { get; }

    /**
     * @psalm-mutation-free
     */
    public function __construct(FloatValueObject|float $value);

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function round(int $precision = 0, RoundingMode $mode = RoundingMode::HalfAwayFromZero): float;

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function format(int $decimals, string $decimalSeparator = '.', string $thousandSeparator = ','): string;

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMinimumValue(): float;

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMaximumValue(): float;
}
