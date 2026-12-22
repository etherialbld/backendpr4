<?php
function quickSort(array $arr): array {
    if (count($arr) <= 1) return $arr;
    
    $pivot = $arr[intval(count($arr) / 2)];
    $left = $middle = $right = [];
    
    foreach ($arr as $item) {
        if ($item < $pivot) $left[] = $item;
        elseif ($item > $pivot) $right[] = $item;
        else $middle[] = $item;
    }
    
    return array_merge(quickSort($left), $middle, quickSort($right));
}
?>