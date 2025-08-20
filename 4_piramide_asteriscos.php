<?php
function printPyramid($rows) {
    for ($i = 1; $i <= $rows; $i++) {
        // Print spaces
        for ($j = 1; $j <= $rows - $i; $j++) {
            echo " ";
        }
        // Print asterisks
        for ($k = 1; $k <= (2 * $i - 1); $k++) {
            echo "*";
        }
        echo "\n";
    }
}

// Example usage
echo "Piramide de asterisco:\n";
printPyramid(5);
?>
