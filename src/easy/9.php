<?php
class Solution {

    /**
     * @param int $x
     * @return bool
     */
    function isPalindrome(int $x) {
        if ($x < 0) return false;

        $numbers_array = [];
        $div_value = $x;
        while ($div_value > 0) {
            array_unshift($numbers_array, $div_value % 10);
            $div_value = intdiv($div_value, 10);
        }

        $reversed_number = 0;
        foreach ($numbers_array as $index => $number) {
            $reversed_number += pow(10, $index) * $number;
        }

        return $reversed_number === $x;
    }
}