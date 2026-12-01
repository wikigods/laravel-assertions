<?php

namespace Wikigods\LaravelAssertions\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Wikigods\LaravelAssertions\Constraints\Relationships\IsRelationship;

/**
 * The keys are optional: only the ones given are checked.
 */
trait AssertsRelationships
{
    /**
     * @param  class-string<Model>|Model  $model
     * @param  class-string<Model>  $related
     */
    public static function assertBelongsTo(
        Model|string $model,
        string $relation,
        string $related,
        ?string $foreignKey = null,
        ?string $ownerKey = null,
        string $message = '',
    ): void {
        static::assertThat($model, new IsRelationship($relation, BelongsTo::class, $related, [
            'foreign_key' => $foreignKey,
            'owner_key' => $ownerKey,
        ]), $message);
    }

    /**
     * @param  class-string<Model>|Model  $model
     * @param  class-string<Model>  $related
     */
    public static function assertHasOne(
        Model|string $model,
        string $relation,
        string $related,
        ?string $foreignKey = null,
        ?string $localKey = null,
        string $message = '',
    ): void {
        static::assertThat($model, new IsRelationship($relation, HasOne::class, $related, [
            'foreign_key' => $foreignKey,
            'local_key' => $localKey,
        ]), $message);
    }

    /**
     * @param  class-string<Model>|Model  $model
     * @param  class-string<Model>  $related
     */
    public static function assertHasMany(
        Model|string $model,
        string $relation,
        string $related,
        ?string $foreignKey = null,
        ?string $localKey = null,
        string $message = '',
    ): void {
        static::assertThat($model, new IsRelationship($relation, HasMany::class, $related, [
            'foreign_key' => $foreignKey,
            'local_key' => $localKey,
        ]), $message);
    }

    /**
     * @param  class-string<Model>|Model  $model
     * @param  class-string<Model>  $related
     */
    public static function assertBelongsToMany(
        Model|string $model,
        string $relation,
        string $related,
        ?string $table = null,
        ?string $foreignPivotKey = null,
        ?string $relatedPivotKey = null,
        string $message = '',
    ): void {
        static::assertThat($model, new IsRelationship($relation, BelongsToMany::class, $related, [
            'table' => $table,
            'foreign_pivot_key' => $foreignPivotKey,
            'related_pivot_key' => $relatedPivotKey,
        ]), $message);
    }

    /**
     * @param  class-string<Model>|Model  $model
     * @param  class-string<Model>  $related
     * @param  class-string<Model>  $through
     */
    public static function assertHasOneThrough(
        Model|string $model,
        string $relation,
        string $related,
        string $through,
        ?string $firstKey = null,
        ?string $secondKey = null,
        string $message = '',
    ): void {
        static::assertThat($model, new IsRelationship($relation, HasOneThrough::class, $related, [
            'first_key' => $firstKey,
            'second_key' => $secondKey,
        ], $through), $message);
    }

    /**
     * @param  class-string<Model>|Model  $model
     * @param  class-string<Model>  $related
     * @param  class-string<Model>  $through
     */
    public static function assertHasManyThrough(
        Model|string $model,
        string $relation,
        string $related,
        string $through,
        ?string $firstKey = null,
        ?string $secondKey = null,
        string $message = '',
    ): void {
        static::assertThat($model, new IsRelationship($relation, HasManyThrough::class, $related, [
            'first_key' => $firstKey,
            'second_key' => $secondKey,
        ], $through), $message);
    }
}
