<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Информация о продукте</title>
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
            <div class="col-6 offset-3 mt-3 p-3 border rounded shadow-sm">
                <h1>Информация о продукте</h1>
                
<?php

/**
 * Выводит информацию о продукте в формате HTML.
 *
 * @param string $name  Название продукта.
 * @param string $image  URL изображения продукта.
 * @param float  $price Цена продукта.
 *
 * @return string HTML разметка с информацией о продукте.
 */
function displayProduct(string $name, string $image, float $price): string
{
    // Экранируем данные, чтобы предотвратить XSS
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $image = htmlspecialchars($image, ENT_QUOTES, 'UTF-8');
    $price = htmlspecialchars($price, ENT_QUOTES, 'UTF-8');

    $html = <<<HTML
<div class="product">
    <img src="$image" alt="$name" width="200">  
    <h3>$name</h3>
    <p>Цена: $price</p>
    <button>Купить</button>
</div>
HTML;

    return $html;
}

// Пример использования:
$productName = "Пылесос моющий";
$productImage = "https://img.freepik.com/premium-vector/vacuum-cleaner-household-appliances_202271-2423.jpg?semt=ais_hybrid&w=740&q=80"; // Замените на реальный URL
$productPrice = 405.99;

echo displayProduct($productName, $productImage, $productPrice);



{
   
//     $html = <<<HTML
// <div class="product">
//     <img src="$image" alt="$name">
//     <h3>$name</h3>
//     <p>Цена: $price</p>
//     <form method="post" action="cart.php">  <!-- Отправляем данные в cart.php -->
//         <input type="hidden" name="product_name" value="$name">
//         <input type="hidden" name="product_price" value="$price">
//         <button type="submit">Купить</button>
//     </form>
// </div>
// HTML;

    // return $html;
}

//cart.php  

//  session_start(); //  Обязательно начинаем сессию!

// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $productName = $_POST["product_name"];
//     $productPrice = $_POST["product_price"];

   

//     if (!isset($_SESSION['cart'])) {
//         $_SESSION['cart'] = [];
//     }

//     $_SESSION['cart'][] = [
//         'name' => $productName,
//         'price' => $productPrice
//     ];

//     echo "Товар '$productName' добавлен в корзину.";
// } else {
//     echo "Ошибка: Некорректный запрос.";
// }
?>






    </body>
</html>