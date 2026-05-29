<?php
$index = file_get_contents(__DIR__ . '/../template-parts/available-join/index.php');
$table = file_get_contents(__DIR__ . '/../template-parts/filter_join_tour_home_table.php');
$functions = file_get_contents(__DIR__ . '/../functions.php');

function assert_contains($haystack, $needle, $message)
{
    if (strpos($haystack, $needle) === false) {
        fwrite(STDERR, "FAIL: {$message}\nMissing: {$needle}\n");
        exit(1);
    }
}

function assert_not_contains($haystack, $needle, $message)
{
    if (strpos($haystack, $needle) !== false) {
        fwrite(STDERR, "FAIL: {$message}\nUnexpected: {$needle}\n");
        exit(1);
    }
}

assert_contains($index, '<span>Duration</span>', 'header includes Duration column');
assert_contains($index, 'available-join__cell available-join__cell--action', 'header includes blank action column');
assert_contains($table, 'colspan="7"', 'empty state spans seven columns');
assert_contains($table, '<br>', 'month cell renders month and year on separate lines');
assert_not_contains($table, 'available-join__view-more', 'tour name cell no longer renders View more link');
assert_contains($table, 'tourTime', 'tour detail link preserves departure date context');
assert_contains($table, 'tourTimeBack', 'tour detail link preserves return date context');
assert_contains($table, 'available-join__book-now book-tour-by-item', 'book button uses existing booking popup class');
assert_contains($table, 'data-slug', 'book button includes tour id data slug');
assert_contains($functions, "'id'        => \$post_id", 'available join rows include tour id');

echo "available join render tests passed\n";
