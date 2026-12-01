<?php

namespace Wikigods\LaravelAssertions\Constraints;

use PHPUnit\Framework\Constraint\Constraint as PHPUnitConstraint;
use PHPUnit\Framework\Constraint\LogicalNot;
use PHPUnit\Framework\Constraint\Operator;
use PHPUnit\Framework\ExpectationFailedException;
use SebastianBergmann\Comparator\ComparisonFailure;
use Wikigods\LaravelAssertions\Support\Message;

/**
 * Base of every constraint of the package.
 *
 * PHPUnit builds failure messages as "Failed asserting that <description>.", which
 * cannot be translated. Here the whole sentence comes from the translation files
 * (resources/lang/{locale}/messages.php), so failures read like the ones written by
 * hand: "The [posts.index] route should be registered."
 */
abstract class Constraint extends PHPUnitConstraint
{
    /**
     * Failure message when the constraint does not match.
     */
    abstract protected function message(mixed $other): string;

    /**
     * Failure message when the constraint is negated (assertNot*) and it matches.
     */
    protected function negatedMessage(mixed $other): string
    {
        return 'not '.$this->message($other);
    }

    /**
     * Diff shown below the message (expected vs actual), when it makes sense.
     */
    protected function comparisonFailure(mixed $other): ?ComparisonFailure
    {
        return null;
    }

    public function toString(): string
    {
        return 'matches the '.static::class.' constraint';
    }

    /**
     * Same as PHPUnit's fail(), but with the translated sentence as the message.
     */
    protected function fail(mixed $other, string $description, ?ComparisonFailure $comparisonFailure = null): never
    {
        $this->throwFailure($this->message($other), $description, $comparisonFailure ?? $this->comparisonFailure($other));
    }

    /**
     * Used by Not and by PHPUnit's LogicalNot (as "Failed asserting that ...").
     */
    protected function failureDescriptionInContext(Operator $operator, mixed $role, mixed $other): string
    {
        // PHPUnit adds its own final period.
        return $operator instanceof LogicalNot || $operator instanceof Not
            ? rtrim($this->negatedMessage($other), '.')
            : '';
    }

    /**
     * Called by Not when the negated constraint matches.
     *
     * @internal
     */
    public function failNegated(mixed $other, string $description): never
    {
        $this->throwFailure($this->negatedMessage($other), $description);
    }

    protected function trans(string $key, array $replace = []): string
    {
        return Message::get($key, $replace);
    }

    protected function className(object|string $class): string
    {
        return class_basename(is_object($class) ? $class::class : $class);
    }

    private function throwFailure(string $message, string $description, ?ComparisonFailure $comparisonFailure = null): never
    {
        if ($description !== '') {
            $message = $description."\n".$message;
        }

        throw new ExpectationFailedException($message, $comparisonFailure);
    }
}
