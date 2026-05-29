<?php
$terms = $args['term'];

if ($terms != null) {
    $term = get_term_by('slug', $terms, 'tour_level');
    $level = $term->name;
} else {
    $post_id = get_the_ID();
    $term = wp_get_object_terms($post_id, 'tour_level', array('fields' => 'names'));
    $level = implode(' - ', $term);
}

global $month_slug;
global $monthParam;
global $yearParam;
global $year_slug;

if (isset($monthParam)) {
    $month_slug = $monthParam;
}

if (isset($yearParam)) {
    $year_slug = $yearParam;
}

$month_c = intval(str_replace("thang-", "", $month_slug));
$year_c = intval(str_replace("", "", $year_slug));

$dates = get_field('date_time');
$tours = [];

// Collect all tours that match the month and year, including slot_left
foreach ($dates as $date) {
    $dateString = $date['ngay_di'];
    $dateBackString = $date['ngay_ve'];
    $dateParts = explode("/", $dateString);
    $dateBackParts = explode("/", $dateBackString);
    $month = intval($dateParts[1]);
    $backTime = intval($dateBackParts[1]);
    $year = intval($dateParts[2]);

    if ($month_c == $month && $year_c == $year) {
        $tours[] = [
            'ngay_di' => $date['ngay_di'],
            'ngay_ve' => $date['ngay_ve'],
            'slot_left' => $date['slot_number'] // Ensure you have 'slot_left' in your repeater fields
        ];
    }
}
 ?>

 <?php if (empty($tours)): ?>
<!--      <div>There is no Tour this month</div> -->
 <?php else: ?>
     <?php foreach ($tours as $tour): ?>
        <div class="tourList-slide-info-img-hover" style="background: linear-gradient(180deg,rgba(0,0,0,0.7) 0%,rgba(0,0,0,0.70) 100%), url(<?php the_post_thumbnail_url() ?>); background-position: center; background-size: cover; background-repeat: no-repeat;">
            <div class="info-img-hover-header">
                <p class="info-img-hover-header-title">
                    <?php the_title() ?>
                </p>
                <div class="info-img-hover-header-price">
                    <span>From</span>
                    <span>$<?php echo esc_html(get_field('tour_price') ? get_field('tour_price') : '1000'); ?> USD</span>
                </div>
            </div>
            <div class="info-img-hover-sub">
                <div class="info-img-hover-sub-item">
                    <img alt="icon"src="/wp-content/uploads/2024/05/Group-12.svg" alt="icon" />
                    <span>Duration:&nbsp;</span>
                    <span> <?php if (get_field('duration')) {
                                echo esc_html(get_field('duration'));
                            } ?> </span>
                </div>
                <div class="info-img-hover-sub-item">
                   <img src="/wp-content/uploads/2024/05/ROAD-1.svg" alt="icon" />
                    <span> Tour Level:&nbsp; </span>
                        <span>
                            <?php echo($level); ?>
                        </span>
                </div>
            </div>
            <div class="info-img-hover-main">
                <div class="info-img-hover-main-highlight">
                    <div>HIGHLIGHT</div>
                    <?php
                    $highlights = get_field('highlight');
                    if ($highlights) {
                        foreach ($highlights as $highlight) {
                    ?>
                            <p>
                                <?php echo ($highlight['content']); ?>
                            </p>
                        <?php }
                    } else {
                        ?>
                        <p>- Off the beaten track</p>
                        <p>- Motobike tour with local driver</p>
                        <p>- Meeting more friend long life</p>
                        <p>- Try Vietnam cuisine</p>
                        <p>- Meditation/ swimming on waterfall</p>
                        <p>- Family Dinner and more</p>
                    <?php
                    } ?>
                </div>
                <div class="info-img-hover-main-destination">
                    <div>DESTINATIONS:</div>
                    <ol>
                        <?php
                        $rows = get_field('destination');
                        if ($rows) {
                            foreach ($rows as $row) { ?>
                                <li><?php echo ($row['title']); ?> </li>
                        <?php   }
                        } ?>
                    </ol>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
