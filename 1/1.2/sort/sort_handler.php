<?php
require_once 'sort.php';

if (!isset($_GET['data']) || empty($_GET['data'])) {
    die("Error: No data provided. Example: ?data=5,2,9,1,5,6");
}

$rawData = $_GET['data'];
$array = array_map('trim', explode(',', $rawData));

foreach ($array as $val) {
    if (!is_numeric($val)) {
        die("Error: All elements must be numbers. Invalid value found: '$val'");
    }
}

$numericArray = array_map(fn($v) => $v + 0, $array);
$sortedArray = quickSort($numericArray);
?>
<!DOCTYPE html>
<html>
<head><title>Sort</title></head>
<body>
    <h2>Quick Sort</h2>
    <p><strong>Original:</strong> <?= $rawData ?></p>
    <p><strong>Sorted:</strong> <?= implode(', ', $sortedArray) ?></p>
</body>
</html>