<?php

namespace ApplicationLayer\Services;

use ApplicationLayer\Interfaces\IProductRepository;
use Domain\Entities\Product;

class AddProduct
{
    private IProductRepository $productRepository;

    public function __construct(IProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function execute(string $name, float $price, string $description): int
    {
        $product = new Product(null, $name, $price, $description);
        return $this->productRepository->add($product);
    }
}