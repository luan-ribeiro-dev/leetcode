<?php
class Solution {

    /**
     * @param string $haystack
     * @param string $needle
     * @return int
     */
    function strStr(string $haystack, string $needle): int {
        $result = strpos($haystack, $needle);
        return $result !== false ? $result : -1;
    }
}