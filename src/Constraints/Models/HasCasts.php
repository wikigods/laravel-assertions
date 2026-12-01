<?php

namespace Wikigods\LaravelAssertions\Constraints\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Compares getCasts(): the key type cast of incrementing models ("id" => "int")
 * is part of it, as in Laravel.
 */
final class HasCasts extends ModelConstraint
{
    public function toString(): string
    {
        return 'has the expected casts';
    }

    protected function actual(Model $model): mixed
    {
        return $model->getCasts();
    }

    protected function message(mixed $other): string
    {
        return $this->trans('model.casts', ['class' => $this->className($other)]);
    }
}
