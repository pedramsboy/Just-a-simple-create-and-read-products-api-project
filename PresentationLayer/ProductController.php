<?php
namespace App;

use ApplicationLayer\Services\AddProduct;
use ApplicationLayer\Services\GetProduct;
use Slim\Psr7\Request;
use Slim\Psr7\Response;


class ProductController
{

    public function index(Request $request, Response $response)
    {
        $response->getBody()->write(json_encode(['id' => 2, 'message' => 'Product added successfully']));
        return $response->withStatus(201)->withHeader('Content-Type', 'application/json');
    }
    public function addProduct(Request $request, Response $response, AddProduct $addProduct): Response
    {
        $data = $request->getParsedBody();

        // Validation
        if (!isset($data['name']) || !isset($data['price']) || !isset($data['description'])) {
            $response->getBody()->write(json_encode(['error' => 'Missing required fields']));
            return $response->withStatus(400)->withHeader('Content-Type', 'application/json');
        }

        $id = $addProduct->execute(
            $data['name'],
            (float)$data['price'],
            $data['description']
        );

        $response->getBody()->write(json_encode(['id' => $id, 'message' => 'Product added successfully']));
        return $response->withStatus(201)->withHeader('Content-Type', 'application/json');
    }

    public function getProduct(Request $request, Response $response, GetProduct $getProduct, array $args): Response
    {
        $id = (int)$args['id'];
        $product = $getProduct->getById($id);

        if (!$product) {
            $response->getBody()->write(json_encode(['error' => 'Product not found']));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }

        $response->getBody()->write(json_encode([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'description' => $product->description
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function getAllProducts(Request $request, Response $response, GetProduct $getProduct): Response
    {
        $products = $getProduct->getAll();

        $productsArray = [];
        foreach ($products as $product) {
            $productsArray[] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'description' => $product->description
            ];
        }

        $response->getBody()->write(json_encode($productsArray));
        return $response->withHeader('Content-Type', 'application/json');
    }
}