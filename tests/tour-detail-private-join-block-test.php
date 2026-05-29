<?php
$template = file_get_contents(__DIR__ . '/../single-tour-guide.php');
$styles = file_get_contents(__DIR__ . '/../assets/css/tourDetail.css');
$acf = json_decode(file_get_contents(__DIR__ . '/../acf-json/group_65a2d04c08750.json'), true);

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

function assert_true($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

function find_acf_field_by_name($fields, $name)
{
    foreach ($fields as $field) {
        if (($field['name'] ?? '') === $name) {
            return $field;
        }

        if (!empty($field['sub_fields'])) {
            $found = find_acf_field_by_name($field['sub_fields'], $name);

            if ($found) {
                return $found;
            }
        }
    }

    return null;
}

assert_contains($template, 'if (!$ngay_ve && !empty($private_join_rows))', 'private join block only renders outside join mode and with dates');
assert_contains($template, "\$private_join_rows = get_field('date_time');", 'private join block uses date_time repeater');
assert_contains($template, "'tourTime'     => \$private_join_start", 'join URL includes departure date');
assert_contains($template, "'tourTimeBack' => \$private_join_end", 'join URL includes end date');
assert_contains($template, "'slot'         => \$private_join_slot", 'join URL includes slot number');
assert_contains($template, 'private-join-group__table', 'private join dates render as a table');
assert_contains($template, '$is_join_group_mode = !empty($ngay_ve);', 'tour detail detects join mode from tourTimeBack');
assert_contains($template, 'if (!$is_join_group_mode) :', 'standard tour price table is hidden in join mode');
assert_contains($template, 'tour-join-price', 'tour detail renders a dedicated join group price table');
assert_contains($template, "get_field('tour_join_price_rows')", 'join price table reads shared row labels from ACF');
assert_contains($template, "get_field('our_bikes_tour_join')", 'join price table reads bike price data from ACF');
assert_not_contains($template, "get_field('join_group_max_riders_label')", 'join price table does not use old max rider ACF field');
assert_not_contains($template, "get_field('join_group_twin_share_crf250l')", 'join price table does not use old twin share CRF250L ACF field');
assert_not_contains($template, "get_field('join_group_twin_share_crf300l')", 'join price table does not use old twin share CRF300L ACF field');
assert_not_contains($template, "get_field('join_group_single_room_crf250l')", 'join price table does not use old single room CRF250L ACF field');
assert_not_contains($template, "get_field('join_group_single_room_crf300l')", 'join price table does not use old single room CRF300L ACF field');
assert_contains($template, 'tour-join-price tour-prices-bikes-table-list', 'join price table reuses standard tour price layout wrapper');
assert_not_contains($template, 'tour-join-price__table', 'join price table no longer renders a separate table layout');
assert_contains($template, 'tour-join-price__popup', 'join price table renders its own bike info popup');
assert_contains($template, "get_field('vehicle_infor_item', \$join_tour_bike_post_id)", 'join bike popup reads vehicle details from the selected motor post');
assert_contains($template, "get_field('gallery', \$join_tour_bike_post_id)", 'join bike popup reads gallery from the selected motor post');
assert_contains($template, '$join_tour_price_rows', 'join price table stores shared labels separately from bike prices');
assert_contains($template, '$join_tour_bikes', 'join price table stores bike price rows separately from labels');
assert_contains($template, 'Max 8 riders', 'join price table falls back to Max 8 riders label');
assert_contains($template, 'Honda CRF250L', 'join price table includes CRF250L column');
assert_contains($template, 'Honda CRF300L', 'join price table includes CRF300L column');
assert_contains($template, 'Twin Share Room Accommodation', 'join price table includes twin share row');
assert_contains($template, 'Single Room Accommodation', 'join price table includes single room row');
assert_not_contains($template, '<span>Month</span>', 'private join table does not include Month column');
assert_not_contains($template, 'data-label="Month"', 'private join table does not include Month cells');
assert_not_contains($template, '<span>Tour date</span>', 'private join table no longer has combined Tour date column');
assert_not_contains($template, 'data-label="Tour date"', 'private join table no longer has combined Tour date cells');
assert_contains($template, '<span>Departure date</span>', 'private join table includes Departure date column');
assert_contains($template, '<span>End date</span>', 'private join table includes End date column');
assert_contains($template, '<span>Duration</span>', 'private join table includes Duration column');
assert_contains($template, '<span>Group size</span>', 'private join table includes Group size column');
assert_not_contains($template, 'private-join-group__action', 'private join table does not include per-row action links');
assert_not_contains($template, 'data-label="Action"', 'private join table does not include action cells');
assert_not_contains($template, 'aria-label="Join a group"', 'private join table does not include an action header');
assert_contains($styles, '.private-join-group', 'private join block has scoped styles');
assert_contains($styles, '.tour-join-price', 'join price table has scoped styles');
assert_not_contains($styles, '.tour-join-price__table', 'join price table does not keep obsolete table styles');
assert_contains($styles, '.private-join-group__date-list', 'private join date list has scoped styles');
assert_contains($styles, 'border-collapse: collapse;', 'private join table uses collapsed table borders');
assert_contains($styles, 'max-height: 18rem;', 'private join table area is capped at eighteen rem');
assert_contains($styles, 'overflow-y: auto;', 'private join table area scrolls vertically');
assert_contains($styles, 'position: sticky;', 'private join table header is sticky');
assert_contains($styles, 'top: 0;', 'private join sticky header pins to top of scroll area');
assert_contains($styles, 'overflow-x: auto;', 'private join table keeps layout with horizontal scroll on mobile');
assert_contains($styles, 'min-width: 42rem;', 'private join table keeps a readable table width on mobile');
assert_contains($styles, '@media screen and (max-width: 767px)', 'mobile styles stay in the existing tour detail breakpoint');
assert_not_contains($styles, 'max-height: 6rem;', 'private join table is not capped with scroll height');
assert_not_contains($styles, 'content: attr(data-label);', 'private join mobile layout does not convert table rows to cards');
assert_not_contains($styles, '.private-join-group { display: flex; gap:', 'private join styles do not use gap shortcut');

$tour_join_price_rows_field = find_acf_field_by_name($acf['fields'], 'tour_join_price_rows');
$our_bikes_tour_join_field = find_acf_field_by_name($acf['fields'], 'our_bikes_tour_join');
$bike_field = find_acf_field_by_name($our_bikes_tour_join_field['sub_fields'] ?? [], 'bike');
$rows_field = find_acf_field_by_name($our_bikes_tour_join_field['sub_fields'] ?? [], 'rows');
$prices_field = find_acf_field_by_name($our_bikes_tour_join_field['sub_fields'] ?? [], 'prices');
$price_field = find_acf_field_by_name($prices_field['sub_fields'] ?? [], 'price');
$price_label_field = find_acf_field_by_name($prices_field['sub_fields'] ?? [], 'label');

assert_true(($tour_join_price_rows_field['type'] ?? '') === 'repeater', 'ACF includes shared tour_join_price_rows repeater');
assert_true((find_acf_field_by_name($tour_join_price_rows_field['sub_fields'] ?? [], 'label')['type'] ?? '') === 'text', 'shared tour_join_price_rows has label text field');
assert_true(($our_bikes_tour_join_field['type'] ?? '') === 'repeater', 'ACF includes our_bikes_tour_join repeater');
assert_true(($bike_field['type'] ?? '') === 'post_object', 'our_bikes_tour_join keeps bike post object field');
assert_true(($bike_field['post_status'] ?? []) === ['publish'], 'bike field only allows published motor posts');
assert_true($rows_field === null, 'our_bikes_tour_join no longer stores per-bike row labels');
assert_true(($prices_field['type'] ?? '') === 'repeater', 'our_bikes_tour_join stores prices in a prices repeater');
assert_true(($price_field['type'] ?? '') === 'text', 'prices repeater has price text field');
assert_true($price_label_field === null, 'prices repeater does not duplicate label field');

echo "tour detail private join block tests passed\n";
