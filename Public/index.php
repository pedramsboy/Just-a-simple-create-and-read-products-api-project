<?php
// public/index.php
require __DIR__ . '/../Configuration.php';

use PresentationLayer\ProductController;

/* @var $app \Slim\App */
$app->post('/products', [ProductController::class, 'addProduct']);
$app->get('/products/{id}', [ProductController::class, 'getProduct']);
$app->get('/products', [ProductController::class, 'getAllProducts']);

$app->run();