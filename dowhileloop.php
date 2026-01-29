<?php
$name = [1, 2, 3, 4, 5];
$counter = 0;
$sum = 0;
do {
    $sum += $name[$counter];
    $counter++;

} while ($counter <= 4);

echo $sum;