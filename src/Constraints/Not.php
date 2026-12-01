<?php

namespace Wikigods\LaravelAssertions\Constraints;

use PHPUnit\Framework\Constraint\LogicalNot;
use PHPUnit\Framework\Constraint\UnaryOperator;
use SebastianBergmann\Comparator\ComparisonFailure;

/**
 * PHPUnit's LogicalNot (final) with the package's translated messages.
 *
 * new Not(new RouteIsRegistered) fails with "The [x] route should not be registered."
 * instead of "Failed asserting that ...".
 */
final class Not extends UnaryOperator
{
    public function __construct(Constraint $constraint)
    {
        parent::__construct($constraint);
    }

    public function operator(): string
    {
        return 'not';
    }

    public function precedence(): int
    {
        return 5;
    }

    protected function matches(mixed $other): bool
    {
        return ! $this->constraint()->evaluate($other, '', true);
    }

    protected function transformString(string $string): string
    {
        return LogicalNot::negate($string);
    }

    protected function fail(mixed $other, string $description, ?ComparisonFailure $comparisonFailure = null): never
    {
        /** @var Constraint $constraint */
        $constraint = $this->constraint();

        $constraint->failNegated($other, $description);
    }
}
