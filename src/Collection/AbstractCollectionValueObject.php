<?php

declare(strict_types=1);

namespace LesValueObject\Collection;

use Override;
use IteratorAggregate;
use LesValueObject\Collection\Exception\TooFewItems;
use LesValueObject\Collection\Exception\TooManyItems;
use Traversable;

/**
 * @implements IteratorAggregate<int, T>
 * @implements CollectionValueObject<T>
 *
 * @template T of \LesValueObject\ValueObject
 *
 * @psalm-immutable
 */
abstract class AbstractCollectionValueObject implements IteratorAggregate, CollectionValueObject
{
    /**
     * @param list<T> $items
     *
     * @throws TooFewItems
     * @throws TooManyItems
     *
     * @psalm-mutation-free
     */
    public function __construct(protected readonly array $items)
    {
        if (count($items) < static::getMinimumSize()) {
            throw new TooFewItems(static::getMinimumSize(), count($items));
        }

        if (count($items) > static::getMaximumSize()) {
            throw new TooManyItems(static::getMaximumSize(), count($items));
        }
    }

    /**
     * @return Traversable<int, T>
     */
    #[Override]
    public function getIterator(): Traversable
    {
        return (fn() => yield from $this->items)();
    }

    #[Override]
    public function count(): int
    {
        return count($this->items);
    }

    /**
     * @return array<int, T>
     */
    #[Override]
    public function toArray(): array
    {
        return $this->items;
    }

    /**
     * @return array<T>
     */
    #[Override]
    public function jsonSerialize(): array
    {
        return $this->items;
    }
}
