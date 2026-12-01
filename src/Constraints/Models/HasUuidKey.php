<?php

namespace Wikigods\LaravelAssertions\Constraints\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Wikigods\LaravelAssertions\Constraints\Constraint;

/**
 * The primary key value of the model ($other) is a valid UUID.
 */
final class HasUuidKey extends Constraint
{
    public function toString(): string
    {
        return 'has a UUID primary key';
    }

    protected function matches(mixed $other): bool
    {
        return $other instanceof Model && Str::isUuid((string) $other->getKey());
    }

    protected function message(mixed $other): string
    {
        return $this->trans('model.uuid', [
            'class' => $this->className($other),
            'key' => $other instanceof Model ? $other->getKeyName() : 'id',
            'value' => $other instanceof Model ? var_export($other->getKey(), true) : '',
        ]);
    }
}
