<?php
$icon_base = get_theme_file_uri('/assets/image/customhome/');
?>
<div class="available-join">
    <span class="section-title">Available group tours to join</span>
    <p class="available-join__desc">
        We primarily organize private tours based on our clients' preferred
        dates. However, if you travel alone or prefer to tour with other riders,
        you can join one of our listed available tours with set departure dates
        below
    </p>
    <div class="available-join__table-wrap">
        <div class="available-join__table-scroll">
            <table class="available-join__table">
                <thead>
                    <tr class="available-join__row available-join__row--header">
                        <th class="available-join__cell available-join__cell--month">
                            <span class="available-join__cell-inner">
                                <img src="<?php echo esc_url($icon_base . 'ic-calendar-event.svg'); ?>" alt="" width="24"
                                    height="24">
                                <span>Month</span>
                            </span>
                        </th>
                        <th class="available-join__cell available-join__cell--name">
                            <span class="available-join__cell-inner">
                                <img src="<?php echo esc_url($icon_base . 'ic-motorbike-tour.svg'); ?>" alt="" width="24"
                                    height="24">
                                <span>Tour names</span>
                            </span>
                        </th>
                        <th class="available-join__cell available-join__cell--duration">
                            <span class="available-join__cell-inner">
                                <img src="<?php echo esc_url($icon_base . 'ic-calendar-check.svg'); ?>" alt="" width="24"
                                    height="24">
                                <span>Duration</span>
                            </span>
                        </th>
                        <th class="available-join__cell available-join__cell--dates">
                            <span class="available-join__cell-inner">
                                <img src="<?php echo esc_url($icon_base . 'ic-calendar-check.svg'); ?>" alt="" width="24"
                                    height="24">
                                <span>Tour Dates</span>
                            </span>
                        </th>
                        <th class="available-join__cell available-join__cell--group">
                            <span class="available-join__cell-inner">
                                <img src="<?php echo esc_url($icon_base . 'ic-user-edit.svg'); ?>" alt="" width="24"
                                    height="24">
                                <span>Group Size</span>
                            </span>
                        </th>
                        <th class="available-join__cell available-join__cell--price">
                            <span class="available-join__cell-inner">
                                <img src="<?php echo esc_url($icon_base . 'ic-dollar-circle.svg'); ?>" alt="" width="24"
                                    height="24">
                                <span>Tour price</span>
                            </span>
                        </th>
                        <th class="available-join__cell available-join__cell--action" aria-label="Book tour"></th>
                    </tr>
                </thead>
                <tbody class="available-join__body" id="available-join-body">
                    <?php okhub_render_available_join_table(); ?>
                </tbody>
            </table>
        </div>
        <div class="available-join__overlay"></div>
    </div>
    <div class="available-join__actions">
        <button type="button" class="available-join__btn" data-expanded="false">
            <span class="available-join__btn-label">VIEW MORE</span>
            <img src="<?php echo esc_url($icon_base . 'ic-chevron-down-white.svg'); ?>" alt="" width="16" height="16"
                class="available-join__btn-icon">
        </button>
        <a href="<?php echo esc_url(home_url('/callendar')); ?>" class="available-join__view-all">VIEW ALL</a>
    </div>
</div>
<script>
    (function() {
        var section = document.querySelector('.available-join');
        if (!section) return;

        var tableScroll = section.querySelector('.available-join__table-scroll');
        var toggleBtn = section.querySelector('.available-join__btn');
        var btnLabel = toggleBtn ? toggleBtn.querySelector('.available-join__btn-label') : null;

        function updateCollapseState() {
            if (!tableScroll || !toggleBtn) return;
            var contentHeight = tableScroll.scrollHeight;
            var collapsedLimit = parseFloat(getComputedStyle(document.documentElement).fontSize) * 34.7;
            if (contentHeight <= collapsedLimit + 1) {
                section.classList.add('available-join--no-collapse');
            } else {
                section.classList.remove('available-join--no-collapse');
            }
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                var expanded = this.getAttribute('data-expanded') === 'true';
                if (expanded) {
                    section.classList.remove('available-join--expanded');
                    this.setAttribute('data-expanded', 'false');
                    if (btnLabel) btnLabel.textContent = 'VIEW MORE';
                    section.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                } else {
                    section.classList.add('available-join--expanded');
                    this.setAttribute('data-expanded', 'true');
                    if (btnLabel) btnLabel.textContent = 'COLLAPSE';
                }
            });
        }

        updateCollapseState();
        window.addEventListener('resize', updateCollapseState);
    })();
</script>
