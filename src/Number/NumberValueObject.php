<?php

declare(strict_types=1);

namespace LesValueObject\Number;

use Override;
use NoDiscard;
use LesValueObject\ValueObject;

/**
 * @psalm-immutable
 */
interface NumberValueObject extends ValueObject
{
    public float | int $value { get; }

    /**
     * @psalm-pure
     */
    #[NoDiscard]
    public static function getMultipleOf(): int|float;

    /**
     * @psalm-pure
     */
    #[NoDiscard]
    public static function getMinimumValue(): float | int;

    /**
     * @psalm-pure
     */
    #[NoDiscard]
    public static function getMaximumValue(): float | int;

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function isGreaterThan(NumberValueObject | float | int $value): bool;

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function isLowerThan(NumberValueObject | float | int $value): bool;

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function isSame(NumberValueObject | float | int $value): bool;

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function diff(NumberValueObject | float | int $with): float | int;

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function subtract(NumberValueObject | float | int $value): float | int;

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function append(NumberValueObject | float | int $value): float | int;

    /**
     * @psalm-capabilities read-props
     */
    #[Override]
    #[NoDiscard]
    public function __toString(): string;
}
