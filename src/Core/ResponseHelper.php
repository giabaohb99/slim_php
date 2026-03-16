<?php
namespace App\Core;

use Slim\Psr7\Response;

class ResponseHelper {
    public static function json($data, $status = 200) {
        $response = new Response();
        $response->getBody()->write(json_encode($data));
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($status);
    }

    public static function error($message, $status = 422) {
        return self::json(['error' => $message], $status);
    }
}
