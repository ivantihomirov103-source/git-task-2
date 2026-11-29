<?php
$arr = [1, 2, 3, 4, 5];
$n = count($arr);
$last = $arr[$n - 1];
for ($i = $n - 1; $i > 0; $i--) {
    $arr[$i] = $arr[$i - 1];
}
$arr[0] = $last;

print_r($arr);