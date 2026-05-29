function loadScript(url, callback) {
    var script = document.createElement("script");
    script.type = "text/javascript";
    script.src = url;
    script.onload = callback;
    document.head.appendChild(script);
}

function initializeSwiper() {
    new Swiper(".swiperDiscount", {
        navigation: {
            nextEl: ".swiper-button-next-dis",
            prevEl: ".swiper-button-prev-dis",
        },
        spaceBetween: 18,
        slidesPerView: 2,
        pagination: {
            el: ".swiper-pagination-dis",
        },
        slidesPerGroup: 2,
    });
}

function initializeEventListeners() {
    let flagDis = false;
    const discountBtn = document.querySelector(".discount-animate");
    const popupDis = document.querySelector("#popUp-discount");
    const btnCloseDis = document.querySelector(
        "#popUp-discount .close-discount"
    );

    if (popupDis && btnCloseDis) {
        discountBtn.addEventListener("click", () => {
            if (!flagDis) {
                popupDis.style.transform = "translateY(0)";
                flagDis = true;
            }
        });

        window.addEventListener("click", (e) => {
            if (
                flagDis &&
                !popupDis.contains(e.target) &&
                !discountBtn.contains(e.target)
            ) {
                flagDis = false;
                popupDis.style.transform = "translateY(100%)";
            }
        });

        btnCloseDis.addEventListener("click", () => {
            if (flagDis) {
                flagDis = false;
                popupDis.style.transform = "translateY(100%)";
            }
        });
    }

    const searchMenu = document.querySelector(".menu-search");
    const headerSearch = document.querySelector(".header-search");
    const boxSearchPc = document.querySelector("#navbar-header > .searchPc");
    const closeBoxPc = document.querySelector("#navbar-header > div .closeBox");

    if (searchMenu) {
        const searchValueMb = searchMenu.querySelector("input");

        searchValueMb.addEventListener("keypress", (event) => {
            if (event.key === "Enter") {
                performSearch(searchValueMb.value);
            }
        });

        searchMenu.addEventListener("click", () => {
            performSearch(searchValueMb.value);
        });
    }

    if (headerSearch) {
        headerSearch.addEventListener("click", () => {
            if (boxSearchPc) {
                boxSearchPc.style.opacity = "1";
                boxSearchPc.style.visibility = "visible";
                boxSearchPc.style.zIndex = "99";
            }
        });
    }

    if (closeBoxPc) {
        closeBoxPc.addEventListener("click", () => {
            if (boxSearchPc) {
                boxSearchPc.style.opacity = "0";
                boxSearchPc.style.visibility = "hidden";
                boxSearchPc.style.zIndex = "-1";
            }
        });
    }

    if (boxSearchPc) {
        const searchValuePc = boxSearchPc.querySelector("input");
        searchValuePc.addEventListener("keypress", (event) => {
            if (event.key === "Enter") {
                performSearch(searchValuePc.value);
            }
        });
    }

    function performSearch(searchValue) {
        searchValue = searchValue.trim();
        if (searchValue !== "") {
            window.location.href = `/?s=${encodeURIComponent(searchValue)}`;
        }
    }

    // Popup form submission handling
    const showPop = () => {
        const overlayEl = document.querySelector(".hostel-form-overlay");
        const notifiEl = document.querySelector(".hostel__noti");
        if (notifiEl) {
            notifiEl
                .querySelector("img:last-child")
                .addEventListener("click", () => {
                    overlayEl.classList.remove("active");
                    notifiEl.classList.remove("active");
                });
        }
        overlayEl.classList.add("active");
        notifiEl.classList.add("active");
        setTimeout(() => {
            overlayEl.classList.remove("active");
            notifiEl.classList.remove("active");
        }, 5000);
    };

    const formEl = document.querySelector(".contact-in-detail form");
    if (formEl) {
        formEl.addEventListener("wpcf7mailsent", () => {
            showPop();
        });
    }

    // Add other form event listeners as needed...
}
function loadScript(url, callback) {
    var script = document.createElement("script");
    script.type = "text/javascript";
    script.src = url;
    script.onload = callback;
    document.head.appendChild(script);
}

function initializeSwiper() {
    new Swiper(".swiperDiscount", {
        navigation: {
            nextEl: ".swiper-button-next-dis",
            prevEl: ".swiper-button-prev-dis",
        },
        spaceBetween: 18,
        slidesPerView: 2,
        pagination: {
            el: ".swiper-pagination-dis",
        },
        slidesPerGroup: 2,
    });
}

function initializeEventListeners() {
    let flagDis = false;
    const discountBtn = document.querySelector(".discount-animate");
    const popupDis = document.querySelector("#popUp-discount");
    const btnCloseDis = document.querySelector(
        "#popUp-discount .close-discount"
    );

    if (popupDis && btnCloseDis && discountBtn) {
        discountBtn.addEventListener("click", () => {
            if (!flagDis) {
                popupDis.style.transform = "translateY(0)";
                flagDis = true;
            }
        });

        window.addEventListener("click", (e) => {
            if (
                flagDis &&
                !popupDis.contains(e.target) &&
                !discountBtn.contains(e.target)
            ) {
                flagDis = false;
                popupDis.style.transform = "translateY(100%)";
            }
        });

        btnCloseDis.addEventListener("click", () => {
            if (flagDis) {
                flagDis = false;
                popupDis.style.transform = "translateY(100%)";
            }
        });
    }

    const searchMenu = document.querySelector(".menu-search");
    const headerSearch = document.querySelector(".header-search");
    const boxSearchPc = document.querySelector("#navbar-header > .searchPc");
    const closeBoxPc = document.querySelector("#navbar-header > div .closeBox");

    if (searchMenu) {
        const searchValueMb = searchMenu.querySelector("input");

        searchValueMb.addEventListener("keypress", (event) => {
            if (event.key === "Enter") {
                performSearch(searchValueMb.value);
            }
        });

        searchMenu.addEventListener("click", () => {
            performSearch(searchValueMb.value);
        });
    }

    if (headerSearch) {
        headerSearch.addEventListener("click", () => {
            if (boxSearchPc) {
                boxSearchPc.style.opacity = "1";
                boxSearchPc.style.visibility = "visible";
                boxSearchPc.style.zIndex = "99";
            }
        });
    }

    if (closeBoxPc) {
        closeBoxPc.addEventListener("click", () => {
            if (boxSearchPc) {
                boxSearchPc.style.opacity = "0";
                boxSearchPc.style.visibility = "hidden";
                boxSearchPc.style.zIndex = "-1";
            }
        });
    }

    if (boxSearchPc) {
        const searchValuePc = boxSearchPc.querySelector("input");
        searchValuePc.addEventListener("keypress", (event) => {
            if (event.key === "Enter") {
                performSearch(searchValuePc.value);
            }
        });
    }

    function performSearch(searchValue) {
        searchValue = searchValue.trim();
        if (searchValue !== "") {
            window.location.href = `/?s=${encodeURIComponent(searchValue)}`;
        }
    }

    // Popup form submission handling
    //    popup gửi form thành công
    const showPop = () => {
        const overlayEl = document.querySelector(".hostel-form-overlay");
        const notifiEl = document.querySelector(".hostel__noti");
        notifiEl
            ?.querySelector("img:last-child")
            .addEventListener("click", (e) => {
                overlayEl.classList.remove("active");
                notifiEl.classList.remove("active");
            });
        overlayEl.classList.add("active");
        notifiEl.classList.add("active");
        setTimeout(() => {
            overlayEl.classList.remove("active");
            notifiEl.classList.remove("active");
        }, 5000);
    };

    const formEl = document.querySelector(".contact-in-detail form");
    const formStillNeedInfo = document.querySelector("#wpcf7-f2469-o3 form");
    const popupDefaultNeedMore = document.querySelector(
        "#wpcf7-f2469-o3 .wpcf7-response-output"
    );
    const loadingBookOverlay = document.querySelector(
        ".popup-booktour-with-tour .payment .loader"
    );
    const buttonFormBook = document.querySelectorAll(
        ".book-form-tour-confirm .payment button"
    );
    buttonFormBook.forEach((item, index) => {
        item.addEventListener("click", () => {
            if (loadingBookOverlay) {
                loadingBookOverlay.style.display = "block";
            }
        });
    });
    formStillNeedInfo.addEventListener("wpcf7invalid", () => {
        popupDefaultNeedMore.style.opacity = "1";
        popupDefaultNeedMore.style.transform = "translateY(0%)";
        setTimeout(() => {
            popupDefaultNeedMore.style.transform = "translateY(-3000%)";
            popupDefaultNeedMore.style.opacity = "0";
        }, 2000);
    });
    formEl.addEventListener(
        "wpcf7mailsent",
        function (event) {
            if (popupDefaultNeedMore) {
                popupDefaultNeedMore.style.display = "none";
            }
            showPop();
        },
        false
    );

    // 		xử lý popup thông báo khi submit form book tour
    const formBookT = document.querySelector(
        ".popup-booktour-with-tour #wpcf7-f2468-o3 > form"
    );
    const popupFormBookT = document.querySelector(
        ".popup-booktour-with-tour #wpcf7-f2468-o3 > form .wpcf7-response-output"
    );
    if (formBookT && popupFormBookT) {
        formBookT.addEventListener("wpcf7invalid", () => {
            popupFormBookT.style.transform = "translateY(0%)";
            setTimeout(() => {
                popupFormBookT.style.transform = "translateY(-3000%)";
            }, 2000);
        });
    }

    //  Xử lý popup thông báo khi submit form customize

    const formCustomize = document.querySelector(
        ".popup-booktour #wpcf7-f402-o1 > form"
    );
    const popupFormCustomize = document.querySelector(
        ".popup-booktour #wpcf7-f402-o1 > form .wpcf7-response-output"
    );
    const listContentTable = document.querySelectorAll(
        "#wpcf7-f402-o1 .book-form-tour-confirm td"
    );
    const listTd = Array.from(listContentTable).filter(
        (_, index) =>
            index !== 1 &&
            index !== 11 &&
            index !== 2 &&
            index !== 3 &&
            index !== 13
    );
    const tdPax = document.querySelectorAll(
        "#wpcf7-f402-o1 .book-form-tour-confirm tr:nth-child(2) td p span"
    );
    const tdContact = document.querySelectorAll(
        "#wpcf7-f402-o1 .book-form-tour-confirm tr:nth-child(3) td p span"
    );
    const tdCity = document.querySelectorAll(
        "#wpcf7-f402-o1 .book-form-tour-confirm tr:nth-child(4) td p span"
    );
    const tdBikes = document.querySelectorAll(
        "#wpcf7-f402-o1 .book-form-tour-confirm tr:nth-child(12) td p span"
    );
    const listSpanPax = Array.from(tdPax).filter(
        (_, index) => index === 2 || index === 0
    );
    const listSpanBike = Array.from(tdBikes).filter(
        (_, index) => index !== 0 && index !== 2 && index !== 4
    );
    const listContentClear = listTd
        .concat(listSpanPax)
        .concat(listSpanBike)
        .concat(Array.from(tdContact))
        .concat(Array.from(tdCity));
    if (formCustomize && popupFormCustomize) {
        formCustomize.addEventListener("wpcf7invalid", () => {
            popupFormCustomize.style.transform = "translateY(0%)";
            setTimeout(() => {
                popupFormCustomize.style.transform = "translateY(-3000%)";
            }, 2000);
        });
        formCustomize.addEventListener("wpcf7mailsent", () => {
            popupFormCustomize.style.transform = "translateY(-3000%)";
            showPop();
            listContentClear.forEach((item) => {
                item.textContent = "";
            });
            document.querySelector(
                "#wpcf7-f402-o1 .total-number-riders .number-rider"
            ).textContent = "0 rider";
            document.querySelector(
                "#wpcf7-f402-o1 .total-pax .total-pax-number span:first-child"
            ).textContent = "0";
            document.querySelector(
                "#wpcf7-f402-o1 .book-form-tour-confirm tr:nth-child(14) td div"
            ).textContent = "";
        });

        const closeCtm = document.querySelector(
            "#wpcf7-f402-o1 input[type='reset']"
        );
        if (closeCtm) {
            closeCtm.addEventListener("click", () => {
                listContentClear.forEach((item) => {
                    item.textContent = "";
                });
                document.querySelector(
                    "#wpcf7-f402-o1 .total-number-riders .number-rider"
                ).textContent = "0 rider";
                document.querySelector(
                    "#wpcf7-f402-o1 .total-pax .total-pax-number span:first-child"
                ).textContent = "0";
                document.querySelector(
                    "#wpcf7-f402-o1 .book-form-tour-confirm tr:nth-child(14) td div"
                ).textContent = "";
                const popUpCtm = document.querySelector(".popup-booktour");
                if (popUpCtm) {
                    popUpCtm.style.visibility = "hidden";
                    popUpCtm.style.opacity = "0";
                }
            });
        }
    }

    const closeStill = document.querySelector(
        "#wpcf7-f2469-o3 input[type='reset']"
    );
    if (closeStill) {
        closeStill.addEventListener("click", () => {
            const popupBookWt = document.querySelector(
                ".popup-booktour-with-tour"
            );
            if (popupBookWt) {
                popupBookWt.style.visibility = "hidden";
                popupBookWt.style.opacity = "0";
            }
        });
    }

    const closeReadyBook = document.querySelector(
        "#wpcf7-f2468-o2 input[type='reset']"
    );
    if (closeReadyBook) {
        closeReadyBook.addEventListener("click", () => {
            const popupBookWt = document.querySelector(
                ".popup-booktour-with-tour"
            );
            clearTableBook();
            if (popupBookWt) {
                popupBookWt.style.visibility = "hidden";
                popupBookWt.style.opacity = "0";
            }
            document.querySelector(
                "#wpcf7-f2468-o2 .total-pax .total-pax-number span:first-child"
            ).textContent = "0";
            document.querySelector(
                "#wpcf7-f2468-o2 table tr:first-child td"
            ).textContent = "";
        });
    }
    // Clear Form book tour
    const formBookTour = document.querySelector(
        ".popup-booktour-with-tour #wpcf7-f2468-o2 > form"
    );
    const popupFormBook = document.querySelector(
        ".popup-booktour-with-tour #wpcf7-f2468-o2 > form .wpcf7-response-output"
    );
    const overlayBookMb = document.querySelector(
        "#wpcf7-f2468-o2 .overlay_error"
    );
    clearTableBook = () => {
        const listContentTableBook = document.querySelectorAll(
            "#wpcf7-f2468-o2 .book-form-tour-confirm td"
        );
        const listTdBook = document.querySelector(
            "#wpcf7-f2468-o2 .book-form-tour-confirm tr:last-child td div"
        );
        const tdPaxBook = document.querySelectorAll(
            "#wpcf7-f2468-o2 .book-form-tour-confirm tr:nth-child(2) td p span"
        );
        const tdContactBook = document.querySelectorAll(
            "#wpcf7-f2468-o2 .book-form-tour-confirm tr:nth-child(3) td p span"
        );
        const tdBikesBook = document.querySelectorAll(
            "#wpcf7-f2468-o2 .book-form-tour-confirm tr:nth-child(9) td p span"
        );
        const listSpanPaxBook = Array.from(tdPaxBook).filter(
            (_, index) => index !== 1 && index !== 3
        );
        const listSpanBikeBook = Array.from(tdBikesBook).filter(
            (_, index) => index !== 0 && index !== 2 && index !== 4
        );
        const listContentClearBook = Array.from(tdContactBook)
            .concat(listSpanPaxBook)
            .concat(listSpanBikeBook);
        const inputNameBook = document.querySelector(
            '#wpcf7-f2468-o2 input[name="fullname"]'
        );
        const inputPhoneBook = document.querySelector(
            '#wpcf7-f2468-o2 input[name="book-tel"]'
        );
        const inputEmailBook = document.querySelector(
            '#wpcf7-f2468-o2 input[name="book-email"]'
        );
        const inputCountryBook = document.querySelector(
            '#wpcf7-f2468-o2 input[name="Country of residence"]'
        );
        const textAreaBook = document.querySelector(
            '#wpcf7-f2468-o2 textarea[name="book-message"]'
        );
        const inputBikeBook = document.querySelectorAll(
            '#wpcf7-f2468-o2 input[type="number"]'
        );
        const moneyBook = document.querySelectorAll(
            ".book-form-with-tour .provisional-right span"
        );
        const totalMoneyBook = document.querySelectorAll(
            ".book-form-with-tour .total-amount-result-right span"
        );
        const totalRiderBook = document.querySelector(
            "#wpcf7-f2468-o2 .total-number-riders .number-rider"
        );
        if (formBookTour && popupFormBook) {
            if (totalRiderBook) {
                totalRiderBook.textContent = "0 rider";
            }
            if (listTdBook) {
                listTdBook.textContent = "";
            }
            listContentClearBook.forEach((item, index) => {
                item.textContent = "";
            });
            if (inputNameBook) {
                inputNameBook.value = "";
            }
            if (inputPhoneBook) {
                inputPhoneBook.value = "";
            }
            if (inputEmailBook) {
                inputEmailBook.value = "";
            }
            if (inputCountryBook) {
                inputCountryBook.value = "";
            }
            if (textAreaBook) {
                textAreaBook.value = "";
            }
            if (inputBikeBook) {
                inputBikeBook.forEach((item) => {
                    item.value = 0;
                });
            }
            if (moneyBook && totalMoneyBook) {
                moneyBook.forEach((item) => {
                    item.textContent = "0";
                });
                totalMoneyBook.forEach((item) => {
                    item.textContent = "0";
                });
            }
        }
    };
    if (formBookTour && popupFormBook) {
        formBookTour.addEventListener("wpcf7invalid", () => {
            if (overlayBookMb) {
                overlayBookMb.style.opacity = "1";
                overlayBookMb.style.visibility = "visible";
            }
            popupFormBook.style.transform = "translateY(0%)";
            loadingBookOverlay.style.display = "none";
            setTimeout(() => {
                popupFormBook.style.transform = "translateY(-3000%)";
            }, 2000);
        });
        formBookTour.addEventListener("wpcf7mailsent", () => {
            popupFormBook.style.transform = "translateY(-3000%)";
            listContentClearBook.forEach((item) => {
                item.textContent = "";
            });
        });
    }

    // Add other form event listeners as needed...
}

// Check window width and load scripts accordingly
if (window.innerWidth > 767) {
    // Load Swiper script for PC and initialize
    loadScript(
        "https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js",
        () => {
            initializeSwiper();
            initializeEventListeners();
        }
    );
} else {
    // Load Swiper script for mobile and initialize on user interaction
    const mobileRunScript = () => {
        loadScript(
            "https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js",
            () => {
                initializeSwiper();
                initializeEventListeners();
            }
        );
        window.removeEventListener("click", mobileRunScript);
        window.removeEventListener("keydown", mobileRunScript);
        window.removeEventListener("mousemove", mobileRunScript);
        window.removeEventListener("scroll", mobileRunScript);
    };

    window.addEventListener("click", mobileRunScript);
    window.addEventListener("keydown", mobileRunScript);
    window.addEventListener("mousemove", mobileRunScript);
    window.addEventListener("scroll", mobileRunScript);
}
