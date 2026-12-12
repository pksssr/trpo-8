# Практическая работа №8 — PHP MVC интернет-магазин: модели и Repository

Продолжение каркаса магазина из работы 7: каталог использует `Product`, `Category` и `ProductRepository`. Репозиторий преобразует JSON в объекты; контроллер выполняет фильтрацию и сортировку до передачи данных в view. Исходные `products.json`, `categories.json`, `catalog_cases.csv` сохранены в `dataset/`; рабочие копии приложения — в `data/`.

## Запуск
PHP 8.1+: `php -S 127.0.0.1:8000 -t public public/router.php`, затем http://127.0.0.1:8000.

## Проверка
`php tests/run.php`; PHP lint: `find src public views -name '*.php' -print0 | xargs -0 -n1 php -l`.

## Маршруты и параметры
- `GET /` — главная.
- `GET /catalog` — весь каталог.
- `GET /catalog?category=1&sort=price` — категория и сортировка по цене.
- `GET /product/1` — карточка товара; неизвестный ID возвращает 404.
- Сортировка `sort=name` или `sort=price` сохраняется в query string.

`catalog_cases.csv`: `all` — не менее 20 позиций; `books` — не менее 4 позиций категории 1; `unknown` — пустая выборка для категории 99. Все три сценария выполняются тестом.

## Схема
`Router → CatalogController → ProductRepository → Product[] / Category[] → views/catalog.php`.

View только перебирает готовые объекты. Модель форматирует цену и сообщает об остатке; ProductRepository владеет чтением JSON. В README зафиксировано продолжение работы 7 в отдельном репозитории `trpo-8`.
