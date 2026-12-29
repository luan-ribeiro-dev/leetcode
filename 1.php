<?php
class Solution {

    /**
     * @param int[] $nums
     * @param int $target
     * @return int[]
     */
    function twoSum($nums, $target) {
        $indexes = [];
        $hash = [];

        foreach ($nums as $index => $num) {
            $targetNumber = $target - $num;
            if (isset($hash[$num])) {
                $indexes = array_merge($hash[$num], [$index], $indexes);
            }

            $hash[$targetNumber][] = $index;
        }

        return array_values(array_unique($indexes));
    }
}