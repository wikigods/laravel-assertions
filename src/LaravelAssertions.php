<?php

namespace Wikigods\LaravelAssertions;

use Wikigods\LaravelAssertions\Concerns\AssertsBroadcasting;
use Wikigods\LaravelAssertions\Concerns\AssertsClasses;
use Wikigods\LaravelAssertions\Concerns\AssertsModels;
use Wikigods\LaravelAssertions\Concerns\AssertsRelationships;
use Wikigods\LaravelAssertions\Concerns\AssertsRoutes;
use Wikigods\LaravelAssertions\Concerns\AssertsViews;

/**
 * Every assertion of the package. Use it in a PHPUnit TestCase (Laravel's
 * Tests\TestCase extends PHPUnit\Framework\TestCase).
 */
trait LaravelAssertions
{
    use AssertsBroadcasting;
    use AssertsClasses;
    use AssertsModels;
    use AssertsRelationships;
    use AssertsRoutes;
    use AssertsViews;
}
