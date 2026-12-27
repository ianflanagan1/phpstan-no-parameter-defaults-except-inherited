<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoParameterDefaultsExceptInherited\Tests\data;

use ArrayIterator;
use IteratorAggregate;
use Override;
use RuntimeException;

interface Rates
{
    public function rate(string $currency, int $places = 2): string; // reported: places
}

abstract class Base
{
    public function __construct(protected string $name)
    {
    }

    abstract public function label(string $separator): string;
}

final class Report extends Base
{
    public const array NAMES = [];

    public function __construct(string $name = 'report') // reported: name
    {
        parent::__construct($name);
    }

    #[Override]
    public function label(string $separator, bool $isLong = false): string // reported: isLong
    {
        return $this->name . $separator . ($isLong ? 'long' : 'short');
    }

    public static function of(
        string $name,
        ?string $title = null, // reported: title
        int $size = 1, // reported: size
    ): self {
        return new self($name . $title . $size);
    }
}

final class NotFound extends RuntimeException
{
    public function __construct(string $message = 'not found') // reported: message
    {
        parent::__construct($message);
    }
}

final readonly class Point
{
    public function __construct(
        public int $x,
        public int $y = 0, // reported: y
    ) {
    }
}

function free(int $size = 1): int // reported: size
{
    $closure = static function (int $by = 2): int { // reported: by
        return $by;
    };
    $arrow = static fn (int $by = 3): int => $by; // reported: by

    return $size + $closure() + $arrow();
}
