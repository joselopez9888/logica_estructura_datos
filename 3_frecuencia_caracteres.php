<?php
function characterFrequency($string) {
    $frequency = [];
    $length = strlen($string);

    for ($i = 0; $i < $length; $i++) {
        $char = $string[$i];
        if (isset($frequency[$char])) {
            $frequency[$char]++;
        } else {
            $frequency[$char] = 1;
        }
    }

    return $frequency;
}


echo "Frecuencia de caracteres:\n";
print_r(characterFrequency($text));
?>
