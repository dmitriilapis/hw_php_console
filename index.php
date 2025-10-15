<?php

echo "Введите первое число: ";
$num1_str = trim(fgets(STDIN));

echo "Введите второе число: ";
$num2_str = trim(fgets(STDIN));

if (!ctype_digit($num1_str) || !ctype_digit($num2_str)) {
    fwrite(STDERR, "Введите, пожалуйста, число\n");
    exit(1);
}

$num1 = (int)$num1_str;
$num2 = (int)$num2_str;

if ($num2 === 0) {
    fwrite(STDERR, "Делить на 0 нельзя\n");
    exit(1);
}

$result = $num1 / $num2;
fwrite(STDOUT, "Результат: " . $result . "\n");
