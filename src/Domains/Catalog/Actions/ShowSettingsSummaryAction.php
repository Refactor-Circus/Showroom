<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Catalog\Actions;

use RefactorCircus\Keystone\Packages\PackageRegistry;
use RefactorCircus\Showroom\Domains\Catalog\Events\SettingsSummaryShowingActionEvent;
use RefactorCircus\Showroom\Domains\Catalog\Events\SettingsSummaryShowingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Catalog\Events\SettingsSummaryShownActionEvent;
use Throwable;

/**
 * @phpstan-type Summary array{
 *     authorization: bool,
 *     routes: array{enabled: bool, prefix: string, middleware: list<string>},
 *     mcp: array{web: array{enabled: bool, route: string, middleware: list<string>}, local: array{enabled: bool, handle: string}},
 *     pagination: array{per_page: int, max_per_page: int},
 * }
 */
final class ShowSettingsSummaryAction
{
    /**
     * How Showroom is set up for its API and MCP, each value cast as the
     * package reads it: a switch reads as a boolean (env strings such as
     * "false" included) and falls back to its default when absent or
     * unreadable (routes, web MCP and authorization on, local MCP off),
     * middleware is a list of names (the route middleware exactly as
     * Keystone applies it: a list of strings as set, anything else
     * ['api', 'auth:api']), and a page size that is no number is the
     * default.
     *
     * @return Summary
     */
    public function execute(): array
    {
        SettingsSummaryShowingActionEvent::dispatch();

        try {
            $summary = $this->perform();
        } catch (Throwable $exception) {
            SettingsSummaryShowingFailedActionEvent::dispatch($exception);

            throw $exception;
        }

        SettingsSummaryShownActionEvent::dispatch($summary);

        return $summary;
    }

    /**
     * @return Summary
     */
    private function perform(): array
    {
        $package = app(PackageRegistry::class)->get('showroom');

        return [
            'authorization' => $package->authorizes(),
            'routes' => [
                'enabled' => $package->flag('routes.enabled', true),
                'prefix' => self::string('showroom.routes.prefix'),
                'middleware' => $package->routeMiddleware(),
            ],
            'mcp' => [
                'web' => [
                    'enabled' => $package->flag('mcp.web.enabled', true),
                    'route' => self::string('showroom.mcp.web.route'),
                    'middleware' => self::names('showroom.mcp.web.middleware'),
                ],
                'local' => [
                    'enabled' => $package->flag('mcp.local.enabled', false),
                    'handle' => self::string('showroom.mcp.local.handle'),
                ],
            ],
            'pagination' => [
                'per_page' => self::integer('showroom.pagination.per_page', 25),
                'max_per_page' => self::integer('showroom.pagination.max_per_page', 100),
            ],
        ];
    }

    private static function string(string $key): string
    {
        $value = config($key);

        return is_scalar($value) ? (string) $value : '';
    }

    /**
     * A middleware list: one name or several, anything but a name left out.
     *
     * @return list<string>
     */
    private static function names(string $key): array
    {
        return array_values(array_filter((array) config($key, []), is_string(...)));
    }

    private static function integer(string $key, int $default): int
    {
        $value = config($key, $default);

        return is_numeric($value) ? (int) $value : $default;
    }
}
