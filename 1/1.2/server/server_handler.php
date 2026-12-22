<?php
require_once 'server.php';

$info = getServerInfo();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Server Info</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        pre { margin: 0; white-space: pre-wrap; }
    </style>
</head>
<body>
    <h2>Server Admin Information</h2>
    <table>
        <tr><th>Command / Info</th><th>Output</th></tr>
        <?php foreach ($info as $title => $output): ?>
            <tr>
                <td><strong><?= htmlspecialchars($title) ?></strong></td>
                <td><pre><?= htmlspecialchars($output) ?></pre></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>