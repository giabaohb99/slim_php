<?php
namespace App\Core;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;

class AuthMiddleware {
    private $nonSecureList = [];

    public function __construct($nonSecureList = []) {
        $this->nonSecureList = $nonSecureList;
    }

    public function __invoke(Request $request, RequestHandler $handler): Response {
        $path = $request->getUri()->getPath();
        $method = $request->getMethod();
        
        // Skip auth check for specific routes & methods like array('/users' => array('GET'))
        if (isset($this->nonSecureList[$path]) && in_array($method, $this->nonSecureList[$path])) {
            return $handler->handle($request);
        }

        $apiKey = $request->getHeaderLine('X-API-Key');
        
        if ($apiKey !== API_KEY) {
            return ResponseHelper::error('Unauthorized', 401);
        }
        
        return $handler->handle($request);
    }
}
