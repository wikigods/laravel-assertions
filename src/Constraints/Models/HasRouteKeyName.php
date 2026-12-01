<?php

namespace Wikigods\LaravelAssertions\Constraints\Models;

use Illuminate\Database\Eloquent\Model;

final class HasRouteKeyName extends ModelConstraint
{
    public function toString(): string
    {
        return 'has the route key name '.$this->expected;
    }

    protected function actual(Model $model): mixed
    {
        return $model->getRouteKeyName();
    }

    protected function message(mixed $other): string
    {
        return $this->trans('model.route_key_name', [
            'class' => $this->className($other),
            'expected' => $this->expected,
            'actual' => $this->actual($this->model($other)),
        ]);
    }
}
