<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Функция для поиска отрицательных чисел в массиве,
 вывода массива на страницу с изменением цвета
  отрицательных чисел на красный.
</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="master.css">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-6 offset-3 mt-3 p-3 border rounded shadow-sm">
                <h1>Функция</h1>
    

    <?php

/**
 * Функция для поиска отрицательных чисел в массиве,
 * вывода массива на страницу с изменением цвета
 * отрицательных чисел на красный.
 *
 * @param array $array Исходный массив.
 * @return bool Возвращает true в случае успеха, false при ошибке.
 */
function processAndDisplayArray(array $array): bool
{
    try {
        // Проверяем, что входные данные действительно массив.
        if (!is_array($array)) {
            throw new InvalidArgumentException("Входной параметр должен быть массивом.");
        }

        echo "<table border='1'>";
        echo "<tr><th>Индекс</th><th>Значение</th></tr>";

        foreach ($array as $index => $value) {
            echo "<tr><td>" . htmlspecialchars($index) . "</td><td>";

            // Если значение - число и отрицательное, меняем цвет.
            if (is_numeric($value) && $value < 0) {
                echo "<span style='color: red;'>" . htmlspecialchars($value) . "</span>";
            } else {
                echo htmlspecialchars($value);
            }

            echo "</td></tr>";
        }

        echo "</table>";

        return true;

    } catch (InvalidArgumentException $e) {
        error_log("Ошибка в функции processAndDisplayArray: " . $e->getMessage()); // Логируем ошибку
        return false;
    } catch (Exception $e) {
       error_log("Непредвиденная ошибка в функции processAndDisplayArray: " . $e->getMessage());
       return false;
    }
}

// Пример использования:
$myArray = [1, -2, 3, -4, 5, 0,  -6.5, "hello", 7];

if (processAndDisplayArray($myArray)) {
    echo "<p>Функция выполнена успешно.</p>";
} else {
    echo "<p>Произошла ошибка при выполнении функции.</p>";
}

// // // Пример с неверным входным параметром:
// if (processAndDisplayArray("not an array")) {
//     echo "<p>Функция выполнена успешно.</p>"; // Этот код не выполнится, если передана строка
//  } else {
//     echo "<p>Произошла ошибка при выполнении функции (ожидаемо).</p>";
//  }


?>
    
  



</body>
</html>


