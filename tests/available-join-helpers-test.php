<?php
require_once __DIR__ . '/../template-parts/available-join/helpers.php';

function assert_true($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

function assert_same($expected, $actual, $message)
{
    if ($expected !== $actual) {
        fwrite(STDERR, "FAIL: {$message}\nExpected: " . var_export($expected, true) . "\nActual: " . var_export($actual, true) . "\n");
        exit(1);
    }
}

$window = okhub_available_join_month_window_keys(2026, 5, 12);
assert_true(in_array('2026-05', $window, true), 'window includes the current month');
assert_true(in_array('2027-04', $window, true), 'window includes the twelfth rolling month');
assert_true(!in_array('2026-04', $window, true), 'window excludes months before the current month');
assert_true(!in_array('2027-05', $window, true), 'window excludes months after the twelfth rolling month');

$rows = [
    ['ngay_di' => '12/04/2026', 'title' => 'Past month'],
    ['ngay_di' => '01/05/2026', 'title' => 'Current month'],
    ['ngay_di' => '15/01/2027', 'title' => 'Next year inside window'],
    ['ngay_di' => '03/05/2027', 'title' => 'After window'],
];

$grouped = okhub_available_join_group_rows_by_window($rows, 2026, 5, 12);

assert_same(['2026-05', '2027-01'], array_keys($grouped), 'groups only rows inside the rolling twelve-month window');
assert_same('Current month', $grouped['2026-05']['tours'][0]['title'], 'keeps current-month tours');
assert_same('May 2026', $grouped['2026-05']['label'], 'labels current-year months with the year');
assert_same('January 2027', $grouped['2027-01']['label'], 'labels cross-year months with the year');
assert_same('6D5N', okhub_available_join_duration_label('23/05/2026', '28/05/2026'), 'formats inclusive six-day five-night duration');
assert_same('1D0N', okhub_available_join_duration_label('23/05/2026', '23/05/2026'), 'formats same-day duration');
assert_same('-', okhub_available_join_duration_label('23/05/2026', ''), 'falls back for missing end date');
assert_same('-', okhub_available_join_duration_label('bad-date', '28/05/2026'), 'falls back for invalid start date');

echo "available join helper tests passed\n";
