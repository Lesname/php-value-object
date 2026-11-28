<?php

declare(strict_types=1);

namespace LesValueObject\Composite\Discriminator;

use LesValueObject\ValueObject;
use LesValueObject\Enum\EnumValueObject;
use LesValueObject\Composite\AbstractCompositeValueObject;
use LesValueObject\Composite\Discriminator\Exception\MappingBranchMissing;
use LesValueObject\Composite\Discriminator\Exception\InvalidDiscrimatorField;
use LesValueObject\Composite\Discriminator\Exception\InvalidDiscriminatorValue;
use LesValueObject\Composite\Discriminator\Exception\InvalidDiscrimatorProperty;

/**
 * @psalm-immutable
 */
abstract class AbstractDiscriminatorCompositeValueObject extends AbstractCompositeValueObject implements DiscriminatorCompositeValueObject
{
    /**
     * @throws InvalidDiscrimatorField
     * @throws InvalidDiscrimatorProperty
     * @throws InvalidDiscriminatorValue
     * @throws MappingBranchMissing
     */
    public function __construct()
    {
        $discriminator = $this->getDiscriminatorValue();
        $mapping = static::getDiscriminatingMapping();

        if (!isset($mapping[$discriminator->value])) {
            throw new MappingBranchMissing($discriminator->value);
        }

        $value = $this->getDiscriminatedValue();

        if (!$value instanceof $mapping[$discriminator->value]) {
            throw new InvalidDiscrimatorProperty($mapping[$discriminator->value], $value::class);
        }
    }

    /**
     * @throws InvalidDiscrimatorField
     */
    protected function getDiscriminatorValue(): EnumValueObject
    {
        $discriminator = $this->{static::getDiscriminatingField()};

        if (!$discriminator instanceof EnumValueObject) {
            throw new InvalidDiscrimatorField();
        }

        return $discriminator;
    }

    /**
     * @throws InvalidDiscriminatorValue
     */
    protected function getDiscriminatedValue(): ValueObject
    {
        $value = $this->{static::getDiscriminatingProperty()};

        if (!$value instanceof ValueObject) {
            throw new InvalidDiscriminatorValue();
        }

        return $value;
    }
}
