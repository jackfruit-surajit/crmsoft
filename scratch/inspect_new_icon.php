<?php
$src = 'C:/Users/user/.gemini/antigravity/brain/ded3f4a4-3a90-4235-b867-9623f9c333ee/.user_uploaded/media_1793449439521_6ce2053a.jpg';
$sz = getimagesize($src);
echo "Dimensions: " . $sz[0] . "x" . $sz[1] . " (" . $sz['mime'] . ")\n";

$img = imagecreatefromjpeg($src);
$w = imagesx($img);
$h = imagesy($img);

// Check corners background color
$c1 = imagecolorat($img, 5, 5);
$c2 = imagecolorat($img, $w - 5, 5);
$c3 = imagecolorat($img, 5, $h - 5);
$c4 = imagecolorat($img, $w - 5, $h - 5);

printf("Corner colors: (%d,%d,%d), (%d,%d,%d), (%d,%d,%d), (%d,%d,%d)\n",
    ($c1>>16)&0xFF, ($c1>>8)&0xFF, $c1&0xFF,
    ($c2>>16)&0xFF, ($c2>>8)&0xFF, $c2&0xFF,
    ($c3>>16)&0xFF, ($c3>>8)&0xFF, $c3&0xFF,
    ($c4>>16)&0xFF, ($c4>>8)&0xFF, $c4&0xFF
);

// Find content bounding box (non-white pixels, e.g. brightness < 245)
$minX = $w; $minY = $h; $maxX = 0; $maxY = 0;
for ($x = 0; $x < $w; $x += 2) {
    for ($y = 0; $y < $h; $y += 2) {
        $rgb = imagecolorat($img, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        if ($r < 240 || $g < 240 || $b < 240) {
            if ($x < $minX) $minX = $x;
            if ($x > $maxX) $maxX = $x;
            if ($y < $minY) $minY = $y;
            if ($y > $maxY) $maxY = $y;
        }
    }
}

echo "Content bounds: ($minX, $minY) to ($maxX, $maxY), width=" . ($maxX - $minX + 1) . ", height=" . ($maxY - $minY + 1) . "\n";

