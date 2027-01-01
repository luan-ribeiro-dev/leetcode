<?php
class Solution {

    /**
     * @param int[] $nums
     * @param int $val
     * @return int
     */
    function removeElement(array &$nums, int $val) {
        $not_equal_count = 0;

        for ($i = 0; $i < count($nums);) {
            if ($nums[$i] === $val) {
                array_splice($nums, $i, 1);
            } else {
                $i++;
                $not_equal_count++;
            }
        }

        return $not_equal_count;
    }
}