<?php

declare(strict_types=1);

$w = 1200;
$h = 630;
$im = imagecreatetruecolor($w, $h);

$amber = imagecolorallocate($im, 217, 119, 6);
$white = imagecolorallocate($im, 255, 255, 255);
$muted = imagecolorallocate($im, 203, 213, 225);

for ($y = 0; $y < $h; $y++) {
    $t = $y / $h;
    $r = (int) (15 + (30 - 15) * $t);
    $g = (int) (23 + (41 - 23) * $t);
    $b = (int) (42 + (59 - 42) * $t);
    $c = imagecolorallocate($im, $r, $g, $b);
    imageline($im, 0, $y, $w, $y, $c);
}

imagefilledrectangle($im, 0, 0, $w, 8, $amber);

$amberSoft = imagecolorallocatealpha($im, 217, 119, 6, 100);
imagefilledellipse($im, 1050, 480, 420, 420, $amberSoft);

$font = 'C:/Windows/Fonts/arialbd.ttf';
$fontReg = 'C:/Windows/Fonts/arial.ttf';
if (! is_file($font)) {
    $font = 'C:/Windows/Fonts/segoeuib.ttf';
}
if (! is_file($fontReg)) {
    $fontReg = 'C:/Windows/Fonts/segoeui.ttf';
}

imagettftext($im, 64, 0, 80, 250, $white, $font, 'Tellglass');
imagettftext($im, 28, 0, 80, 330, $amber, $fontReg, 'Anti-Phishing Research Initiative');
imagettftext($im, 22, 0, 80, 420, $muted, $fontReg, 'Open-source phishing & smishing dataset');
imagettftext($im, 22, 0, 80, 460, $muted, $fontReg, 'for AI detection models');
imagettftext($im, 20, 0, 80, 560, $amber, $fontReg, 'tellglass.org');

$out = dirname(__DIR__) . '/public/og-image.png';
imagepng($im, $out);

echo 'wrote ' . $out . ' size=' . filesize($out) . PHP_EOL;
