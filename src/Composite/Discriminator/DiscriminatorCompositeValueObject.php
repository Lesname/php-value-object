<?php

declare(strict_types=1);

namespace LesValueObject\Composite\Discriminator;

use LesValueObject\ValueObject;
use LesValueObject\Composite\CompositeValueObject;

/**
 * @psalm-immutable
 */
interface DiscriminatorCompositeValueObject extends CompositeValueObject
{
    /**
     * @psalm-pure
     */
    public static function getDiscriminatingField(): string;

    /**
     * @psalm-pure
     */
    public static function getDiscriminatingProperty(): string;

    /**
     * @return array<string, class-string<ValueObject>>
     *
     * @psalm-pure
     */
    public static function getDiscriminatingMapping(): array;
}
