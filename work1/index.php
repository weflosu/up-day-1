<?php
//Пример 1
$name = "Ева";
$age  = 22;
$avg  = 4.7;
$isStudent = true;
$tech = 'ЧРТ';

echo "\nПример 1\n";
echo "Меня зовут " . $name . "\n";
echo "Мне $age лет" . "\n";
echo 'Средний балл: ' . $avg . "\n";
echo 'Учебное заведение ' . $tech . "\n";


//Пример 2
$price = 250;
$count = 7;

$total     = $price * $count;
$discount  = $total * 0.10;
$toPay     = $total - $discount;

echo "\nПример 2\n";
echo "Сумма: $total руб.\n";
echo "Скидка: $discount руб.\n";
echo "К оплате: $toPay руб.\n";
echo "Остаток от деления 7 на 3: " . (7 % 3) . "\n";


//Пример 3
$points = 78;
if ($points >= 95) {
    $grade = "5 (отлично)";
} elseif ($points >= 75) {
    $grade = "4 (хорошо)";
} elseif ($points >= 45) {
    $grade = "3 (удовлетворительно)";
} else {
    $grade = "2 (неудовлетворительно)";
}
echo "\nПример 3\n";
echo "Баллы: $points. Оценка: $grade";


//Пример 4
echo "\nПример 4\n";
$n = 7;
for ($i = 1; $i <= 10; $i++) {
    $res = $n * $i;
    echo "$n × $i = $res\n";
}

//Пример 5
$sum = 0;
$i = 1;
while ($i <= 100) {
    $sum += $i;
    $i++;
}
echo "\nПример 5\n";
echo "Сумма чисел от 1 до 100: $sum";