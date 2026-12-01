<?php

namespace Wikigods\LaravelAssertions\Constraints\Models;

use Illuminate\Database\Eloquent\Model;

final class HasAppends extends ModelConstraint
{
    public function toString(): string
    {
        return 'has the expected appends';
    }

    protected function actual(Model $model): mixed
    {
        return $model->getAppends();
    }

    protected function message(mixed $other): string
    {
        return $this->trans('model.appends', ['class' => $this->className($other)]);
    }
}
