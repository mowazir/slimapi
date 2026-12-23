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
use App\Controllers\Login;
use App\Middleware\ActivateSession;
use App\Controllers\Profile;
use App\Middleware\RequireLogin;

$app->group('', function (RouteCollectorProxy $group) {

    $group->get('/', Home::class);

    $group->get('/signup', Signup::class);

    $group->post('/signup', [Signup::class, 'create']);

    $group->get('/signup/success', [Signup::class, 'success']);

    $group->get('/login', [Login::class, 'new']);

    $group->post('/login', [Login::class, 'create']);

    $group->get('/logout', [Login::class, 'destroy']);

    $group->post('/profile', [Profile::class, 'show'])
     ->add(RequireLogin::class);

})->add(ActivateSession::class);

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



