<?php

$strings = ["Hello", "World", "PHP", "Programming"];

foreach ($strings as $str) {
    // Count vowels (case-insensitive)
    $vowelCount = preg_match_all('/[aeiouAEIOU]/', $str);

    // Reverse the string
    $reversed = strrev($str);

    // Output
    echo "Original String: $str, Vowel Count: $vowelCount, Reversed String: $reversed\n\n";
}
?>
