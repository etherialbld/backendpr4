<?php
require_once "drawer.php";

$num = (int)$_GET['num'];
if (!isset($_GET['num']) || !is_numeric($_GET['num'])) {
    die("Error: Please provide a valid integer parameter 'num'. Example: red circle: ?num=206400");
}
$svg = draw($num)
?>

<!DOCTYPE html>
<html>
<head><title>Drawer</title></head>
<body>
    <h1>SVG Drawer</h1>
    <p>
        red circle: 206400
        green rectangle: 330885
        blue triangle: 247690
    </p>
    <?= $svg ?>
</body>
</html>