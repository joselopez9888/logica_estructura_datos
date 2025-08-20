<?php
function reverseList($array) {
    return array_reverse($array);
}

// Example usage
$numbers = [1, 2, 3, 4, 5];
$reversed = reverseList($numbers);
echo "lista invertida: \n";
print_r($reversed);
?>
