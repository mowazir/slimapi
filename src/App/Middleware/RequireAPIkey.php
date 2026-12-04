<?php

declare(strict_types=1);

namespace App\Middleware;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Factory\ResponseFactory;


class RequireAPIkey
{
    public function __construct(private ResponseFactory $factory)
    {
       
    }

    public function __invoke(Request $request, RequestHandler $handler) : Response
    {
        //$params = $request->getQueryParams(); //passong query string
        
      //  if (! array_key_exists('api-key', $params)) {
           if(! $request->hasHeader('X-API-Key')) { //using req header

            $response = $this->factory->createResponse();

            $response->getBody()
                     ->write(json_encode('api-key missing from request'));

            return $response->withStatus(400); //for bad request

        }

        // if ($params['api-key'] !== 'abc123') {
           if ($request->getHeaderLine('X-API-Key') !== 'abc123') {
            
           $response = $this->factory->createResponse();

           $response->getBody()
                     ->write(json_encode('invalid API key'));

            return $response->withStatus(401); //unauthorised request

        }

       $response = $handler->handle($request);

       return $response->withHeader('Content-Type', 'application/json');


    }
}
