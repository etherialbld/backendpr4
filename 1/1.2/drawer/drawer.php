<?php
function draw(int $num): string {
    $shape = $num & 0x03;
    $color = ($num >> 2) & 0x07;
    $width = ($num >> 5) & 0x7F;
    $height = ($num >> 12) & 0x7F;

    $colorHex = match($color) {
        0 => '#df1212',
        1 => '#4cce82',
        2 => '#3535be', 
        3 => '#a52c93',
        default => '#000000'
    };

    $svg = "<svg width='300' height='300' xmlns='http://www.w3.org/2000/svg'>";
    $colorHex = match($color) {
        0 => '#df1212',
        1 => '#4cce82',
        2 => '#3535be', 
        3 => '#a52c93',
        default => '#000000'
    };

    $svg = "<svg width='300' height='300' xmlns='http://www.w3.org/2000/svg'>";
    switch($shape) {
        case 0:
            $svg .= "<circle cx='150' cy='150' r='" . min($width, $height)/2 . "' fill='$colorHex' />";
            break;
        case 1:
            $svg .= "<rect x='" . (150-$width/2) . "' y='" . (150-$height/2) . "' width='$width' height='$height' fill='$colorHex' />";
            break;
        case 2:
            $svg .= "<polygon points='150," . (150-$height/2) . " " . (150-$width/2) . "," . (150+$height/2) . " " . (150+$width/2) . "," . (150+$height/2) . "' fill='$colorHex' />";
            break;
    }
    $svg .= "</svg>";
    
    return $svg;
}
?>