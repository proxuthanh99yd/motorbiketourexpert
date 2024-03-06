<div class="tourList-slide-info-img-hover">
    <img data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt="" class="info-img-hover-bg"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt="" class="info-img-hover-bg" /></noscript>
    <div class="info-img-hover-header">
        <p class="info-img-hover-header-title">
            Experience Authentic Vietnam By Motorbikes </p>
        <div class="info-img-hover-header-price">
            <span>From</span>
            <span>$140 USD/Day</span>
        </div>
    </div>
    <div class="info-img-hover-sub">
        <div class="info-img-hover-sub-item">
            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-12.svg" alt="">
            <span>Duration:</span>
            <span>12 Days/ 11 Nites </span>
        </div>
        <div class="info-img-hover-sub-item">
            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/ROAD-1.svg" alt="">
            <span> Tour Level:&nbsp; </span>
            <?php $level = wp_get_object_terms($post->ID, 'tour_level', array('fields' => 'names')); ?>
            <span>
                <?php echo ($level[0]) ?>
            </span>
        </div>
    </div>
    <div class="info-img-hover-main">
        <div class="info-img-hover-main-highlight">
            <div>HIGHLIGHT</div>
            <span>-Experienced English-speaking tour guides (+ mechanic)</span>
            <span>-All meals on tour (All breakfasts, lunches, and dinners with local Vietnamese food)</span>
            <span>-All accommodation on tour (twin share room in a hotel or stay at a homestay as mentioned in itinerary)</span>
            <span>-Boat rides on lakes or crossing rivers as mentioned in the itinerary</span>
            <span>-All entrance fees / Permits</span>
            <span>-Hotel pick up/drop off before and after the tour</span>
        </div>
        <div class="info-img-hover-main-destination">
            <div>DESTINATIONS:</div>
            <ol>
                <li>Mai Chau </li>
                <li> Mu Cang Chai </li>
                <li> Sapa </li>
                <li> Ha Giang </li>
                <li> Meo Vac </li>
                <li> Cao Bang </li>
                <li> Ban Gioc Waterall </li>
                <li> Ba Be lake </li>
                <li>Thac Ba lake</li>
            </ol>
        </div>
    </div>
</div>