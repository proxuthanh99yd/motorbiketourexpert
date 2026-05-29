<?php
$grouped = $args['grouped'] ?? [];
$icon_base = get_theme_file_uri('/assets/image/customhome/');

if (empty($grouped)) : ?>
    <tr class="available-join__row--empty">
        <td colspan="7" class="available-join__empty">
            <p>No available tours to join.</p>
        </td>
    </tr>
    <?php else :
    foreach ($grouped as $group) :
        $month_name = $group['label'] ?? '';
        $month_year = '';
        if (preg_match('/^(.*)\s+(\d{4})$/', $month_name, $matches)) {
            $month_name = $matches[1];
            $month_year = $matches[2];
        }
        $tours      = $group['tours'] ?? [];
        $row_count  = count($tours);
        foreach ($tours as $i => $tour) :
            $di_obj   = DateTime::createFromFormat('d/m/Y', $tour['ngay_di']);
            $ve_obj   = DateTime::createFromFormat('d/m/Y', $tour['ngay_ve']);
            $di_fmt   = $di_obj ? $di_obj->format('M d, Y') : esc_html($tour['ngay_di']);
            $ve_fmt   = $ve_obj ? $ve_obj->format('M d, Y') : esc_html($tour['ngay_ve']);
            $duration = okhub_available_join_duration_label($tour['ngay_di'], $tour['ngay_ve']);
            $tour_url = add_query_arg(
                [
                    'tourTime'     => $tour['ngay_di'],
                    'tourTimeBack' => $tour['ngay_ve'],
                ],
                $tour['permalink']
            );
            $price    = $tour['price'] ? '$' . esc_html($tour['price']) . ' USD' : '';
            $slot     = intval($tour['slot']);
            $riders   = $slot === 1 ? '1 Rider' : $slot . ' Riders';
    ?>
            <tr class="available-join__row">
                <?php if ($i === 0) : ?>
                    <td class="available-join__cell available-join__cell--month" rowspan="<?php echo esc_attr($row_count); ?>">
                        <span><?php echo esc_html($month_name); ?><br><?php echo esc_html($month_year); ?></span>
                    </td>
                <?php endif; ?>
                <td class="available-join__cell available-join__cell--name">
                    <span class="available-join__cell-inner">
                        <a href="<?php echo esc_url($tour_url); ?>" class="available-join__tour-title" title="<?php echo esc_html($tour['title']); ?>">
                            <?php echo esc_html($tour['title']); ?>
                        </a>
                    </span>
                </td>
                <td class="available-join__cell available-join__cell--duration">
                    <span><?php echo esc_html($duration); ?></span>
                </td>
                <td class="available-join__cell available-join__cell--dates">
                    <span class="available-join__cell-inner">
                        <span><?php echo esc_html($di_fmt); ?></span>
                        <img src="<?php echo esc_url($icon_base . 'ic-arrow-right-sm.svg'); ?>" alt="" width="16" height="16"
                            class="available-join__date-arrow">
                        <span><?php echo esc_html($ve_fmt); ?></span>
                    </span>
                </td>
                <td class="available-join__cell available-join__cell--group">
                    <span><?php echo esc_html($riders); ?></span>
                </td>
                <td class="available-join__cell available-join__cell--price">
                    <span class="available-join__price-from">from</span>
                    <span class="available-join__price-amount"><?php echo esc_html($price); ?></span>
                </td>
                <td class="available-join__cell available-join__cell--action">
                    <button type="button" class="available-join__book-now book-tour-by-item" data-slug="<?php echo esc_attr($tour['id']); ?>">
                        BOOK NOW
                    </button>
                </td>
            </tr>
<?php endforeach;
    endforeach;
endif; ?>
