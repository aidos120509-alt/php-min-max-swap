<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Поиск минимума и максимума в PHP-массиве</title>
</head>
<body>

<h1>Поиск и обмен минимального и максимального элементов</h1>

<?php
// Исходный массив
$array = [1, 0, 6, 9, 4, 5, 2, 3, 8, 7];

// Сохраняем исходный массив для вывода
$original_array = $array;

// Инициализация минимума, максимума и их индексов
$min = $array[0];
$max = $array[0];
$min_index = 0;
$max_index = 0;

// Поиск минимального и максимального элементов
foreach ($array as $key => $value) {
    if ($value < $min) {
        $min = $value;
        $min_index = $key;
    }

    if ($value > $max) {
        $max = $value;
        $max_index = $key;
    }
}

// Вывод найденных значений и индексов
echo "<h2>Результаты поиска</h2>";
echo "Минимальный элемент: $min, индекс: $min_index<br>";
echo "Максимальный элемент: $max, индекс: $max_index<br>";

// Обмен элементов местами по индексам
$temp = $array[$min_index];
$array[$min_index] = $array[$max_index];
$array[$max_index] = $temp;

// Вывод массивов до и после обмена
echo "<h2>Исходный массив</h2>";
echo "<pre>";
print_r($original_array);
echo "</pre>";

echo "<h2>Массив после обмена</h2>";
echo "<pre>";
print_r($array);
echo "</pre>";

// Дополнительная проверка на другом массиве
$test_array = [15, 70, 2, 45, 88, 12];

$test_min = $test_array[0];
$test_max = $test_array[0];
$test_min_index = 0;
$test_max_index = 0;

foreach ($test_array as $key => $value) {
    if ($value < $test_min) {
        $test_min = $value;
        $test_min_index = $key;
    }

    if ($value > $test_max) {
        $test_max = $value;
        $test_max_index = $key;
    }
}

$temp = $test_array[$test_min_index];
$test_array[$test_min_index] = $test_array[$test_max_index];
$test_array[$test_max_index] = $temp;

echo "<h2>Дополнительная проверка</h2>";
echo "Минимум: $test_min, индекс: $test_min_index<br>";
echo "Максимум: $test_max, индекс: $test_max_index<br>";
echo "Массив после обмена:<pre>";
print_r($test_array);
echo "</pre>";
?>

</body>
</html>
