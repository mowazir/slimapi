<?php

declare(strict_types=1);

use App\Controllers\Home;
use App\Controllers\Product;
use App\Controllers\ProductIndex;
use App\Controllers\Signup;
use App\Middleware\AddJsonResponseHeader;
use App\Middleware\GetProduct;
use App\Middleware\RequireAPIkey;
use Slim\Routing\RouteCollectorProxy;


$app->get('/', Home::class);

$app->get('/signup', Signup::class);

$app->post('/signup', [Signup::class, 'create']);


$app->group('/api', function(RouteCollectorProxy $group) {

    $group->get('/products', ProductIndex::class);

    $group->post('/products', [Product::class, 'create']);

    $group->group('', function(RouteCollectorProxy $group) {
            $group->get('/products/{id:[0-9]+}', Product::class . ':show');

            $group->patch('/products/{id:[0-9]+}', Product::class . ':update');

            $group->delete('/products/{id:[0-9]+}', [Product::class, 'delete']);
           
    }) ->add(GetProduct::class);

})->add(RequireAPIkey::class)
  ->add(new AddJsonResponseHeader); // you can use both as class constant or object



