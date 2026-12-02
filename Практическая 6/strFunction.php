<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Практическая строковые функции</h1>
    <h2>Задача 1 - вывести символы внутри скобок</h2>
<?php
$str = "У меня есть (мама)";
$start = mb_strpos($str, "("); //ищет под каким номером находится символ
$end =  mb_strpos($str, ")");
$inside = mb_substr($str, $start + 1, $end - $start - 1); //вырезает часть строки и возвращает подстроку
echo $inside;
?>


<h2>Задача 2 - подсчитать кол-во слов</h2>
<?php
$str = "я тебя могну.";
$clean_str = trim($str, "."); //убирает указанный символ
$words = explode(" ", $clean_str); //разбивает строку на массив по заданному разделителю
$count = count($words); //счит кол-во элементов в массиве
echo $count;
?>

<h2>Задание 3</h2>
<?php 
$str = "arbuz, age, melon, strawberrie, site";
$strlower = strtolower($str);
$strmas = explode(", ", $strlower);

$count;
echo "$count - колво слов начинающихся с одного символа"
?>
<h2>Задача 5 - подсчет букв r,k,t</h2>
<?php
$str = "cat raccon brick";
$lower_str = strtolower($str); 
$count_r = substr_count($lower_str, "r");
$count_k = substr_count($lower_str, "k");
$count_t = substr_count($lower_str, "t");
echo "Букв r: " . $count_r . "<br>";
echo "Букв k: " . $count_k . "<br>";
echo "Букв t: " . $count_t . "<br>";
$total = $count_r + $count_k + $count_t;
echo "Всего букв r, k, t: " . $total;
?>
</body>
</html>