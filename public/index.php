<?php
declare(strict_types=1);
require __DIR__ . '/../autoload.php';
use App\Core\Router;
use App\Repository\ProductRepository;
use App\Controller\CatalogController;
$repository = new ProductRepository(__DIR__.'/../data/products.json', __DIR__.'/../data/categories.json');
$controller = new CatalogController($repository);
$router = new Router();
$router->get('#^/$#', static fn() => render('home'));
$router->get('#^/catalog$#', [$controller,'index']);
$router->get('#^/product/(\\d+)$#', [$controller,'show']);
$path = rtrim((string)parse_url($_SERVER['REQUEST_URI'] ?? '/',PHP_URL_PATH),'/') ?: '/';
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET',$path);
