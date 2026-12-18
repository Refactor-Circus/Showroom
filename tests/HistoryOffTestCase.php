<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Tests;

/**
 * Showroom with both of its Keen history flags off before it boots, as a
 * host that keeps Showroom's history to itself configures it.
 */
abstract class HistoryOffTestCase extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('showroom.keen.history.routes', false);
        $app['config']->set('showroom.keen.history.mcp', false);
    }
}
