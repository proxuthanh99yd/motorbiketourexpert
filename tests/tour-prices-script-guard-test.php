<?php
$script = file_get_contents(__DIR__ . '/../assets/js/tourPrices.js');

function assert_contains($haystack, $needle, $message)
{
    if (strpos($haystack, $needle) === false) {
        fwrite(STDERR, "FAIL: {$message}\nMissing: {$needle}\n");
        exit(1);
    }
}

assert_contains($script, 'if (!bikePopup || !bikeInfoItems[index])', 'tour price bike popup must guard missing popup items before classList');
assert_contains($script, "document.querySelectorAll('.tour-prices-bikes-table-list').forEach", 'tour price bike popup must bind buttons by each price table');
assert_contains($script, "priceTable.querySelector('.bike-popup')", 'tour price bike popup must use the popup inside each price table');
assert_contains($script, "bikePopup.querySelectorAll('.bike-info')", 'tour price bike popup must map buttons to bike info entries inside the same popup');

echo "tour prices script guard test passed\n";
