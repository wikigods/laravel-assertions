<?php

namespace Wikigods\LaravelAssertions\Constraints\Routes;

use Illuminate\Support\Facades\Route;
use Wikigods\LaravelAssertions\Constraints\Constraint;

/**
 * The route name ($other) is registered in the router.
 */
final class RouteIsRegistered extends Constraint
{
    public function toString(): string
    {
        return 'is a registered route';
    }

    protected function matches(mixed $other): bool
    {
        return Route::has($other);
    }

    protected function message(mixed $other): string
    {
        return $this->trans('route.registered', ['route' => $other]);
    }

    protected function negatedMessage(mixed $other): string
    {
        return $this->trans('route.not_registered', ['route' => $other]);
    }
}
