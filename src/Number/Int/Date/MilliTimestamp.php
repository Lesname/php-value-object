<?php

declare(strict_types=1);

namespace LesValueObject\Number\Int\Date;

use Override;
use NoDiscard;
use Time\Duration;
use DateTimeImmutable;
use DateTimeInterface;
use LesValueObject\Enum\Timezone;
use DateMalformedStringException;
use LesValueObject\Number\Exception\MaxOutBounds;
use LesValueObject\Number\Exception\MinOutBounds;
use LesValueObject\Number\Exception\NotMultipleOf;
use LesValueObject\Number\Int\AbstractIntValueObject;

/**
 * @psalm-immutable
 */
final class MilliTimestamp extends AbstractIntValueObject
{
    /**
     * @throws MaxOutBounds
     * @throws MinOutBounds
     * @throws NotMultipleOf
     *
     * @psalm-pure
     *
     * @psalm-suppress ImpureMethodCall
     */
    #[NoDiscard]
    public static function fromDateTime(DateTimeInterface $dateTime): self
    {
        return new self((int)$dateTime->format('Uv'));
    }

    #[NoDiscard]
    public function addDuration(Duration $duration): self
    {
        $append = $duration->seconds * ($duration->negative ? -1 : 1);

        return new self($this->value + $append);
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMinimumValue(): int
    {
        return 0;
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMaximumValue(): int
    {
        return PHP_INT_MAX;
    }

    /**
     * @throws DateMalformedStringException
     *
     * @psalm-mutation-free
     *
     * @psalm-suppress ImpureMethodCall
     */
    #[NoDiscard]
    public function toDateTime(Timezone $timezone): DateTimeInterface
    {
        return (new DateTimeImmutable('@' . number_format(($this->value / 1_000), 3)))
            ->setTimezone($timezone->asDateTimeZone());
    }

    /**
     * @throws MaxOutBounds
     * @throws MinOutBounds
     * @throws NotMultipleOf
     *
     * @psalm-mutation-free
     */
    #[NoDiscard]
    public function toTimestamp(): Timestamp
    {
        return new Timestamp((int) floor($this->value / 1_000));
    }
}
