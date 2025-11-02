<?php

declare(strict_types=1);

header("Access-Control-Allow-Origin: *"); // Permite todas as origens (use a origem do frontend em produção, ex.: http://127.0.0.1:5500)
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

use Slenix\Core\AppFactory;

require_once __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create(SLENIX_START);
