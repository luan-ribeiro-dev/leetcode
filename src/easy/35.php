<?php
class Solution {

    /**
     * @param int[] $nums
     * @param int $target
     * @return int
     */
    function searchInsert(array $nums, int $target): int {
        for ($i = 0; $i < count($nums); $i++) {
            $number = $nums[$i];
            $next_number = isset($nums[$i + 1]) ? $nums[$i + 1] : null;
            if ($number === $target || $number > $target) return $i;
            if ($next_number === null || $next_number > $target) return $i + 1;
        }
        return 0;
    }
}