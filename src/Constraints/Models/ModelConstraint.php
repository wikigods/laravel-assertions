<?php

namespace Wikigods\LaravelAssertions\Constraints\Models;

use Illuminate\Database\Eloquent\Model;
use SebastianBergmann\Comparator\ComparisonFailure;
use SebastianBergmann\Exporter\Exporter;
use Wikigods\LaravelAssertions\Constraints\Constraint;

/**
 * Compares a value read from a model ($other: class name or instance) with the
 * expected one. On failure PHPUnit shows the diff.
 */
abstract class ModelConstraint extends Constraint
{
    public function __construct(protected readonly mixed $expected) {}

    /**
     * Value read from the model.
     */
    abstract protected function actual(Model $model): mixed;

    protected function matches(mixed $other): bool
    {
        return $this->actual($this->model($other)) == $this->expected;
    }

    protected function comparisonFailure(mixed $other): ComparisonFailure
    {
        $actual = $this->actual($this->model($other));
        $exporter = new Exporter;

        return new ComparisonFailure(
            $this->expected,
            $actual,
            $exporter->export($this->expected),
            $exporter->export($actual),
        );
    }

    protected function model(mixed $other): Model
    {
        return $other instanceof Model ? $other : new $other;
    }
}
