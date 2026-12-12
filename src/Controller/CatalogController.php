<?php
declare(strict_types=1);

namespace App\Controller;
use App\Repository\ProductRepository;
final class CatalogController
{
    public function __construct(private ProductRepository $products) {}
    public function index(): void
    {
        $category = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: null;
        $sort = (string)($_GET['sort'] ?? 'name');
        $items = $category ? $this->products->byCategory($category) : $this->products->all();
        if ($sort === 'price') { usort($items, static fn($a,$b) => $a->price <=> $b->price); }
        else { usort($items, static fn($a,$b) => strnatcasecmp($a->name,$b->name)); }
        render('catalog', ['products'=>$items,'categories'=>$this->products->categories(),'selectedCategory'=>$category,'sort'=>$sort,'repository'=>$this->products]);
    }
    public function show(string $id): void
    {
        $product = $this->products->find((int)$id);
        if (!$product) { http_response_code(404); render('404',['path'=>'/product/'.$id]); return; }
        render('product',['product'=>$product,'categoryName'=>$this->products->categoryName($product->categoryId)]);
    }
}
