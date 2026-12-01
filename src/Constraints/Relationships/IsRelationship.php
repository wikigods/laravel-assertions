<?php

namespace Wikigods\LaravelAssertions\Constraints\Relationships;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Wikigods\LaravelAssertions\Constraints\Constraint;

/**
 * The model ($other: class name or instance) defines an Eloquent relationship:
 * the method exists, returns the expected type, points to the expected model
 * and, when given, uses the expected keys. No query is run.
 */
final class IsRelationship extends Constraint
{
    /**
     * Key name => relation getter that returns it.
     */
    private const GETTERS = [
        'foreign_key' => 'getForeignKeyName',
        'owner_key' => 'getOwnerKeyName',
        'local_key' => 'getLocalKeyName',
        'table' => 'getTable',
        'foreign_pivot_key' => 'getForeignPivotKeyName',
        'related_pivot_key' => 'getRelatedPivotKeyName',
        'first_key' => 'getFirstKeyName',
        'second_key' => 'getForeignKeyName',
        'second_local_key' => 'getSecondLocalKeyName',
    ];

    /**
     * @param  class-string<Relation>  $type
     * @param  class-string<Model>  $related
     * @param  array<string, string|null>  $keys  Keys of self::GETTERS; null values are not checked.
     * @param  class-string<Model>|null  $through  Intermediate model of *Through relationships.
     */
    public function __construct(
        private readonly string $relation,
        private readonly string $type,
        private readonly string $related,
        private readonly array $keys = [],
        private readonly ?string $through = null,
    ) {}

    public function toString(): string
    {
        return sprintf('defines the %s() %s relationship', $this->relation, class_basename($this->type));
    }

    protected function matches(mixed $other): bool
    {
        return $this->failure($other) === null;
    }

    protected function message(mixed $other): string
    {
        [$key, $replace] = $this->failure($other) ?? ['relation.type', []];

        return $this->trans($key, $replace + [
            'class' => $this->className($other),
            'relation' => $this->relation,
            'method' => $this->className($other).'::'.$this->relation,
        ]);
    }

    /**
     * First thing that does not match, as [message key, replacements].
     */
    private function failure(mixed $other): ?array
    {
        $model = $other instanceof Model ? $other : new $other;

        if (! method_exists($model, $this->relation)) {
            return ['relation.missing', []];
        }

        $relation = $model->{$this->relation}();

        if (! $relation instanceof $this->type) {
            return ['relation.type', [
                'expected' => class_basename($this->type),
                'actual' => is_object($relation) ? class_basename($relation) : get_debug_type($relation),
            ]];
        }

        if (! $relation->getRelated() instanceof $this->related) {
            return ['relation.related', [
                'expected' => $this->related,
                'actual' => $relation->getRelated()::class,
            ]];
        }

        // In *Through relationships the parent is the intermediate model.
        if ($this->through !== null && ! $relation->getParent() instanceof $this->through) {
            return ['relation.through', [
                'expected' => $this->through,
                'actual' => $relation->getParent()::class,
            ]];
        }

        foreach (array_filter($this->keys, fn ($value) => $value !== null) as $name => $expected) {
            $actual = $relation->{self::GETTERS[$name]}();

            if ($actual !== $expected) {
                return ['relation.key', [
                    'key' => $this->trans('keys.'.$name),
                    'expected' => $expected,
                    'actual' => $actual,
                ]];
            }
        }

        return null;
    }
}
