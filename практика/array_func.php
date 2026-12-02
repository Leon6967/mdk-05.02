<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Функции для массивов</h1>
    <h2>Слияние массивов - array_merge</h2>
    <?php 
    $nums = [12, 2, 43, 65, 67];
    $nums2 = [6,72,49,76654,5, 67];
    $res = array_merge($nums, $nums2);
    foreach($res as $number){
        echo "$number <br>";
    }
    ?>
    <h2>Замена ключей и значений местами - array_flip</h2>
    <?php 
    var_dump(array_flip($res))
    ?>
    <h2>поиск элемента - array_search</h2>
    <?php 
    
    ?>
</body>
</html>