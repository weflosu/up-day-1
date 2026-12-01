<?php
$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";
$names = [];
$prices = [];
foreach (explode(",", $data) as $item) {
    $parts = explode(":", trim($item)); //trim - убираем пробелы
    $names[] = trim($parts[0]);
    $prices[] = (int)trim($parts[1]); //Запись (int) превращает строку в число, чтобы цены корректно складывались
}

$totalSum = array_sum($prices);
$maxPrice = max($prices);
$minPrice = min($prices);
$avgPrice = round($totalSum / count($prices));

function formatPrice($p) {
    return $p . " руб.";
}

// В одной строке по алфавиту
sort($names);
echo "Список товаров (по алфавиту): " . implode(", ", $names) . "<br>";

echo "Общая сумма: " . formatPrice($totalSum) . "<br>";
echo "Самый дорогой товар: " . formatPrice($maxPrice) . "<br>";
echo "Самый дешёвый товар: " . formatPrice($minPrice) . "<br>";
echo "Средняя цена: " . formatPrice($avgPrice) . "<br>";


?>