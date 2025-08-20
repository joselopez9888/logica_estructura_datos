<?php
function sumEvenNumbers($array) {
    $sum = 0;
    foreach ($array as $number) {
        if ($number % 2 === 0) {
            $sum += $number;
        }
    }
    return $sum;
}

// Example usage
$numbers = [1, 2, 3, 4, 5, 6];
echo "Suma de los pares " . sumEvenNumbers($numbers);
?>
