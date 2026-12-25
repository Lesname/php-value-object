<?php

declare(strict_types=1);

namespace LesValueObject\Collection;

use Countable;
use NoDiscard;
use LesValueObject\ValueObject;
use Traversable;

/**
 * @extends Traversable<int, T>
 *
 * @template-covariant T of ValueObject
 *
 * @psalm-immutable
 */
interface CollectionValueObject extends ValueObject, Countable, Traversable
{
    /**
     * @param list<T> $items
     *
     * @psalm-mutation-free
     */
    public function __construct(array $items);

    /**
     * @psalm-pure
     */
    #[NoDiscard]
    public static function getMinimumSize(): int;

    /**
     * @psalm-pure
     */
    #[NoDiscard]
    public static function getMaximumSize(): int;

    /**
     * @return array<int, T>
     *
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function toArray(): array;

    /**
     * @return class-string<T>
     *
     * @psalm-pure
     */
    #[NoDiscard]
    public static function getItemType(): string;
}
