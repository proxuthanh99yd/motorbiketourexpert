<?php

function okhub_available_join_month_window_keys($start_year, $start_month, $limit_months = 12)
{
    $start_year   = intval($start_year);
    $start_month  = max(1, min(12, intval($start_month)));
    $limit_months = max(1, intval($limit_months));
    $keys         = [];

    for ($i = 0; $i < $limit_months; $i++) {
        $month_index = ($start_year * 12) + ($start_month - 1) + $i;
        $year        = intval(floor($month_index / 12));
        $month       = ($month_index % 12) + 1;
        $keys[]      = sprintf('%04d-%02d', $year, $month);
    }

    return $keys;
}

function okhub_available_join_parse_date($date)
{
    if (empty($date)) {
        return null;
    }

    $parsed = DateTimeImmutable::createFromFormat('!d/m/Y', $date);
    if (!$parsed) {
        return null;
    }

    return $parsed;
}

function okhub_available_join_duration_label($start_date, $end_date)
{
    $start = okhub_available_join_parse_date($start_date);
    $end   = okhub_available_join_parse_date($end_date);

    if (!$start || !$end || $end < $start) {
        return '-';
    }

    $days   = intval($start->diff($end)->days) + 1;
    $nights = max($days - 1, 0);

    return sprintf('%dD%dN', $days, $nights);
}

function okhub_available_join_group_rows_by_window($rows, $start_year, $start_month, $limit_months = 12)
{
    $window_keys = okhub_available_join_month_window_keys($start_year, $start_month, $limit_months);
    $allowed     = array_fill_keys($window_keys, true);
    $months      = [
        1  => 'January',
        2  => 'February',
        3  => 'March',
        4  => 'April',
        5  => 'May',
        6  => 'June',
        7  => 'July',
        8  => 'August',
        9  => 'September',
        10 => 'October',
        11 => 'November',
        12 => 'December',
    ];
    $filtered = [];

    foreach ($rows as $row) {
        $date = okhub_available_join_parse_date($row['ngay_di'] ?? '');
        if (!$date) {
            continue;
        }

        $year  = intval($date->format('Y'));
        $month = intval($date->format('n'));
        $key   = sprintf('%04d-%02d', $year, $month);

        if (!isset($allowed[$key])) {
            continue;
        }

        $row['_available_join_timestamp'] = $date->getTimestamp();
        $row['_available_join_year']      = $year;
        $row['_available_join_month']     = $month;
        $filtered[]                       = $row;
    }

    usort($filtered, function ($a, $b) {
        return $a['_available_join_timestamp'] <=> $b['_available_join_timestamp'];
    });

    $grouped = [];
    foreach ($filtered as $row) {
        $year  = $row['_available_join_year'];
        $month = $row['_available_join_month'];
        $key   = sprintf('%04d-%02d', $year, $month);

        unset($row['_available_join_timestamp'], $row['_available_join_year'], $row['_available_join_month']);

        if (!isset($grouped[$key])) {
            $grouped[$key] = [
                'year'  => $year,
                'month' => $month,
                'label' => trim(($months[$month] ?? '') . ' ' . $year),
                'tours' => [],
            ];
        }

        $grouped[$key]['tours'][] = $row;
    }

    return $grouped;
}
