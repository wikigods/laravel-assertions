<?php

namespace Wikigods\LaravelAssertions\Tests\Feature;

use Wikigods\LaravelAssertions\Tests\Fixtures\Models\Country;
use Wikigods\LaravelAssertions\Tests\Fixtures\Models\Phone;
use Wikigods\LaravelAssertions\Tests\Fixtures\Models\Post;
use Wikigods\LaravelAssertions\Tests\Fixtures\Models\Role;
use Wikigods\LaravelAssertions\Tests\Fixtures\Models\User;
use Wikigods\LaravelAssertions\Tests\TestCase;

class AssertsRelationshipsTest extends TestCase
{
    public function test_belongs_to(): void
    {
        $this->assertBelongsTo(Post::class, 'author', User::class);
        $this->assertBelongsTo(new Post, 'author', User::class, 'user_id', 'id');
    }

    public function test_has_one(): void
    {
        $this->assertHasOne(User::class, 'phone', Phone::class);
        $this->assertHasOne(User::class, 'phone', Phone::class, 'user_id', 'id');
    }

    public function test_has_many(): void
    {
        $this->assertHasMany(User::class, 'posts', Post::class);
        $this->assertHasMany(User::class, 'posts', Post::class, 'user_id', 'id');
    }

    public function test_belongs_to_many(): void
    {
        $this->assertBelongsToMany(User::class, 'roles', Role::class);
        $this->assertBelongsToMany(User::class, 'roles', Role::class, 'role_user', 'user_id', 'role_id');
    }

    public function test_has_one_through(): void
    {
        $this->assertHasOneThrough(Country::class, 'firstPost', Post::class, User::class);
        $this->assertHasOneThrough(Country::class, 'firstPost', Post::class, User::class, 'country_id', 'user_id');
    }

    public function test_has_many_through(): void
    {
        $this->assertHasManyThrough(Country::class, 'posts', Post::class, User::class);
        $this->assertHasManyThrough(Country::class, 'posts', Post::class, User::class, 'country_id', 'user_id');
    }

    public function test_missing_relationship(): void
    {
        $this->assertFailsWith(
            'The User model does not define the comments() relationship.',
            fn () => $this->assertHasMany(User::class, 'comments', Post::class),
        );
    }

    public function test_wrong_type(): void
    {
        $this->assertFailsWith(
            'User::posts() must be a HasOne relationship, HasMany given.',
            fn () => $this->assertHasOne(User::class, 'posts', Post::class),
        );

        $this->assertFailsWith(
            'User::notARelation() must be a BelongsTo relationship, string given.',
            fn () => $this->assertBelongsTo(User::class, 'notARelation', Post::class),
        );

        $this->assertFailsWith(
            'Country::firstPost() must be a HasManyThrough relationship, HasOneThrough given.',
            fn () => $this->assertHasManyThrough(Country::class, 'firstPost', Post::class, User::class),
        );
    }

    public function test_wrong_related_model(): void
    {
        $this->assertFailsWith(
            'Post::author() must be related to '.Role::class.', '.User::class.' given.',
            fn () => $this->assertBelongsTo(Post::class, 'author', Role::class),
        );
    }

    public function test_wrong_through_model(): void
    {
        $this->assertFailsWith(
            'Country::posts() must go through '.Phone::class.', '.User::class.' given.',
            fn () => $this->assertHasManyThrough(Country::class, 'posts', Post::class, Phone::class),
        );
    }

    public function test_wrong_keys(): void
    {
        $this->assertFailsWith(
            'Post::author() foreign key must be [author_id], [user_id] given.',
            fn () => $this->assertBelongsTo(Post::class, 'author', User::class, 'author_id'),
        );

        $this->assertFailsWith(
            'User::roles() pivot table must be [users_roles], [role_user] given.',
            fn () => $this->assertBelongsToMany(User::class, 'roles', Role::class, 'users_roles'),
        );

        $this->assertFailsWith(
            'Country::posts() second key must be [author_id], [user_id] given.',
            fn () => $this->assertHasManyThrough(Country::class, 'posts', Post::class, User::class, secondKey: 'author_id'),
        );
    }
}
