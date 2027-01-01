<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "./vendor/autoload.php";
require_once "./src/easy/35.php";

$solution = new Solution();
$result = $solution->searchInsert([1,3,5,6], 0);
dd($result);