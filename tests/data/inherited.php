<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoParameterDefaultsExceptInherited\Tests\data;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Override;
use SplObjectStorage;

/**
 * Its own default is reported where it is; what implements it must have one
 */
interface Pages
{
    public function page(int $number, int $length = 10): string; // reported: length
}

final readonly class FilePages implements Pages
{
    #[Override]
    public function page(int $number, int $length = 20): string
    {
        return $number . '/' . $length;
    }
}

final class Moment extends DateTimeImmutable
{
    #[Override]
    public function setTime(int $hour, int $minute, int $second = 0, int $microsecond = 0): static
    {
        return parent::setTime($hour, $minute, $second, $microsecond);
    }
}

interface Built
{
    public function __construct(int $size = 1); // reported: size
}

final readonly class Box implements Built
{
    public function __construct(public int $size = 1)
    {
    }
}

function sum(int ...$numbers): int
{
    return array_sum($numbers);
}

function maybe(?int $number): int
{
    return $number ?? 0;
}
