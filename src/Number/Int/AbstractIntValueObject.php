<?php

declare(strict_types=1);

namespace LesValueObject\Number\Int;

use Override;
use NoDiscard;
use LesValueObject\Number\NumberValueObject;
use LesValueObject\Number\Exception\MinOutBounds;
use LesValueObject\Number\Exception\MaxOutBounds;
use LesValueObject\Number\Exception\NotMultipleOf;

/**
 * @psalm-immutable
 *
 * @phpstan-consistent-constructor
 */
abstract class AbstractIntValueObject implements IntValueObject
{
    #[Override]
    public readonly int $value;

    /**
     * @throws MaxOutBounds
     * @throws MinOutBounds
     * @throws NotMultipleOf
     *
     * @psalm-pure
     */
    public function __construct(IntValueObject|int $value)
    {
        if ($value instanceof IntValueObject) {
            $value = $value->value;
        }

        if ($value < static::getMinimumValue()) {
            throw new MinOutBounds(static::getMinimumValue(), $value);
        }

        if ($value > static::getMaximumValue()) {
            throw new MaxOutBounds(static::getMaximumValue(), $value);
        }

        if ($value % static::getMultipleOf() !== 0) {
            throw new NotMultipleOf(static::getMultipleOf(), $value);
        }

        $this->value = $value;
    }

    /**
     * @psalm-mutation-free
     */
    #[Override]
    #[NoDiscard]
    public function format(string $thousandSeparator = ','): string
    {
        return number_format($this->value, 0, thousands_separator: $thousandSeparator);
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMultipleOf(): int|float
    {
        return 1;
    }

    /**
     * @mutation-free
     */
    #[Override]
    #[NoDiscard]
    public function __toString(): string
    {
        return (string)$this->value;
    }

    #[Override]
    #[NoDiscard]
    public function jsonSerialize(): float | int
    {
        return $this->value;
    }

    /**
     * @psalm-mutation-free
     */
    #[Override]
    #[NoDiscard]
    public function isGreaterThan(NumberValueObject|float|int $value): bool
    {
        return $this->value > $this->getUsableValue($value);
    }

    /**
     * @psalm-mutation-free
     */
    #[Override]
    #[NoDiscard]
    public function isLowerThan(NumberValueObject|float|int $value): bool
    {
        return $this->value < $this->getUsableValue($value);
    }

    /**
     * @psalm-mutation-free
     */
    #[Override]
    public function isSame(NumberValueObject|float|int $value): bool
    {
        return $this->getUsableValue($value) === $this->value;
    }

    /**
     * @psalm-mutation-free
     */
    #[Override]
    #[NoDiscard]
    public function diff(NumberValueObject|float|int $with): float|int
    {
        if ($with instanceof NumberValueObject) {
            $with = $with->value;
        }

        return $with - $this->value;
    }

    /**
     * @psalm-mutation-free
     */
    #[Override]
    #[NoDiscard]
    public function subtract(NumberValueObject|float|int $value): float | int
    {
        return $this->value - $this->getUsableValue($value);
    }

    /**
     * @psalm-mutation-free
     */
    #[Override]
    #[NoDiscard]
    public function append(NumberValueObject|float|int $value): float | int
    {
        return $this->value + $this->getUsableValue($value);
    }

    /**
     * @psalm-pure
     */
    #[NoDiscard]
    protected function getUsableValue(NumberValueObject|float|int $value): float | int
    {
        if (is_float($value) || is_int($value)) {
            return $value;
        }

        return $value->value;
    }

    /**
     * @psalm-pure
     */
    #[NoDiscard]
    #[Override]
    abstract public static function getMinimumValue(): int;

    /**
     * @psalm-pure
     */
    #[NoDiscard]
    #[Override]
    abstract public static function getMaximumValue(): int;
}
