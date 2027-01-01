<?php
class Solution {

    /**
     * @param ?int[] $nums
     * @return int
     */
    function removeDuplicates(array &$nums): int {
        $unique_numbers_count = 0;
        $hash_numbers_count = [];

        foreach ($nums as $index => $number) {
            if (!isset($hash_numbers_count[$number])) {
                $hash_numbers_count[$number] = 1;
                $unique_numbers_count++;
            } else {
                $hash_numbers_count[$number]++;
                
                if ($hash_numbers_count[$number] > 1) {
                    $nums[$index] = INF;
                }
            }
        }

        sort($nums);

        return $unique_numbers_count;
    }
}