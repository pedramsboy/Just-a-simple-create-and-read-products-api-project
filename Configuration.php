<?php

//Why ? 
require __DIR__ . '/vendor/autoload.php';

use App\Infrastructure\Persistence\MySQLProductRepository;
use ApplicationLayer\Services\AddProduct;
use ApplicationLayer\Services\GetProduct;
use DI\Container;
use DI\ContainerBuilder;
use Slim\Factory\AppFactory;

// Create DI container
$containerBuilder = new ContainerBuilder();
$containerBuilder->addDefinitions([
    PDO::class => function () {
        $host = 'localhost';
        $dbname = 'product_db';
        $username = 'root';
        $password = 'Sboy1379!#&(';

        return new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    },
    MySQLProductRepository::class => function (Container $container) {
        return new MySQLProductRepository($container->get(PDO::class));
    },
    AddProduct::class => function (Container $container) {
        return new AddProduct($container->get(MySQLProductRepository::class));
    },
    GetProduct::class => function (Container $container) {
        return new GetProduct($container->get(MySQLProductRepository::class));
    },
]);

$container = $containerBuilder->build();
AppFactory::setContainer($container);

$app = AppFactory::create();

$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
$app->addErrorMiddleware(true, true, true);

return $app;