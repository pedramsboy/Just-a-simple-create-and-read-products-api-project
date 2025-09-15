<?php
namespace ApplicationLayer\Services;

use Applicationlayer\Interfaces\IProductRepository;
use Domain\Entities\Product;

class GetProduct
{
    private IProductRepository $productRepository;

    public function __construct(IProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getById(int $id): ?Product
    {
        return $this->productRepository->getById($id);
    }

    public function getAll(): array
    {
        return $this->productRepository->getAll();
    }
}