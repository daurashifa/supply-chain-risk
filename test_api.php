<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$code = 'ID';
$response = \Illuminate\Support\Facades\Http::get("https://api.worldbank.org/v2/country/$code/indicator/NY.GDP.MKTP.CD?format=json&per_page=20");
echo json_encode($response->json());
