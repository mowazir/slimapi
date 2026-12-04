<?php

declare(strict_types=1);

use Slim\Routing\RouteCollectorProxy;
use App\Middleware\RequireAPIkey;
use App\Controllers\Product;
use App\Controllers\ProductIndex;
use App\Middleware\GetProduct;


$app->group('/api', function(RouteCollectorProxy $group) {

    $group->get('/products', ProductIndex::class);

    $group->post('/products', [Product::class, 'create']);

    $group->group('', function(RouteCollectorProxy $group) {
            $group->get('/products/{id:[0-9]+}', Product::class . ':show');

            $group->patch('/products/{id:[0-9]+}', Product::class . ':update');

            $group->delete('/products/{id:[0-9]+}', [Product::class, 'delete']);
           
    }) ->add(GetProduct::class);

})->add(RequireAPIkey::class);


