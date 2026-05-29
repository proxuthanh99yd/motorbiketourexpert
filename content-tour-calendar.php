<?php
global $month_slug, $year_slug;

$month_c = intval(str_replace('thang-', '', $month_slug));
$year_c  = intval($year_slug);
$dates   = get_field('date_time');

if (empty($dates)) {
    return;
}

$tours = [];
foreach ($dates as $date) {
    $parts = explode('/', $date['ngay_di']);
    if (count($parts) === 3 && intval($parts[1]) === $month_c && intval($parts[2]) === $year_c) {
        $tours[] = [
            'ngay_di'   => $date['ngay_di'],
            'ngay_ve'   => $date['ngay_ve'],
            'slot_left' => intval($date['slot_number']),
        ];
    }
}

if (empty($tours)) {
    return;
}

$duration          = esc_html(get_field('duration'));
$short_destination = esc_html(get_field('short_destination'));
$tour_price        = get_field('tour_price');
$now               = date('Y-m-d');

$tour_level_terms = wp_get_object_terms(get_the_ID(), 'tour_level', ['fields' => 'names']);
$tour_level       = !empty($tour_level_terms) ? implode(' - ', $tour_level_terms) : '';
$highlights       = get_field('highlight');
$destinations     = get_field('destination');
$thumb_url        = get_the_post_thumbnail_url(null, 'large');

foreach ($tours as $tour) :
    $start_dt      = DateTime::createFromFormat('d/m/Y', $tour['ngay_di']);
    $end_dt        = DateTime::createFromFormat('d/m/Y', $tour['ngay_ve']);
    $start_display = $start_dt ? $start_dt->format('M d, Y') : esc_html($tour['ngay_di']);
    $end_display   = $end_dt ? $end_dt->format('M d, Y') : esc_html($tour['ngay_ve']);
    $slot          = $tour['slot_left'];
    $is_past       = $start_dt && $start_dt->format('Y-m-d') < $now;
    $is_sold       = $slot === 0;

    if ($is_past) {
        $status_class = 'callendar-card__status--unavailable';
        $status_text  = 'NOT AVAILABLE';
    } elseif ($is_sold) {
        $status_class = 'callendar-card__status--soldout';
        $status_text  = 'SOLD OUT';
    } else {
        $status_class = '';
        $status_text  = $slot === 1 ? '1 SLOT LEFT' : sprintf('%d SLOTS LEFT', $slot);
    }

    $url = get_the_permalink()
        . '?tourTime=' . urlencode($tour['ngay_di'])
        . '&tourTimeBack=' . urlencode($tour['ngay_ve'])
        . '&slot=' . urlencode($slot);
?>
    <div class="callendar-card" data-month="<?php echo esc_attr($month_c); ?>">
        <a href="<?php echo esc_url($url); ?>" class="callendar-card__image">
            <?php the_post_thumbnail('medium_large', ['class' => 'callendar-card__img']); ?>
            <div class="callendar-card__tags">
                <?php if ($is_sold) : ?>
                    <span class="callendar-card__tag callendar-card__tag--soldout">SOLD OUT</span>
                <?php endif; ?>
                <?php if ($duration) : ?>
                    <span class="callendar-card__tag callendar-card__tag--duration">
                        <svg width="20" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M3.833 6.666H17.166M3.833 6.666V14C3.833 14.933 3.833 15.4 4.015 15.756C4.174 16.07 4.43 16.325 4.743 16.485C5.099 16.666 5.566 16.666 6.497 16.666H14.502C15.434 16.666 15.9 16.666 16.256 16.485C16.569 16.325 16.825 16.07 16.985 15.756C17.166 15.4 17.166 14.934 17.166 14.002V6.666M3.833 6.666V6C3.833 5.066 3.833 4.6 4.015 4.243C4.174 3.929 4.43 3.674 4.743 3.514C5.099 3.333 5.566 3.333 6.5 3.333H7.166M17.166 6.666V5.997C17.166 5.065 17.166 4.599 16.985 4.243C16.825 3.929 16.569 3.674 16.256 3.514C15.899 3.333 15.433 3.333 14.5 3.333H13.833M13.833 1.666V3.333M13.833 3.333H7.166M7.166 1.666V3.333"
                                stroke="#FFF" stroke-width="1.667" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <?php echo $duration; ?>
                    </span>
                <?php endif; ?>
            </div>
        </a>
        <div class="callendar-card__body">
            <div class="callendar-card__price">
                <span class="callendar-card__price-label">From</span>
                <span class="callendar-card__price-amount">$<?php echo $tour_price ? esc_html($tour_price) : '1000'; ?>
                    USD</span>
            </div>
            <div class="callendar-card__separator"></div>
            <div class="callendar-card__title-row">
                <img src="<?php echo esc_url(get_theme_file_uri('/assets/image/bikeicon.svg')); ?>" alt=""
                    class="callendar-card__bike-icon" width="40" height="40">
                <a href="<?php echo esc_url($url); ?>" class="callendar-card__title"><?php the_title(); ?></a>
            </div>
            <div class="callendar-card__details">
                <div class="callendar-card__detail">
                    <svg class="callendar-card__detail-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        viewBox="0 0 16 16" fill="none">
                        <g clip-path="url(#clip0_6463_1757)">
                            <path
                                d="M9.40606 5.21906H2.84326V14.5945C2.84326 14.8534 3.05315 15.0632 3.31203 15.0632H15.5313C15.7902 15.0632 16.0001 14.8534 16.0001 14.5945V5.21906H9.40606Z"
                                fill="#1A1A1A" />
                            <path
                                d="M15.5313 1.93756H3.31203C3.05315 1.93756 2.84326 2.14745 2.84326 2.40633V4.75019L3.7808 5.68773H15.0626L16.0001 4.75019V2.40633C16.0001 2.14748 15.7902 1.93756 15.5313 1.93756Z"
                                fill="#1A1A1A" />
                            <path
                                d="M6.12453 3.81263C5.86543 3.81263 5.65576 3.60296 5.65576 3.34386V1.46877C5.65576 1.20967 5.86543 1 6.12453 1C6.38364 1 6.5933 1.20967 6.5933 1.46877V3.34386C6.5933 3.60296 6.38364 3.81263 6.12453 3.81263Z"
                                fill="#F96515" />
                            <path
                                d="M12.6873 3.81263C12.4282 3.81263 12.2185 3.60296 12.2185 3.34386V1.46877C12.2185 1.20967 12.4282 1 12.6873 1C12.9464 1 13.156 1.20967 13.156 1.46877V3.34386C13.156 3.60296 12.9464 3.81263 12.6873 3.81263Z"
                                fill="#F96515" />
                            <path
                                d="M9.40595 4.75031H3.31193C3.05304 4.75031 2.84316 4.96018 2.84316 5.21908C2.84316 10.0711 0.193385 12.3381 0.166821 12.3601C0.0162208 12.4873 -0.0391879 12.6952 0.0285651 12.8801C0.0958494 13.0646 0.271201 13.1882 0.468054 13.1882H12.6874C12.7972 13.1882 12.9034 13.1497 12.9876 13.0797C13.109 12.978 16 10.5339 16 5.21908C16 4.96018 15.7901 4.75031 15.5312 4.75031H9.40595Z"
                                fill="#F96515" />
                            <path
                                d="M9.40603 1C9.14692 1 8.93726 1.20967 8.93726 1.46877V3.34386C8.93726 3.60296 9.14692 3.81263 9.40603 3.81263C9.66513 3.81263 9.8748 3.60296 9.8748 3.34386V1.46877C9.8748 1.20967 9.66513 1 9.40603 1Z"
                                fill="#F96515" />
                        </g>
                        <defs>
                            <clipPath id="clip0_6463_1757">
                                <rect width="16" height="16" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                    <span class="callendar-card__detail-label">Start date :</span>
                    <span
                        class="callendar-card__detail-value callendar-card__detail-value--orange"><?php echo esc_html($start_display); ?></span>
                </div>
                <div class="callendar-card__detail">
                    <svg class="callendar-card__detail-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        viewBox="0 0 16 16" fill="none">
                        <g clip-path="url(#clip0_6463_1769)">
                            <path
                                d="M9.40606 5.21906H3.84326C3.29098 5.21906 2.84326 5.66677 2.84326 6.21906V14.5945C2.84326 14.8534 3.05315 15.0632 3.31203 15.0632H15.5313C15.7902 15.0632 16.0001 14.8534 16.0001 14.5945V6.21905C16.0001 5.66677 15.5524 5.21906 15.0001 5.21906H9.40606Z"
                                fill="#F96515" />
                            <path
                                d="M15.5313 1.93756H3.31203C3.05315 1.93756 2.84326 2.14745 2.84326 2.40633V4.33597C2.84326 4.60119 2.94862 4.85554 3.13615 5.04308L3.48791 5.39484C3.67545 5.58237 3.9298 5.68773 4.19502 5.68773H14.6483C14.9136 5.68773 15.1679 5.58237 15.3555 5.39484L15.7072 5.04308C15.8947 4.85554 16.0001 4.60119 16.0001 4.33597V2.40633C16.0001 2.14748 15.7902 1.93756 15.5313 1.93756Z"
                                fill="#F96515" />
                            <path
                                d="M6.12453 3.81263C5.86543 3.81263 5.65576 3.60296 5.65576 3.34386V1.46877C5.65576 1.20967 5.86543 1 6.12453 1C6.38364 1 6.5933 1.20967 6.5933 1.46877V3.34386C6.5933 3.60296 6.38364 3.81263 6.12453 3.81263Z"
                                fill="#1A1A1A" />
                            <path
                                d="M12.6873 3.81263C12.4282 3.81263 12.2185 3.60296 12.2185 3.34386V1.46877C12.2185 1.20967 12.4282 1 12.6873 1C12.9464 1 13.156 1.20967 13.156 1.46877V3.34386C13.156 3.60296 12.9464 3.81263 12.6873 3.81263Z"
                                fill="#29376D" />
                            <path
                                d="M9.40596 4.75031H2.84316V5.21908C2.84316 10.0711 0.193385 12.3381 0.166821 12.3601C0.0162208 12.4873 -0.039188 12.6952 0.0285651 12.8801C0.0958494 13.0646 0.271201 13.1882 0.468054 13.1882H12.6874C12.7972 13.1882 12.9034 13.1497 12.9876 13.0797C13.109 12.978 16 10.5339 16 5.21908V4.75031H9.40596Z"
                                fill="#1A1A1A" />
                            <path
                                d="M9.40603 1C9.14692 1 8.93726 1.20967 8.93726 1.46877V3.34386C8.93726 3.60296 9.14692 3.81263 9.40603 3.81263C9.66513 3.81263 9.8748 3.60296 9.8748 3.34386V1.46877C9.8748 1.20967 9.66513 1 9.40603 1Z"
                                fill="#1A1A1A" />
                            <path
                                d="M11.5141 6.65259C11.5907 6.66041 11.6629 6.6913 11.7214 6.74048L11.7494 6.76652L11.7748 6.79517C11.8303 6.86455 11.8604 6.95109 11.8604 7.03996C11.8604 7.14151 11.821 7.24003 11.7494 7.3134L8.57397 10.5667L8.57365 10.5663C8.53906 10.6025 8.49773 10.632 8.45158 10.6523C8.40382 10.6732 8.35219 10.6842 8.29989 10.6842C8.24751 10.6842 8.19568 10.6733 8.14787 10.6523C8.10169 10.632 8.06039 10.6025 8.0258 10.5663V10.5667L6.43791 8.94002C6.40241 8.90365 6.37449 8.86056 6.35555 8.81372C6.34139 8.77866 6.33247 8.74179 6.32886 8.70435L6.3269 8.66659L6.32886 8.62882C6.33247 8.59137 6.34139 8.55451 6.35555 8.51945L6.3715 8.48494C6.389 8.45142 6.41129 8.42042 6.43791 8.39315L6.4659 8.36743C6.49499 8.34297 6.52763 8.32285 6.56291 8.30786L6.59904 8.29452C6.63551 8.28319 6.67358 8.27727 6.712 8.27726C6.75048 8.27726 6.78874 8.28316 6.82528 8.29452L6.86108 8.30786L6.89559 8.32446C6.929 8.34277 6.95948 8.36592 6.98608 8.39315L8.29956 9.73625L11.2013 6.76652L11.2292 6.74048C11.2976 6.68311 11.3845 6.65063 11.4753 6.65063L11.5141 6.65259Z"
                                fill="white" />
                        </g>
                        <defs>
                            <clipPath id="clip0_6463_1769">
                                <rect width="16" height="16" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                    <span class="callendar-card__detail-label">Finish date :</span>
                    <span
                        class="callendar-card__detail-value callendar-card__detail-value--orange"><?php echo esc_html($end_display); ?></span>
                </div>
                <div class="callendar-card__detail">
                    <svg class="callendar-card__detail-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        viewBox="0 0 16 16" fill="none">
                        <g clip-path="url(#clip0_6463_1784)">
                            <circle cx="8.04727" cy="4.93765" r="3.84488" fill="#1A1A1A" />
                            <path
                                d="M9.29486 12.3193C12.2218 12.4877 14.4281 13.2399 14.4281 14.1422C14.4281 15.1677 11.5722 16 8.04731 16C4.52349 16 1.6665 15.1677 1.6665 14.1422C1.6665 13.2504 3.82204 12.5061 6.6974 12.3251L9.29486 12.3193Z"
                                fill="#1A1A1A" />
                            <path
                                d="M7.99073 0C10.7522 0 12.991 2.2388 12.991 5.00098C12.991 6.55996 10.8841 9.81633 9.29486 12.3193C9.04886 12.7069 8.81522 13.0764 8.60373 13.4187C8.32856 13.8641 7.65271 13.8642 7.3787 13.4181C7.17099 13.08 6.94063 12.7123 6.69741 12.3251C5.11644 9.80948 2.98975 6.46516 2.98975 5.00098C2.98975 2.2388 5.22854 0 7.99073 0ZM10.2248 4.81246C10.2248 3.58114 9.22133 2.57727 7.99073 2.57727C6.75941 2.57727 5.75589 3.58114 5.75589 4.81246C5.75589 6.04306 6.75941 7.04658 7.99073 7.04658C9.22133 7.04658 10.2248 6.04306 10.2248 4.81246Z"
                                fill="#F96515" />
                        </g>
                        <defs>
                            <clipPath id="clip0_6463_1784">
                                <rect width="16" height="16" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                    <span class="callendar-card__detail-label">Destination :</span>
                    <span class="callendar-card__detail-value"><?php echo $short_destination; ?></span>
                </div>
            </div>
        </div>
        <div class="callendar-card__footer">
            <div class="callendar-card__status <?php echo esc_attr($status_class); ?>">
                <?php if (!$is_past && !$is_sold) : ?>
                    <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($status_text); ?></a>
                <?php else : ?>
                    <?php echo esc_html($status_text); ?>
                <?php endif; ?>
            </div>
            <button type="button" class="callendar-card__view" aria-label="Preview tour details">
                <svg width="21" height="21" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M3.638 12.557C5.195 14.104 7.911 16.25 11 16.25c3.09 0 5.804-2.146 7.361-3.693.411-.409.617-.613.748-1.014a1.96 1.96 0 000-1.086c-.131-.4-.337-.605-.748-1.014C16.804 7.896 14.089 5.75 11 5.75c-3.089 0-5.805 1.896-7.362 3.443-.41.409-.616.613-.747 1.014a1.96 1.96 0 000 1.086c.131.4.337.606.747 1.014z"
                        stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M9.25 11a1.75 1.75 0 103.5 0 1.75 1.75 0 00-3.5 0z" stroke="#262626" stroke-width="1.75"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>

        <div class="tourList-slide-info-img-hover"
            style="background: linear-gradient(180deg, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.70) 100%), url(<?php echo esc_url($thumb_url); ?>); background-position: center; background-size: cover; background-repeat: no-repeat;">
            <div class="info-img-hover-header">
                <p class="info-img-hover-header-title">
                    <?php the_title() ?>
                </p>
                <div class="info-img-hover-header-price">
                    <span>From</span>
                    <span>$<?php echo esc_html($tour_price ? $tour_price : '1000'); ?> USD</span>
                </div>
            </div>
            <div class="info-img-hover-sub">
                <div class="info-img-hover-sub-item">
                    <img alt="icon" src="/wp-content/uploads/2024/05/Group-12.svg" />
                    <span>Duration:&nbsp;</span>
                    <span><?php echo $duration; ?></span>
                </div>
                <div class="info-img-hover-sub-item">
                    <img src="/wp-content/uploads/2024/05/ROAD-1.svg" alt="icon" />
                    <span> Tour Level:&nbsp; </span>
                    <span><?php echo esc_html($tour_level); ?></span>
                </div>
            </div>
            <div class="info-img-hover-main">
                <div class="info-img-hover-main-highlight">
                    <div>HIGHLIGHT</div>
                    <?php if ($highlights) : foreach ($highlights as $hl) : ?>
                            <p><?php echo $hl['content']; ?></p>
                        <?php endforeach;
                    else : ?>
                        <p>- Off the beaten track</p>
                        <p>- Motobike tour with local driver</p>
                        <p>- Meeting more friend long life</p>
                        <p>- Try Vietnam cuisine</p>
                        <p>- Meditation/ swimming on waterfall</p>
                        <p>- Family Dinner and more</p>
                    <?php endif; ?>
                </div>
                <div class="info-img-hover-main-destination">
                    <div>DESTINATIONS:</div>
                    <ol>
                        <?php if ($destinations) : foreach ($destinations as $row) : ?>
                                <li><?php echo $row['title']; ?></li>
                        <?php endforeach;
                        endif; ?>
                    </ol>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>