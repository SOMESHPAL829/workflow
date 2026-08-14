<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Config;
use App\Database;
use App\HealthController;
use App\Http\JsonResponse;
use App\Http\NotFoundException;
use App\MysqlWipSubTransferRepository;
use App\RequestPath;
use App\Router;
use App\WipSubTransferController;

$config = Config::fromEnv(dirname(__DIR__) . '/.env');
$database = Database::fromConfig($config);

$router = new Router();
$router->get('/health', static function () use ($database): array {
    return (new HealthController($database))->show();
});
$router->get('/wip-sub-transfers', static function () use ($database): array {
    $controller = new WipSubTransferController(
        new MysqlWipSubTransferRepository($database->pdo()),
    );

    return $controller->index($_GET);
});
$router->get('/wip-sub-transfers/{id}', static function (array $params) use ($database): array {
    $controller = new WipSubTransferController(
        new MysqlWipSubTransferRepository($database->pdo()),
    );

    return $controller->index(['id' => $params['id']] + $_GET);
});

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = RequestPath::fromUri(
    parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/',
    $config->basePath,
);

try {
    $payload = $router->dispatch($method, $path);
    $status = 200;
    if (!isset($payload['items']) && ($payload['status'] ?? 'ok') !== 'ok') {
        $status = 503;
    }
    JsonResponse::from($payload, $status)->send();
} catch (NotFoundException $e) {
    JsonResponse::from(['error' => $e->getMessage()], 404)->send();
} catch (\Throwable $e) {
    JsonResponse::from(['error' => 'Service unavailable', 'detail' => $e->getMessage()], 503)->send();
}
