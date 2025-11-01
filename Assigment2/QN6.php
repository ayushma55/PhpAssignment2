<!-- Write a PHP program using while loop to find the sum of first 10 natural numbers. -->

<?php

$sum = 0;
$i = 1;

while ($i <= 10) {
    $sum += $i;
    $i++;
}
echo "Sum of first 10 natural numbers = $sum";

?>
