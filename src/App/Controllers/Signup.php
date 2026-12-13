<?php

declare(strict_types=1);

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\PhpRenderer;
use Valitron\Validator;

class Signup
{

    public function __construct( private PhpRenderer $view,
                                 private Validator $validator)
    {
        $this->validator->mapFieldsRules([
            'name' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', ['lengthMin', 5]],
            'pass_confirm' => ['required', ['equals', 'password']]
        ]);

    }

    public function new(Request $request, Response $response) : Response
    {
        return $this->view->render($response, 'signup.php');
    }

    public function create(Request $request, Response $response) : Response
    {
        $data = $request->getParsedBody();

        $this->validator = $this->validator->withData($data);

        if (! $this->validator->validate()) {
            return $this->view->render($response, 'signup.php', [
                'errors' => $this->validator->errors(),
                'data' => $data
            ]);
        }

        $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);

        $api_key = bin2hex(random_bytes(16));

        $data['api_key'] = $api_key;

        print_r($data);

        return $response;

    }


}

