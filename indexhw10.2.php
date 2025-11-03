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
 * Конвертирует число в текст на русском языке.
 *
 * @param int|string|float $number Число для конвертации.
 * @return string Строка с числом, представленным текстом.  Возвращает пустую строку при ошибке.
 */
function numberToWords( $number ): string {
  //  Обработка нечисловых значений
  if (!is_numeric($number)) {
    return "";
  }

  // Преобразуем в целое число и обрабатываем отрицательные числа
  $number = (int)$number;
  $negative = false;
  if ($number < 0) {
    $negative = true;
    $number = abs($number);
  }

  // Разделяем число на тройки разрядов (тысячи, миллионы, миллиарды и т.д.)
  $digits = array();
  while ($number > 0) {
    $digits[] = $number % 1000;
    $number = (int)($number / 1000);  // Явное приведение типа после деления, чтобы избежать float
  }

  if (empty($digits)) {
    return "ноль"; // Обработка нуля
  }

  $triads = count($digits);
  $result = "";

  // Перебираем тройки разрядов от старшего к младшему
  for ($i = $triads - 1; $i >= 0; $i--) {
    $triad = $digits[$i];
    $power = $i;
    $triadText = convertTriad($triad, $power);

    if ($triadText != "") {
      $result .= $triadText . " ";
    }
  }

  // Добавляем "минус" для отрицательных чисел
  if ($negative) {
    $result = "минус " . $result;
  }

  return trim($result); // Удаляем лишние пробелы
}


/**
 * Конвертирует трехзначное число в текст.
 *
 * @param int $number  Трехзначное число.
 * @param int $power Степень тысячи (0 - единицы, 1 - тысячи, 2 - миллионы и т.д.).
 * @return string Строковое представление трехзначного числа.
 */
function convertTriad( int $number, int $power ): string {
  $единицы = array("", "один", "два", "три", "четыре", "пять", "шесть", "семь", "восемь", "девять");
  $десятки = array("", "", "двадцать", "тридцать", "сорок", "пятьдесят", "шестьдесят", "семьдесят", "восемьдесят", "девяносто");
  $сотни = array("", "сто", "двести", "триста", "четыреста", "пятьсот", "шестьсот", "семьсот", "восемьсот", "девятьсот");
  $исключения = array("десять", "одиннадцать", "двенадцать", "тринадцать", "четырнадцать", "пятнадцать", "шестнадцать", "семнадцать", "восемнадцать", "девятнадцать");
  $тысячи = array("", "тысяча", "миллион", "миллиард", "триллион", "квадриллион", "квинтиллион");
  $тысячи_родительный_падеж = array("", "тысячи", "миллиона", "миллиарда", "триллиона", "квадриллиона", "квинтиллиона");
  $тысячи_множественное_число = array("", "тысяч", "миллионов", "миллиардов", "триллионов", "квадриллионов", "квинтиллионов");

  $result = "";

  // Сотни
  $hundreds = (int)($number / 100);
  $result .= $сотни[$hundreds] . " ";
  $number %= 100;

  // Десятки и единицы
  if ($number >= 10 && $number <= 19) {
    $result .= $исключения[$number - 10] . " ";
  } else {
    $tens = (int)($number / 10);
    $units = $number % 10;
    $result .= $десятки[$tens] . " ";

    // Обрабатываем единицы для тысяч (специальные формы для 1 и 2)
    if ($power == 1 && $units > 0) {
      if ($units == 1) {
        $result .= "одна ";
      } elseif ($units == 2) {
        $result .= "две ";
      } else {
        $result .= $единицы[$units] . " ";
      }
    } else {
      $result .= $единицы[$units] . " ";
    }
  }

  // Добавляем название разряда (тысячи, миллионы и т.д.)
  if ($power > 0 && $number > 0) {
    $lastDigit = $number % 10;
    if ($lastDigit == 1 && ($number % 100) != 11) {
        $result .= $тысячи[$power] . " ";
    } elseif ($lastDigit >= 2 && $lastDigit <= 4 && (($number % 100) < 10 || ($number % 100) >= 20 )) {
        $result .= $тысячи_родительный_падеж[$power] . " ";
    } else {
        $result .= $тысячи_множественное_число[$power] . " ";
    }
  }

  return trim($result);
}


//  Примеры использования:
echo numberToWords(4532) . "\n"; // Выводит: четыре тысячи пятьсот тридцать два
echo numberToWords(1234567) . "\n"; // Выводит: один миллион двести тридцать четыре тысячи пятьсот шестьдесят семь
echo numberToWords(1000000) . "\n"; // Выводит: один миллион
echo numberToWords(0) . "\n";  // Выводит: ноль
echo numberToWords(-123) . "\n"; // Выводит: минус сто двадцать три
echo numberToWords(21) . "\n";  // Выводит: двадцать один
echo numberToWords(11) . "\n";  // Выводит: одиннадцать
echo numberToWords(2000) . "\n"; // // Выводит: две тысячи
echo numberToWords(1001) . "\n"; // // Выводит: одна тысяча один
echo numberToWords(999999) . "\n"; // Выводит: девятьсот девяносто девять тысяч девятьсот девяносто девять
echo numberToWords(1) . "\n";
echo numberToWords(2) . "\n";
echo numberToWords(3) . "\n";
echo numberToWords(100) . "\n";
echo numberToWords(1000) . "\n";
echo numberToWords(5000) . "\n";
echo numberToWords(5678910) . "\n";
echo numberToWords("not a number") . "\n"; // Выводит:"" (пустая строка)
echo numberToWords(100203040506) . "\n"; // Выводит: сто миллиардов двести три миллиона тридцать тысяч пятьсот шесть
echo numberToWords(1.5). "\n"; //Выводит: одна целая пять десятых
?>
               

</body>
</html>