<?php
declare(strict_types=1);

namespace App\Repository;
use App\Model\Product;
use App\Model\Category;
final class ProductRepository
{
    private array $products = [];
    private array $categories = [];
    public function __construct(string $productsFile, string $categoriesFile)
    {
        foreach ($this->read($categoriesFile) as $row) { $item = new Category((int)$row['id'], (string)$row['name']); $this->categories[$item->id] = $item; }
        foreach ($this->read($productsFile) as $row) { $item = new Product((int)$row['id'], (string)$row['name'], (float)$row['price'], (int)$row['category_id'], (int)$row['stock']); $this->products[$item->id] = $item; }
    }
    private function read(string $file): array
    {
        if (!is_file($file)) { throw new \RuntimeException('Файл данных не найден: ' . basename($file)); }
        $rows = json_decode((string)file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
        if (!is_array($rows)) { throw new \RuntimeException('Ожидался JSON-массив.'); }
        return $rows;
    }
    /** @return Product[] */ public function all(): array { return array_values($this->products); }
    public function find(int $id): ?Product { return $this->products[$id] ?? null; }
    /** @return Category[] */ public function categories(): array { return array_values($this->categories); }
    public function categoryName(int $id): string { return $this->categories[$id]->name ?? 'Без категории'; }
    /** @return Product[] */ public function byCategory(int $categoryId): array
    { return array_values(array_filter($this->all(), static fn(Product $p): bool => $p->categoryId === $categoryId)); }
}
