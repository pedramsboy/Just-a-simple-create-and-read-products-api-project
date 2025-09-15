<?php
use App\ProductController;
// public/index.php
require __DIR__ . '/../Configuration.php';

$app->get('/', [ProductController::class , 'index']);
$app->post('/products', [ProductController::class, 'addProduct']);
$app->get('/products/{id}', [ProductController::class, 'getProduct']);
$app->get('/products', [ProductController::class, 'getAllProducts']);

$app->run();