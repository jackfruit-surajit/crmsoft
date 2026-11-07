<?php
$file = 'application/views/admin/includes/header.php';
$content = file_get_contents($file);

$target = '<ul class="dropdown-menu search-results animated fadeIn search-history" id="search-history">' . "\r\n" . '                    </ul>';
if (strpos($content, $target) !== false) {
    $content = str_replace($target, '<!-- Search history disabled -->', $content);
    file_put_contents($file, $content);
    echo "Removed search-history from header.php successfully\n";
} else {
    // try with \n
    $targetLf = '<ul class="dropdown-menu search-results animated fadeIn search-history" id="search-history">' . "\n" . '                    </ul>';
    if (strpos($content, $targetLf) !== false) {
        $content = str_replace($targetLf, '<!-- Search history disabled -->', $content);
        file_put_contents($file, $content);
        echo "Removed search-history (LF) from header.php successfully\n";
    } else {
        echo "Could not find target in header.php\n";
    }
}
