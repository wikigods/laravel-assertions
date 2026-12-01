<?php

namespace Wikigods\LaravelAssertions\Tests\Feature;

use Illuminate\Support\Str;
use PHPUnit\Framework\ExpectationFailedException;
use Wikigods\LaravelAssertions\Tests\Fixtures\Models\Document;
use Wikigods\LaravelAssertions\Tests\Fixtures\Models\Post;
use Wikigods\LaravelAssertions\Tests\TestCase;

class AssertsModelsTest extends TestCase
{
    public function test_route_key_name(): void
    {
        $this->assertRouteKeyName('slug', Post::class);
        $this->assertRouteKeyName('slug', new Post);
    }

    public function test_route_key_name_fails(): void
    {
        $this->assertFailsWith(
            'The Post model route key name must be [id], [slug] given.',
            fn () => $this->assertRouteKeyName('id', Post::class),
        );
    }

    public function test_casts(): void
    {
        // Key order does not matter.
        $this->assertCasts([
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
            'deleted_at' => 'datetime',
            'id' => 'int',
        ], Post::class);
    }

    public function test_casts_fail_with_a_diff(): void
    {
        try {
            $this->assertCasts(['published_at' => 'date'], Post::class);
        } catch (ExpectationFailedException $e) {
            $this->assertSame('The Post model casts do not match the expected casts.', $e->getMessage());
            $this->assertNotNull($e->getComparisonFailure());
            $this->assertStringContainsString("'datetime'", $e->getComparisonFailure()->getDiff());

            return;
        }

        $this->fail('The assertion should have failed.');
    }

    public function test_appends(): void
    {
        $this->assertAppends(['excerpt'], Post::class);
    }

    public function test_appends_fail(): void
    {
        $this->assertFailsWith(
            'The Post model appends do not match the expected appends.',
            fn () => $this->assertAppends([], Post::class),
        );
    }

    public function test_is_uuid(): void
    {
        $this->assertIsUuid((new Document)->forceFill(['id' => (string) Str::uuid()]));
        $this->assertIsUuid((new Document)->forceFill(['id' => (string) Str::orderedUuid()]));
    }

    public function test_is_uuid_fails(): void
    {
        $this->assertFailsWith(
            "The Post model id must be a valid UUID, 5 given.",
            fn () => $this->assertIsUuid((new Post)->forceFill(['id' => 5])),
        );

        $this->assertFailsWith(
            'The Document model id must be a valid UUID, NULL given.',
            fn () => $this->assertIsUuid(new Document),
        );
    }
}
