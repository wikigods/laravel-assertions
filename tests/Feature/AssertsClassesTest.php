<?php

namespace Wikigods\LaravelAssertions\Tests\Feature;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Wikigods\LaravelAssertions\Tests\Fixtures\Models\FeaturedPost;
use Wikigods\LaravelAssertions\Tests\Fixtures\Models\GeneratesSlugs;
use Wikigods\LaravelAssertions\Tests\Fixtures\Models\Post;
use Wikigods\LaravelAssertions\Tests\TestCase;

class AssertsClassesTest extends TestCase
{
    public function test_class_uses_trait(): void
    {
        $this->assertClassUsesTrait(SoftDeletes::class, Post::class);
        $this->assertClassUsesTrait(SoftDeletes::class, new Post);
        $this->assertClassNotUsesTrait(HasUuids::class, Post::class);
    }

    public function test_traits_of_parents_and_nested_traits_count(): void
    {
        $this->assertClassUsesTrait(SoftDeletes::class, FeaturedPost::class);
        $this->assertClassUsesTrait(GeneratesSlugs::class, Post::class);
    }

    public function test_class_uses_trait_fails(): void
    {
        $this->assertFailsWith(
            Post::class.' must use the '.HasUuids::class.' trait.',
            fn () => $this->assertClassUsesTrait(HasUuids::class, Post::class),
        );
    }

    public function test_class_not_uses_trait_fails(): void
    {
        $this->assertFailsWith(
            Post::class.' must not use the '.SoftDeletes::class.' trait.',
            fn () => $this->assertClassNotUsesTrait(SoftDeletes::class, Post::class),
        );
    }
}
