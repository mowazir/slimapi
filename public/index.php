<?php

declare(strict_types=1);

use App\Repositories\ProductRepository;
use DI\ContainerBuilder;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use Slim\Handlers\Strategies\RequestResponseArgs;
use App\Middleware\AddJsonResponseHeader;

define('APP_ROOT', dirname(__DIR__));

require_once APP_ROOT . '/vendor/autoload.php';

$builder = new ContainerBuilder;

$container = $builder->addDefinitions(APP_ROOT . '/config/definitions.php')->build();

AppFactory::setContainer($container);

$app = AppFactory::create();

$collector = $app->getRouteCollector();

$collector->setDefaultInvocationStrategy(new RequestResponseArgs);

$app->addBodyParsingMiddleware();

$error_middleware = $app->addErrorMiddleware(true, true, true);

$error_handler = $error_middleware->getDefaultErrorHandler();

$error_handler->forceContentType('application/json');

$app->add(new AddJsonResponseHeader);

$app->get('/api/products', App\Controllers\ProductIndex::class);

$app->get('/api/products/{id:[0-9]+}', App\Controllers\Product::class . ':show')
    ->add(App\Middleware\GetProduct::class);

$app->post('/api/products', [App\Controllers\Product::class, 'create']);

$app->patch('/api/products/{id:[0-9]+}', App\Controllers\Product::class . ':update')
    ->add(App\Middleware\GetProduct::class);



$app->run();



