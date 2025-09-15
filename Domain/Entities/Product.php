<?php
namespace Domain\Entities;
class Product
{
    public ?int $id;
    public string $name;
    public float $price;
    public string $description;

    public function __construct(?int $id, string $name, float $price, string $description)
    {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->description = $description;
    }
}