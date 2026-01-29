<?php

$name = "My name is Meddy";
$num = [1, 2, 3, 4, 5];
$counter = 0;
$sum = 0;

while ($counter <= 4){
    $sum += $num[$counter];
    $counter++;
}
echo $sum;


?>
