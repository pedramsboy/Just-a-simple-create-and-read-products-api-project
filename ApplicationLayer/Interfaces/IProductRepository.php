<?php

namespace ApplicationLayer\Interfaces;

use Domain\Entities\Product;

interface IProductRepository
{
    public function add(Product $product): int;
    public function getById(int $id): ?Product;
    public function getAll(): array;
}