<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>функция корзина</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-8 offset-3 mt-3 p-3 border rounded shadow-sm">
                <h1>функция корзина</h1>

        <div class="product">
            <img src="img/микроволновка.jpeg">
            <h3>Микроволновка</h3> 
            <p>Count: 5 totalPrice 576 $</p>
        </div>

        <div class="product">
            <img src="img/пылесос.jpeg">
            <h3>Пылесос</h3> 
            <p>Count: 2 totalPrice 341 $</p>
        </div>

        <div class="product">
            <img src="img/стиральная машинка.jpg">
            <h3>Стиральная машинка</h3> 
            <p>Count: 3 totalPrice 890 $</p>
        </div>

      <style>

        .product {
            float: left;
            border: 3px solid green;
        }
        .product>img {
            height: 180px;
        }
        .product.button {
            background-color: green;
            color: white;
            width: 160px;
            height: 30px;
            margin: 20px;
        }
      </style>          

<?php

/**
 *  Функция для обработки корзины товаров.
 *
 * @param array $cartItems Массив ID продуктов в корзине.
 * @param array $products Массив всех доступных продуктов (id, name, image, price).
 *
 * @return array Массив продуктов в корзине с информацией о количестве и общей цене.
 */
function processCart(array $cartItems, array $products): array
{
    // 1. Подсчет количества каждого товара в корзине
    $productCounts = array_count_values($cartItems);

    // 2. Формирование массива продуктов для возврата
    $result = [];

    foreach ($productCounts as $productId => $count) {
        // Поиск информации о продукте по ID
        $product = findProductById($productId, $products);

        if ($product) {
            $totalPrice = $product['price'] * $count;

            $result[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'image' => $product['image'],
                'count' => $count,
                'total_price' => $totalPrice,
            ];
        }
    }

    return $result;
}

/**
 * Функция поиска информации о продукте по его ID
 *
 * @param int $productId ID продукта
 * @param array $products Массив всех доступных продуктов
 * @return array|null Информацию о продукте или null, если продукт не найден
 */
function findProductById(int $productId, array $products): ?array
{
    foreach ($products as $product) {
        if ($product['id'] === $productId) {
            return $product;
        }
    }

    return null;
}

// Пример использования
// Доступные продукты (база данных или из другого источника)
$availableProducts = [
    ['id' => 1, 'name' => 'Микровлновка', 'image' => 'img/микроволновка.jpeg', 'price' => 70],
    ['id' => 2, 'name' => 'Пылесос', 'image' => 'img/пылесос.jpeg', 'price' => 40],
    ['id' => 3, 'name' => 'Стиральная машинка', 'image' => 'img/стиральная машинка.jpg', 'price' => 90],
];

// Товары в корзине пользователя (например, из сессии или базы данных)
$cart = [1, 2, 1, 3, 2, 1]; // Product IDs

$processedCart = processCart($cart, $availableProducts);

// Вывод отформатированного результата
echo "<h2>Корзина товаров:</h2>";
echo "<ul>";
foreach ($processedCart as $item) {
    echo "<li>";
    echo "<img src='" . $item['image'] . "' alt='" . $item['name'] . "' width='50'>";
    echo "<strong>" . $item['name'] . "</strong>";
    echo " - Количество: " . $item['count'];
    echo " - Общая цена: $" . $item['total_price'];
    echo "</li>";
}
echo "</ul>";

?>

    
        </body>
</html>