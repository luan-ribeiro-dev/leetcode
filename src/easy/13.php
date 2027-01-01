<?php
class Solution {

    /**
     * I = 1;
     * V = 5;
     * X = 10;
     * L = 50;
     * C = 100;
     * D = 500;
     * M = 1000;
     * @param string $s
     * @return integer
     */
    function romanToInt(string $s) {
        $roman_table = [
            "M" => 1000,
            "CM" => 900,
            "D" => 500,
            "CD" => 400,
            "C" => 100,
            "XC" => 90,
            "L" => 50,
            "XL" => 40,
            "X" => 10,
            "IX" => 9,
            "V" => 5,
            "IV" => 4,
            "I" => 1,
        ];

        $index = 0;
        $decimal_value = 0;
        $string_length = strlen($s);
        while ($index < $string_length) {
            $two_romans = $string_length - $index >= 2 ? substr($s, $index, 2) : "";
            $one_roman = $s[$index];
            if (isset($roman_table[$two_romans])) {
                $decimal_value += $roman_table[$two_romans];
                $index += 2;
            } else if (isset($roman_table[$one_roman])) {
                $decimal_value += $roman_table[$one_roman];
                $index++;
            }
        }

        return $decimal_value;
    }
}