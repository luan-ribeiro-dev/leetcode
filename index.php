<?php
require_once "./vendor/autoload.php";
require_once "1.php";

$solution = new Solution();
// $result = $solution->twoSum([2, 7, 11, 15], 9);
// $result = $solution->twoSum([3, 2, 4], 6);
// $result = $solution->twoSum([3, 3], 6);
$result = $solution->twoSum([5, 6, 1, 1, 4, 4, 9], 10);
dd($result);