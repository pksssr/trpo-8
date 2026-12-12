<?php
declare(strict_types=1);

namespace App\Model;
final class Product
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly float $price,
        public readonly int $categoryId,
        public readonly int $stock
    ) {
        if ($id < 1 || trim($name) === '' || $price < 0 || $categoryId < 1 || $stock < 0) {
            throw new \InvalidArgumentException('Некорректные данные товара.');
        }
    }
    public function formattedPrice(): string { return number_format($this->price, 2, ',', ' ') . ' ₽'; }
    public function inStock(): bool { return $this->stock > 0; }
}
