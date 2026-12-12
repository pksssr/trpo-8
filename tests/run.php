<?php
declare(strict_types=1);
require __DIR__.'/../autoload.php';
use App\Repository\ProductRepository;
$r=new ProductRepository(__DIR__.'/../data/products.json',__DIR__.'/../data/categories.json');
$cases=[];$h=fopen(__DIR__.'/../data/catalog_cases.csv','rb');$headers=fgetcsv($h,0,';');$headers[0]=preg_replace('/^\xEF\xBB\xBF/','',(string)$headers[0]);while(($row=fgetcsv($h,0,';'))!==false){$cases[]=array_combine($headers,$row);}fclose($h);
foreach($cases as $case){$items=$case['category']===''?$r->all():$r->byCategory((int)$case['category']);$ok=count($items)>=(int)$case['expected_min'];if(!$ok)throw new RuntimeException('Сценарий каталога не пройден: '.$case['case']);echo "[OK] {$case['case']}: ".count($items)." товаров\n";}
if($r->find(99999)!==null)throw new RuntimeException('Неизвестный ID должен возвращать null.');
try{new App\Model\Product(0,'',-1,0,-1);throw new RuntimeException('Конструктор принял некорректные данные.');}catch(InvalidArgumentException){echo "[OK] Проверка модели Product\n";}
