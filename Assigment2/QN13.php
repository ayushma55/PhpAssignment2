<!-- Write a PHP program that reads 10 numbers and stops input when a negative number is entered. -->

<?php
$numbers = [3, 7, 5, -2, 9, 10]; // Example input
$i = 0;

while ($i < count($numbers)) {
    if ($numbers[$i] < 0) {
        echo "Negative number entered. Stopping input.";
        break;
    }
    echo $numbers[$i] . " ";
    $i++;
}
?>
