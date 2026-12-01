<?php

namespace Wikigods\LaravelAssertions\Constraints\Classes;

use Wikigods\LaravelAssertions\Constraints\Constraint;

/**
 * The class or object ($other) uses the trait, directly, through a parent class
 * or through another trait.
 */
final class UsesTrait extends Constraint
{
    public function __construct(private readonly string $trait) {}

    public function toString(): string
    {
        return 'uses the '.$this->trait.' trait';
    }

    protected function matches(mixed $other): bool
    {
        return in_array($this->trait, class_uses_recursive($other), true);
    }

    protected function message(mixed $other): string
    {
        return $this->trans('class.uses_trait', $this->replacements($other));
    }

    protected function negatedMessage(mixed $other): string
    {
        return $this->trans('class.not_uses_trait', $this->replacements($other));
    }

    private function replacements(mixed $other): array
    {
        return [
            'class' => is_object($other) ? $other::class : $other,
            'trait' => $this->trait,
        ];
    }
}
