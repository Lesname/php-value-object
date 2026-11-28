<?php

declare(strict_types=1);

namespace LesValueObject\Composite\Discriminator\Exception;

use LesValueObject\Exception\AbstractException;

/**
 * @psalm-immutable
 */
final class InvalidDiscrimatorProperty extends AbstractException
{
    public function __construct(public readonly string $expected, public readonly string $actual)
    {
        parent::__construct(
            sprintf(
                'Expected %s, but got %s',
                $expected,
                $actual,
            ),
        );
    }
}
