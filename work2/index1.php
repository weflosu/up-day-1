<?php
$login = "sukacheva";

//Первые 3 буквы логина в верхнем регистре
$first3 = mb_strtoupper(mb_substr($login, 0, 3));

// Случайное число от 100 до 999
$randomN = rand(100, 999);

// Случайный спецсимвол
$symbols = ["!", "#", "$", "%"];
$randomSymbol = $symbols[rand(0, count($symbols) - 1)];

// Собираем пароль
$password = $first3 . $randomN . $randomSymbol;

echo "Исходный пароль: $password" . "<br>" ;
echo "Длина пароля: " . mb_strlen($password) . " символов" . "<br>";

// Если длина пароля меньше 8 символов, дополните его справа символами "!" до длины 8
if (mb_strlen($password) < 8) {
    $missing = 8 - mb_strlen($password);
    $password = $password . str_repeat("!", $missing);
    echo "Пароль был дополнен до 8 символов." . "<br>";
}

// Маскировка (первые 2 символа видны, остальные *)
$masked = mb_substr($password, 0, 2) . str_repeat("*", mb_strlen($password) - 2);

echo "Итоговый пароль: $password" . "<br>";
echo "Замаскированный вид: $masked" . "<br>";
