<?php
$files = [
    __DIR__ . '/../assets/js/homepageScript.js',
    __DIR__ . '/../assets/js/homepagev4.js',
];

foreach ($files as $file) {
    $script = file_get_contents($file);

    if (strpos($script, 'if (availableJoinItem[10])') === false) {
        fwrite(STDERR, 'FAIL: ' . basename($file) . " must guard availableJoinItem[10] before using classList\n");
        exit(1);
    }
}

echo "homepage script guard test passed\n";
