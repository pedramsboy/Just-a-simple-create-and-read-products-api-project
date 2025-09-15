<?php
namespace App\Infrastructure\Persistence;

use ApplicationLayer\Interfaces\IProductRepository;
use Domain\Entities\Product;
use PDO;

class MySQLProductRepository implements IProductRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function add(Product $product): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO products (name, price, description) VALUES (?, ?, ?)"
        );
        $stmt->execute([$product->name, $product->price, $product->description]);

        return (int)$this->db->lastInsertId();
    }

    public function getById(int $id): ?Product
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Product(
            (int)$row['id'],
            $row['name'],
            (float)$row['price'],
            $row['description']
        );
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM products");
        $products = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $products[] = new Product(
                (int)$row['id'],
                $row['name'],
                (float)$row['price'],
                $row['description']
            );
        }

        return $products;
    }
}