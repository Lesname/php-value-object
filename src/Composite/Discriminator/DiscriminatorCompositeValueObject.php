<?php

declare(strict_types=1);

namespace LesValueObject\Composite\Discriminator;

use NoDiscard;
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
    #[NoDiscard]
    public static function getDiscriminatingField(): string;

    /**
     * @psalm-pure
     */
    #[NoDiscard]
    public static function getDiscriminatingProperty(): string;

    /**
     * @return array<string, class-string<ValueObject>>
     *
     * @psalm-capabilities read-props
     * @psalm-pure
     */
    #[NoDiscard]
    public static function getDiscriminatingMapping(): array;
}
