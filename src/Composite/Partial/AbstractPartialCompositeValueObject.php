<?php

declare(strict_types=1);

namespace LesValueObject\Composite\Partial;

use Override;

/**
 * @psalm-immutable
 */
final class AbstractPartialCompositeValueObject implements PartialCompositeValueObject
{
    #[Override]
    public function jsonSerialize(): object
    {
        return (object)array_filter(
            get_object_vars($this),
            fn (mixed $value): bool => $value !== null,
        );
    }
}
