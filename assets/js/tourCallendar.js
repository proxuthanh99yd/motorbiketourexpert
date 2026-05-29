(function () {
    var grid = document.querySelector(".callendar-grid");
    if (!grid) return;

    var tabs = document.querySelectorAll(".callendar-heading__tab");
    var pagination = document.querySelector(".callendar-pagination");
    var emptyMsg = document.querySelector(".callendar-empty");
    var perPage = 16;
    var currentMonth = parseInt(grid.dataset.activeMonth) || 1;
    var currentYear = parseInt(grid.dataset.year) || new Date().getFullYear();
    var endpoint = grid.dataset.endpoint || "/wp-json/okhub/v1/callendar-month";
    var currentPage = 1;
    var cache = {};
    var fetchToken = 0;

    function cacheKey(m, y) {
        return m + "-" + y;
    }

    function getAllCards() {
        return Array.prototype.slice.call(
            grid.querySelectorAll(".callendar-card")
        );
    }

    function renderSkeletons(count) {
        var html = "";
        for (var i = 0; i < count; i++) {
            html +=
                '<div class="callendar-card callendar-card--skeleton" aria-hidden="true">' +
                '<div class="callendar-card__image callendar-skeleton-shimmer"></div>' +
                '<div class="callendar-card__body">' +
                '<div class="callendar-skeleton-line callendar-skeleton-line--price callendar-skeleton-shimmer"></div>' +
                '<div class="callendar-card__separator"></div>' +
                '<div class="callendar-skeleton-line callendar-skeleton-line--title callendar-skeleton-shimmer"></div>' +
                '<div class="callendar-skeleton-line callendar-skeleton-line--row callendar-skeleton-shimmer"></div>' +
                '<div class="callendar-skeleton-line callendar-skeleton-line--row callendar-skeleton-shimmer"></div>' +
                "</div>" +
                '<div class="callendar-card__footer">' +
                '<div class="callendar-skeleton-line callendar-skeleton-line--footer callendar-skeleton-shimmer"></div>' +
                "</div>" +
                "</div>";
        }
        grid.innerHTML = html;
    }

    function render() {
        var cards = getAllCards().filter(function (c) {
            return !c.classList.contains("callendar-card--skeleton");
        });
        var totalPages = Math.ceil(cards.length / perPage);
        if (currentPage > totalPages) currentPage = 1;
        var start = (currentPage - 1) * perPage;
        var end = start + perPage;

        cards.forEach(function (card, i) {
            if (i >= start && i < end)
                card.classList.remove("callendar-card--hidden");
            else card.classList.add("callendar-card--hidden");
        });

        if (emptyMsg)
            emptyMsg.style.display = cards.length === 0 ? "block" : "none";

        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        if (!pagination) return;
        pagination.innerHTML = "";
        if (totalPages <= 1) return;

        var pages = buildPageList(currentPage, totalPages);
        pages.forEach(function (p) {
            if (p === "...") {
                var el = document.createElement("span");
                el.className = "callendar-pagination__ellipsis";
                el.textContent = "...";
                pagination.appendChild(el);
            } else {
                var btn = document.createElement("button");
                btn.className =
                    "callendar-pagination__item" +
                    (p === currentPage
                        ? " callendar-pagination__item--active"
                        : "");
                btn.textContent = p;
                btn.type = "button";
                btn.addEventListener(
                    "click",
                    (function (page) {
                        return function () {
                            currentPage = page;
                            render();
                            grid.scrollIntoView({
                                behavior: "smooth",
                                block: "start",
                            });
                        };
                    })(p)
                );
                pagination.appendChild(btn);
            }
        });
    }

    function buildPageList(current, total) {
        if (total <= 5) {
            var arr = [];
            for (var i = 1; i <= total; i++) arr.push(i);
            return arr;
        }
        var pages = [1];
        if (current > 3) pages.push("...");
        for (
            var j = Math.max(2, current - 1);
            j <= Math.min(total - 1, current + 1);
            j++
        ) {
            pages.push(j);
        }
        if (current < total - 2) pages.push("...");
        pages.push(total);
        return pages;
    }

    function loadMonth(month, year) {
        currentMonth = month;
        currentPage = 1;
        var key = cacheKey(month, year);

        if (cache[key] !== undefined) {
            grid.innerHTML = cache[key];
            bindHoverHandlers();
            render();
            return;
        }

        renderSkeletons(perPage);
        if (pagination) pagination.innerHTML = "";
        if (emptyMsg) emptyMsg.style.display = "none";

        var token = ++fetchToken;
        var url =
            endpoint +
            "?month=" +
            encodeURIComponent(month) +
            "&year=" +
            encodeURIComponent(year);

        fetch(url, { credentials: "same-origin" })
            .then(function (r) {
                return r.json();
            })
            .then(function (data) {
                if (token !== fetchToken) return;
                var html = data && data.html ? data.html : "";
                cache[key] = html;
                grid.innerHTML = html;
                bindHoverHandlers();
                render();
            })
            .catch(function () {
                if (token !== fetchToken) return;
                grid.innerHTML = "";
                if (emptyMsg) emptyMsg.style.display = "block";
            });
    }

    tabs.forEach(function (tab) {
        tab.addEventListener("click", function () {
            tabs.forEach(function (t) {
                t.classList.remove("callendar-heading__tab--active");
            });
            tab.classList.add("callendar-heading__tab--active");
            loadMonth(parseInt(tab.dataset.month), currentYear);
        });
    });

    // Hover overlay: show on hover (desktop) or click (mobile)
    var mql = window.matchMedia("(max-width: 700px)");

    function clampToViewport(hover) {
        hover.style.transform = "";
        var pad = 12;
        var rect = hover.getBoundingClientRect();
        var vw = window.innerWidth;
        var vh = window.innerHeight;

        var dx = 0;
        if (rect.right > vw - pad) dx = vw - pad - rect.right;
        else if (rect.left < pad) dx = pad - rect.left;

        var dy = 0;
        if (rect.bottom > vh - pad) dy = vh - pad - rect.bottom;
        else if (rect.top < pad) dy = pad - rect.top;

        if (dx || dy)
            hover.style.transform = "translate(" + dx + "px," + dy + "px)";
    }

    function showHover(hover) {
        hover.classList.add("is-visible");
        requestAnimationFrame(function () {
            clampToViewport(hover);
        });
    }

    function hideHover(hover) {
        hover.classList.remove("is-visible");
    }

    function bindHoverHandlers() {
        var isMobile = mql.matches;
        getAllCards().forEach(function (card) {
            var viewBtn = card.querySelector(".callendar-card__view");
            var hover = card.querySelector(".tourList-slide-info-img-hover");
            if (!viewBtn || !hover) return;
            if (viewBtn.__bound) return;
            viewBtn.__bound = true;

            if (isMobile) {
                viewBtn.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (hover.classList.contains("is-visible"))
                        hideHover(hover);
                    else showHover(hover);
                });
                document.addEventListener("click", function (e) {
                    if (!card.contains(e.target)) hideHover(hover);
                });
            } else {
                viewBtn.addEventListener("mouseenter", function () {
                    showHover(hover);
                });
                viewBtn.addEventListener("mouseleave", function () {
                    hideHover(hover);
                });
            }
        });
    }
    bindHoverHandlers();

    window.addEventListener("resize", function () {
        document
            .querySelectorAll(".tourList-slide-info-img-hover.is-visible")
            .forEach(clampToViewport);
    });
    window.addEventListener(
        "scroll",
        function () {
            document
                .querySelectorAll(".tourList-slide-info-img-hover.is-visible")
                .forEach(clampToViewport);
        },
        { passive: true }
    );

    // Seed cache với SSR HTML để khỏi fetch lại khi quay về tab đầu
    cache[cacheKey(currentMonth, currentYear)] = grid.innerHTML;
    render();
})();
