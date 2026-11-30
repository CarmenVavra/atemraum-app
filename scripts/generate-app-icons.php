<?php

/**
 * Erzeugt die PWA-Icons unter /public/app-icons/ (niemals /icons – Apache-Alias!).
 * Aufruf: php scripts/generate-app-icons.php
 */
$dir = __DIR__.'/../public/app-icons';
if (! is_dir($dir)) {
    mkdir($dir, 0755, true);
}

function atemraumIcon(int $size, float $contentScale): GdImage
{
    $scale = 4; // Supersampling für weiche Kanten
    $s = $size * $scale;
    $img = imagecreatetruecolor($s, $s);
    $bg = imagecolorallocate($img, 0x22, 0x26, 0x29);
    $pri = imagecolorallocate($img, 0x86, 0xC2, 0x32);
    imagefill($img, 0, 0, $bg);

    $c = intdiv($s, 2);
    $outer = (int) ($s * 0.62 * $contentScale);
    $ring = (int) ($s * 0.075 * $contentScale);
    $dot = (int) ($s * 0.26 * $contentScale);

    imagefilledellipse($img, $c, $c, $outer, $outer, $pri);
    imagefilledellipse($img, $c, $c, $outer - 2 * $ring, $outer - 2 * $ring, $bg);
    imagefilledellipse($img, $c, $c, $dot, $dot, $pri);

    $out = imagecreatetruecolor($size, $size);
    imagecopyresampled($out, $img, 0, 0, 0, 0, $size, $size, $s, $s);
    imagedestroy($img);

    return $out;
}

foreach ([
    'icon-192.png' => [192, 1.0],
    'icon-512.png' => [512, 1.0],
    'icon-maskable-512.png' => [512, 0.8],
    'apple-touch-icon.png' => [180, 0.95],
    'favicon-32.png' => [32, 1.35],
] as $file => [$size, $scale]) {
    $img = atemraumIcon($size, $scale);
    imagepng($img, "$dir/$file");
    imagedestroy($img);
    echo "✓ app-icons/$file\n";
}

file_put_contents("$dir/favicon.svg", <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 36"><rect width="36" height="36" rx="8" fill="#222629"/><circle cx="18" cy="18" r="11" fill="none" stroke="#86C232" stroke-width="3"/><circle cx="18" cy="18" r="5" fill="#86C232"/></svg>
SVG);
echo "✓ app-icons/favicon.svg\n";
