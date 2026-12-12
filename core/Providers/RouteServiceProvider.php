<?php

namespace Core\Providers;

use Core\Foundation\Routing\Router;

class RouteServiceProvider
{
    protected string $applicationPath;

    public function __construct(?string $applicationPath = null)
    {
        $this->applicationPath = rtrim(
            $applicationPath ?? dirname(__DIR__, 2),
            DIRECTORY_SEPARATOR
        );
    }

    /**
     * Define route model bindings, pattern filters, etc.
     */
    public function boot()
    {
        $this->routes();
    }

    /**
     * Define the routes for the application.
     */
    protected function routes()
    {
        $this->apiRoutes();
        $this->webRoutes();
    }

    /**
     * Define the "api" routes for the application.
     */
    protected function apiRoutes()
    {
        $apiRoutesPath = $this->basePath('app/Routes/api.php');

        if (! file_exists($apiRoutesPath)) {
            return;
        }

        Router::group([
            'prefix' => 'api',
            'middleware' => ['api']
        ], function () use ($apiRoutesPath) {
            require $apiRoutesPath;
        });
    }

    /**
     * Define the "web" routes for the application.
     */
    protected function webRoutes()
    {
        Router::group([
            'middleware' => ['web']
        ], function () {
            require $this->basePath('app/Routes/web.php');
        });
    }

    /**
     * Get the base path of the application.
     */
    protected function basePath($path = '')
    {
        return $this->applicationPath . ($path ? DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR) : '');
    }
}
