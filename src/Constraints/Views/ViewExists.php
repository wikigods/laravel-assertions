<?php

namespace Wikigods\LaravelAssertions\Constraints\Views;

use Illuminate\Support\Facades\View;
use Wikigods\LaravelAssertions\Constraints\Constraint;

/**
 * The view name ($other) exists ("posts.index", "package::view").
 */
final class ViewExists extends Constraint
{
    public function toString(): string
    {
        return 'is an existing view';
    }

    protected function matches(mixed $other): bool
    {
        return View::exists($other);
    }

    protected function message(mixed $other): string
    {
        return $this->trans('view.exists', ['view' => $other]);
    }

    protected function negatedMessage(mixed $other): string
    {
        return $this->trans('view.not_exists', ['view' => $other]);
    }
}
