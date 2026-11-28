<?php

declare(strict_types=1);

namespace LesValueObject\Composite\Discriminator\Exception;

use LesValueObject\Exception\AbstractException;

/**
 * @psalm-immutable
 */
final class MappingBranchMissing extends AbstractException
{
    public function __construct(public readonly string $branch)
    {
        parent::__construct("Missing mapped branch value for '{$this->branch}'");
    }
}
