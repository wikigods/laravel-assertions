<?php

namespace Wikigods\LaravelAssertions\Tests\Fixtures\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Country extends Model
{
    public function posts(): HasManyThrough
    {
        return $this->hasManyThrough(Post::class, User::class);
    }

    public function firstPost(): HasOneThrough
    {
        return $this->hasOneThrough(Post::class, User::class);
    }
}
