<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ФСлучайные Div</title>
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
                <title>Рекурсивные div</title>
                <div style="position: absolute; width: 70px; height: 70px; top: 120px; left: 50px; background-color:brown;"></div>
                <div style="position: absolute; width: 20px; height: 20px; top: 45px; left: 65px; background-color:blue;"></div>
                <div style="position: absolute; width: 20px; height: 20px; top: 80px; left: 100px; background-color:aqua;"></div>
                <div style="position: absolute; width: 20px; height: 20px; top: 36px; left: 10px; background-color:blue;"></div>
                <div style="position: absolute; width: 20px; height: 20px; top: 65px; left: 64px; background-color:chartreuse;"></div>
                <div style="position: absolute; width: 56px; height: 56px; top: 14px; left: 130px; background-color:blue;"></div>
                <div style="position: absolute; width: 20px; height: 20px; top: 99px; left: 89px; background-color:darkred;"></div>
                <div style="position: absolute; width: 30px; height: 30px; top: 150px; left: 73px; background-color:blueviolet;"></div>
                <div style="position: absolute; width: 20px; height: 20px; top: 47px; left: 94px; background-color:gold;"></div>
                <div style="position: absolute; width: 20px; height: 20px; top: 88px; left: 110px; background-color:darkgreen;"></div>
<style>
  body {
    position: relative; /* Для абсолютных координат внутри body */
    height: 600px;
    margin: 0;
  }
</style>



<?php
// Функция для генерации случайных координат и вывода div
function generateDivs($count) {
    if ($count <= 0) {
        return; // Базовый случай: остановка рекурсии
    }

    // Генерируем случайные координаты
    $left = rand(0, 500);
    $top = rand(0, 500);

    // Выводим div с абсолютным позиционированием
    echo "<div style='position:absolute; left: {$left}px; top: {$top}px; width:50px; height:50px; background-color:lightblue; border:1px solid #000;'></div>";

    // Рекурсивный вызов для следующего div
    generateDivs($count - 1);
}
?>

<?php
// Вызов функции для генерации 10 div
generateDivs(10);
?>
</body>
</html>
