<?php
class Solution {

    /**
     * @param string[] $strs
     * @return string
     */
    function longestCommonPrefix(array $strs): string {
        if (!count($strs)) return "";

        $prefix = array_first($strs);
        foreach($strs as $string) {
            $new_prefix = "";
            for ($i = 0, $min_comparison = min(strlen($string), strlen($prefix)); $i < $min_comparison; $i++) {
                $string_char = $string[$i];
                $prefix_char = $prefix[$i];
                if ($string_char === $prefix_char) {
                    $new_prefix .= $prefix_char;
                } else {
                    break;
                }
            }
            $prefix = $new_prefix;
        }

        return $prefix;
    }
}