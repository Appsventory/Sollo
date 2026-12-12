<?php

require dirname(__DIR__) . '/core/bootstrap.php';

use Core\Foundation\Http\Session;
use Core\Foundation\Routing\Router;
use Core\Foundation\Storage\Storage;
use Core\Framework\Velo\Nixs\Support\PathResolver;
use Core\Framework\Velo\Nixs\Support\TemplateCache;
use Core\Providers\RouteServiceProvider;

$root = sys_get_temp_dir() . '/sollo-consumer-' . bin2hex(random_bytes(6));
$routeFile = $root . '/app/Routes/web.php';
$viewFile = $root . '/resources/Views/smoke.nixs.php';
$storageFile = $root . '/public/storage/uploads/smoke.txt';

mkdir(dirname($routeFile), 0755, true);
mkdir(dirname($viewFile), 0755, true);
file_put_contents(
    $routeFile,
    "<?php\n\\Core\\Foundation\\Routing\\Router::get('/consumer-smoke', static fn() => 'ok');\n"
);
file_put_contents($viewFile, 'view');

try {
    Router::clearRoutes();
    (new RouteServiceProvider($root))->boot();
    if (!isset(Router::getRoutes()['GET']['/consumer-smoke'])) {
        throw new RuntimeException('Routes were not loaded from the consumer root.');
    }

    PathResolver::setBasePath($root);
    if (PathResolver::resolve('smoke') !== $viewFile) {
        throw new RuntimeException('Nixs views were not resolved from the consumer root.');
    }

    TemplateCache::setCacheDir($root . '/storage/framework/views');
    $compiledPath = TemplateCache::store($viewFile, filemtime($viewFile), '<?php echo "ok";');
    if (TemplateCache::find($viewFile, filemtime($viewFile)) !== $compiledPath) {
        throw new RuntimeException('Compiled templates were not cached in the consumer root.');
    }

    Storage::setRoot($root . '/public/storage');
    if (!Storage::put('uploads/smoke.txt', 'ok') || Storage::get('uploads/smoke.txt') !== 'ok') {
        throw new RuntimeException('Storage did not use the consumer public directory.');
    }

    echo "Package consumer bootstrap test passed.\n";
} finally {
    Router::clearRoutes();
    TemplateCache::clear();
    @unlink($routeFile);
    @unlink($viewFile);
    @unlink($storageFile);

    foreach ([
        $root . '/storage/framework/views',
        $root . '/storage/framework',
        $root . '/storage',
        $root . '/public/storage/uploads',
        $root . '/public/storage',
        $root . '/public',
        $root . '/app/Routes',
        $root . '/app',
        $root . '/resources/Views',
        $root . '/resources',
        $root,
    ] as $directory) {
        @rmdir($directory);
    }
}
