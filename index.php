<?php

declare(strict_types=1);

header('Content-Type: text/plain; charset=utf-8');

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($path) {
    case '/':
        echo "Hello from PHP on SakooCloud!\n";
        break;
    case '/healthz':
        echo "ok\n";
        break;
    default:
        http_response_code(404);
        echo "Not found\n";
}
