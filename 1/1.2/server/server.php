<?php
function getServerInfo(): array {
    $commands = [
        'Current User (whoami)' => 'whoami',
        'User ID (id)' => 'id',
        'Disk Space (df)' => 'df -h /',
        'Current Directory (pwd)' => 'pwd',
        'Files in Web Root (ls)' => 'ls /var/www/html'
    ];

    $results = [];
    foreach ($commands as $title => $cmd) {
        $output = shell_exec($cmd . ' 2>&1'); 
        $results[$title] = $output ?: 'Command failed or no output';
    }
    
    return $results;
}
?>