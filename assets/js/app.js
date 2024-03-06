function hompageTourFilter() {
  $(document).on(
    "click",
    ".home .banner-search-tour-input-choose li",
    function (e) {
      let text = $(e.currentTarget).text();
      $(e.currentTarget)
        .closest(".banner-search-tour-input")
        .find(".banner-search-tour-input-label span")
        .text(text)
        .addClass("data");
      $(e.currentTarget).closest(".banner-search-tour-input-choose").css({
        visibility: "hidden",
        opacity: 0,
      });
    }
  );

  function submitFilter() {
    let start = $(
      ".banner-search-tour-input.start .banner-search-tour-input-label > span"
    ).text();
    let our_tour = $(
      ".banner-search-tour-input.our-tour .banner-search-tour-input-label > span"
    ).text();
    let number_day = $(
      ".banner-search-tour-input.number-day .banner-search-tour-input-label > span"
    ).text();
    let level = $(
      ".banner-search-tour-input.level .banner-search-tour-input-label > span"
    ).text();

    var data = {};

    if (start == "Choose start city") {
      data.start = "";
    } else {
      data.start = start;
    }

    if (our_tour == "Choose Our Tour") {
      data.our_tour = "";
    } else {
      data.our_tour = our_tour;
    }
    if (number_day == "Number of days") {
      data.day = "";
    } else {
      data.day = number_day;
    }
    if (level == "Tour level") {
      data.level = "";
    } else {
      data.level = level;
    }
    console.log(data);
    function encodeQueryData(data) {
      const ret = [];
      for (let d in data)
        ret.push(encodeURIComponent(d) + "=" + encodeURIComponent(data[d]));
      return ret.join("&");
    }

    const querystring = encodeQueryData(data);

    const searchParams = new URLSearchParams(data);
    window.location.href = `/tour?${querystring}`;
  }

  $(document).on("click", ".banner-button-search-tour", function () {
    submitFilter();
  });
}

function homepageDestinationFilter() {
  $ = jQuery;
  var ajaxSearchDes = function () {
    let discover = $(
      ".amazing-destinations-input-selected.discover > span"
    ).text();
    let trail_in = $(
      ".amazing-destinations-input-selected.trail-in > span"
    ).text();
    let exp = $(".amazing-destinations-input-selected.exp > span").text();

    // 		$('.swiper.amazingDestinationSwiper').fadeOut('1000');
    $.ajax({
      type: "POST",
      url: window.ajaxUrl,
      // 			async: false,
      dataType: "html", // add data type
      data: {
        action: "get_ajax_amazing_destination_home",
        discover: discover,
        trail_in: trail_in,
        exp: exp,
      },
      beforeSend: function () {
        document
          .querySelector(".amazingDestinationSwiper .loader")
          .classList.add("active");
      },
      success: function (response) {
        document
          .querySelector(".amazingDestinationSwiper .loader")
          .classList.remove("active");
        $(".swiper.amazingDestinationSwiper").replaceWith(response);

        var aDestinationSwiper = new Swiper(".amazingDestinationSwiper", {
          navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
          },
          pagination: {
            el: ".swiper-pagination",
            clickable: true,
          },
          breakpoints: {
            240: {
              slidesPerView: 1.1,
              spaceBetween: 16,
            },
            768: {
              slidesPerView: 3,
              spaceBetween: 0,
            },
          },
        });
      },
    });
    // 		$('.swiper.amazingDestinationSwiper').fadeIn('1000');
  };

  $(document).on("click", ".amazing-destinations-input ul li", () => {
    ajaxSearchDes();
    //         setTimeout(ajaxSearchDes, 500);
  });
}

function homepageJoinTourFilter() {
  var $ = jQuery;

  function getAvai($param) {
    $.ajax({
      type: "POST",
      url: window.ajaxUrl,
      dataType: "html", // add data type
      data: {
        action: "get_ajax_filter_join_tour_home",
        params: $param,
      },
      beforeSend: function () {
        document
          .querySelector(".tourToJoinSwiper .loader")
          .classList.add("active");
      },
      success: function (response) {
        document
          .querySelector(".tourToJoinSwiper .loader")
          .classList.remove("active");
        $(".swiper.tourToJoinSwiper").replaceWith(response);

        var tourToJoinSwiper = new Swiper(".tourToJoinSwiper", {
          navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
          },
          breakpoints: {
            240: {
              slidesPerView: 1.15,
              spaceBetween: 16,
            },
            768: {
              slidesPerView: 4,
              spaceBetween: 24,
            },
          },
        });

        //hover
        const tourInfoPopup = document.querySelectorAll(
          ".tourList-slide-info-img-hover"
        );
        const tourInfoPopupMb = document.querySelectorAll(
          ".tourList-slide-info-img-hover-mb"
        );

        const tourInfoContainer = document.querySelectorAll(
          ".tourList-swiper-info"
        );

        const seeDetailBtn = document.querySelectorAll(
          ".tour-item-btn>div:last-child"
        );

        if (window.innerWidth > 1024) {
          let tourInfoPopupOpen = [];
          seeDetailBtn.forEach((item, index) => {
            tourInfoPopupOpen[index] = false;
            item.addEventListener("click", () => {
              tourInfoContainer.forEach((item) => {
                item.style.zIndex = 10;
              });

              if (!tourInfoPopupOpen[index]) {
                tourInfoPopup[index].style.opacity = "1";

                for (let i = 0; i < seeDetailBtn.length; i++) {
                  if (i != index) {
                    tourInfoPopup[i].style.opacity = "0";
                  }
                }
                tourInfoPopupOpen[index] = true;
              } else {
                tourInfoPopup[index].style.opacity = "0";
                tourInfoPopupOpen[index] = false;
              }
            });
            item.addEventListener("mouseenter", () => {
              tourInfoPopup[index].style.opacity = "1";
              tourInfoContainer.forEach((item) => {
                item.style.zIndex = 10;
              });
              for (let i = 0; i < seeDetailBtn.length; i++) {
                if (i != index) {
                  tourInfoPopup[i].style.opacity = "0";
                  tourInfoContainer.forEach((item) => {
                    item.style.zIndex = 0;
                  });
                }
              }

              tourInfoContainer.forEach((item) => {
                item.style.zIndex = 10;
              });
            });
            item.addEventListener("mouseleave", () => {
              tourInfoPopup[index].style.opacity = "0";
              tourInfoPopupOpen[index] = false;

              tourInfoContainer.forEach((item) => {
                item.style.zIndex = 0;
              });

              tourInfoContainer.forEach((item) => {
                item.style.zIndex = 0;
              });
            });
          });
        } else if (window.innerWidth <= 1024) {
          Array.from(seeDetailBtn).forEach((item, index) => {
            item.addEventListener("click", () => {
              if (
                !tourInfoPopupMb[index].style.opacity ||
                tourInfoPopupMb[index].style.opacity == "0"
              ) {
                tourInfoPopupMb[index].style.opacity = 1;
                tourInfoPopupMb[index].style.zIndex = 1;
              } else {
                tourInfoPopupMb[index].style.opacity = 0;
                tourInfoPopupMb[index].style.zIndex = -1;
              }
            });
          });
        }
      },
    });
  }

  $(document).ready(function () {
    let year = $(".available-join-year.active").attr("year");
    let month = $(".available-join-time-item.active").attr("month");

    let params = {
      year: year,
      month: month,
    };

    getAvai(params);
  });

  $(document).on(
    "click",
    ".available-join-time-item, .available-join-year",
    function (e) {
      if ($(e.currentTarget).hasClass("active")) {
        return;
      }
      if ($(e.target).closest(".available-join-year").length) {
        let clickedPagination = $(e.target).closest(".available-join-year");
        $(".available-join-year").removeClass("active");
        clickedPagination.addClass("active");
        let year = $(e.currentTarget).attr("year");
        let month = $(".available-join-time-item.active").attr("month");
        let params = {
          year: year,
          month: month,
        };
        getAvai(params);
      } else if ($(e.target).closest(".available-join-time-item").length) {
        $(".available-join-time-item").removeClass("active");
        $(e.currentTarget).addClass("active");
        let month = $(e.currentTarget).attr("month");
        let year = $(".available-join-year.active").attr("year");
        let params = {
          year: year,
          month: month,
        };

        getAvai(params);
      }
    }
  );

  const d = new Date();

  let month = d.getMonth() + 1;
  let year = d.getFullYear();

  $(`.available-join-time-item`).removeClass("active");
  $(`.available-join-time-item[mon=${month}]`).addClass("active");

  $(`.available-join-year`).removeClass("active");
  $(`.available-join-year[year=${year}]`).addClass("active");
}
function compareOurBikePage() {
  let fillupData = function (pos, newID) {
    let selectedMoto = allMotor[newID];
    let bikeItem = $(`.bike-item[pos=${pos}]`);
    bikeItem.find("img.thumbnail").attr("src", selectedMoto.thumbnail);
    bikeItem.find(".name").html(selectedMoto.name);
    $(".infomation-compare-bottom .compare-index").each((index, item) => {
      let att = $(item).attr("attribute");
      if (
        selectedMoto["attribute"][att] !== undefined &&
        selectedMoto["attribute"][att]["value"] !== undefined
      ) {
        $(item)
          .find(`[pos="${[pos]}"]`)
          .html(selectedMoto["attribute"][att]["value"]);
      }
    });
  };

  $(document).on("click", ".bike-item .add_icon", function (e) {
    window.currentPos = $(e.currentTarget).closest(".bike-item").attr("pos");
  });

  $(document).on("click", ".bike-item .edit-btn", function (e) {
    window.currentPos = $(e.currentTarget).closest(".bike-item").attr("pos");
  });

  $(document).on("click", ".switch_item_box", function (e) {
    let motoId = $(e.currentTarget).attr("moto_id");
    fillupData(window.currentPos, motoId);
  });
}

function booktour() {
  $ = jQuery;
  $(document).ready(function () {
    $(".popup-booktour > form").submit(function (e) {
      if (e.preventDefault) {
        e.preventDefault();
      }
      alert("asddd");
    });
  });
}

function bookByTourItem() {
  var $ = jQuery;
  $(document).on("click", ".book-tour-by-item", function (e) {
    document.querySelector(".popup-booktour-with-tour").style.visibility =
      "visible";
    document.querySelector(".popup-booktour-with-tour").style.opacity = "1";
    const bookFormWithTourThumbnail1 = document.querySelector(
      ".book-form-with-tour .tourList-slide-info-img img"
    );
    const bookFormWithTourPrice1 = document.querySelector(
      ".book-form-with-tour .tour-item-price span"
    );
    const bookFormWithTourTitle1 = document.querySelector(
      ".book-form-with-tour .tourList-slide-info .tour-item-title a"
    );
    const bookFormWithTourDuration1 = document.querySelector(
      ".book-form-with-tour .tour-info-detail-item:nth-child(1) p span:last-child"
    );
    const bookFormWithTourDestination1 = document.querySelector(
      ".book-form-with-tour .tour-info-detail-item:nth-child(2) p span:last-child"
    );
    const bookFormWithTourTourLevel1 = document.querySelector(
      ".book-form-with-tour .tour-info-detail-item:nth-child(3) p span:last-child"
    );
    const bookFormWithTourHighlight1 = document.querySelector(
      ".book-form-with-tour .tour-booking-info-detail-item ul"
    );
    const bookFormWithTourDestinationList1 = document.querySelector(
      ".book-form-with-tour .tour-booking-info-detail-item ol"
    );
    const bookFormWithTourPickup1 = document.querySelector(
      ".book-form-with-tour .tour-booking-info-detail-item.pickup>p span"
    );
    const bookFormWithTourSuitableBikes1 = document.querySelector(
      ".book-form-with-tour .tour-booking-info-detail-item.suitable-bikes>p span"
    );

    const contactFormWithTourThumbnail1 = document.querySelector(
      ".contact-in-detail .tourList-slide-info-img img"
    );
    const contactFormWithTourPrice1 = document.querySelector(
      ".contact-in-detail .tour-item-price span"
    );
    const contactFormWithTourTitle1 = document.querySelector(
      ".contact-in-detail .tourList-slide-info .tour-item-title a"
    );
    const contactFormWithTourDuration1 = document.querySelector(
      ".contact-in-detail .tour-info-detail-item:nth-child(1) p span:last-child"
    );
    const contactFormWithTourDestination1 = document.querySelector(
      ".contact-in-detail .tour-info-detail-item:nth-child(2) p span:last-child"
    );
    const contactFormWithTourTourLevel1 = document.querySelector(
      ".contact-in-detail .tour-info-detail-item:nth-child(3) p span:last-child"
    );
    const contactFormWithTourHighlight1 = document.querySelector(
      ".contact-in-detail .tour-booking-info-detail-item ul"
    );
    const contactFormWithTourDestinationList1 = document.querySelector(
      ".contact-in-detail .tour-booking-info-detail-item ol"
    );
    const contactFormWithTourPickup1 = document.querySelector(
      ".contact-in-detail .tour-booking-info-detail-item.pickup>p span"
    );
    const contactFormWithTourSuitableBikes1 = document.querySelector(
      ".contact-in-detail .tour-booking-info-detail-item.suitable-bikes>p span"
    );

    const provisionalRight1 = document.querySelectorAll(
      ".provisional .provisional-right"
    );
    const bankServiceCharge1 = document.querySelectorAll(
      ".bank-service-charge .provisional-right"
    );
    let tourSlug = $(e.currentTarget).data("slug");
    $.ajax({
      type: "POST",
      url: window.ajaxUrl,
      data: {
        action: "get_tour_by_slug",
        tourSlug: tourSlug,
      },
      dataType: "json",
      beforeSend: function () {},
      success: function (response) {
        bookFormWithTourThumbnail1.src = `${response.thumbnail}`;
        bookFormWithTourTitle1.innerHTML = `${response.title}`;
        bookFormWithTourDuration1.innerHTML = `${response.duration}`;
        bookFormWithTourDestination1.innerHTML = `${response.shortDestination}`;
        bookFormWithTourTourLevel1.innerHTML = `${response.tourLevel}`;
        bookFormWithTourPrice1.innerHTML =
          response.price != "" ? `${response.price}$/Day` : "1000$/Day";
        bookFormWithTourHighlight1.innerHTML = "";
        bookFormWithTourDestinationList1.innerHTML = "";
        bookFormWithTourSuitableBikes1.innerHTML = "";
        if (Array.isArray(response.hightlight)) {
          response.hightlight.forEach((item, index) => {
            bookFormWithTourHighlight1.innerHTML += `<li><p>${item.content}</p></li>`;
          });
        }
        if (Array.isArray(response.destination)) {
          response.destination.forEach((item, index) => {
            bookFormWithTourDestinationList1.innerHTML += `<li><p>${item.title}</p></li>`;
          });
        }
        bookFormWithTourPickup1.innerHTML = `${response.pickupFrom}`;
        if (Array.isArray(response.motor)) {
          response.motor.forEach((item, index) => {
            bookFormWithTourSuitableBikes1.innerHTML += `${item.post_title}&nbsp;`;
          });
        }

        contactFormWithTourThumbnail1.src = `${response.thumbnail}`;
        contactFormWithTourTitle1.innerHTML = `${response.title}`;
        contactFormWithTourDuration1.innerHTML = `${response.duration}`;
        contactFormWithTourDestination1.innerHTML = `${response.shortDestination}`;
        contactFormWithTourTourLevel1.innerHTML = `${response.tourLevel}`;
        contactFormWithTourPrice1.innerHTML =
          response.price != "" ? `${response.price}$/Day` : "1000$/Day";
        contactFormWithTourHighlight1.innerHTML = "";
        contactFormWithTourDestinationList1.innerHTML = "";
        contactFormWithTourSuitableBikes1.innerHTML = "";
        if (Array.isArray(response.hightlight)) {
          response.hightlight.forEach((item, index) => {
            contactFormWithTourHighlight1.innerHTML += `<li><p>${item.content}</p></li>`;
          });
        }
        if (Array.isArray(response.destination)) {
          response.destination.forEach((item, index) => {
            contactFormWithTourDestinationList1.innerHTML += `<li><p>${item.title}</p></li>`;
          });
        }
        contactFormWithTourPickup1.innerHTML = `${response.pickupFrom}`;
        if (Array.isArray(response.motor)) {
          response.motor.forEach((item, index) => {
            contactFormWithTourSuitableBikes1.innerHTML += `${item.post_title}&nbsp;`;
          });
        }

        document.querySelector(
          ".book-form-with-tour .book-form-tour-confirm table tbody>tr:nth-child(7)>td"
        ).innerText = response.duration;
        document.querySelector(
          ".book-form-with-tour .book-form-tour-confirm table tbody>tr:nth-child(8)>td"
        ).innerText = response.tourLevel;
        const destinationFromTo1 = response.shortDestination;
        const desSplit1 = destinationFromTo1.split("-");
        document.querySelector(
          ".book-form-with-tour select[name='start-city']"
        ).options[0].text = desSplit1[0];
        document.querySelector(
          ".book-form-with-tour select[name='end-city']"
        ).options[0].text = desSplit1[1];
        document.querySelector(
          ".book-form-with-tour tr:nth-child(4) td span:nth-child(1)"
        ).innerText = desSplit1[0];
        document.querySelector(
          ".book-form-with-tour tr:nth-child(4) td span:nth-child(2)"
        ).innerText = desSplit1[1];

        let bikeArray1 = [];

        for (let i = 0; i < response.motorList.length; i++) {
          bikeArray1.push({
            one: response.motorList[i].one_rider,
            two: response.motorList[i].two_rider,
            three: response.motorList[i].three_rider,
            morethanthree: response.motorList[i].more_than_three_rider,
          });
        }

        const durationDetail1 = response.duration;
        const durationDetailDayArray1 = durationDetail1.split(" ");
        let dayDetail1 = 0;
        if (durationDetailDayArray1[0])
          dayDetail1 = parseInt(durationDetailDayArray1[0]);
        const provisional1 = document.querySelector(
          ".book-form-with-tour .provisional .provisional-right>p .dollar-price"
        );
        const bankCharge1 = document.querySelector(
          ".book-form-with-tour .bank-service-charge .provisional-right>p .dollar-price"
        );
        const totalAmount1 = document.querySelector(
          ".book-form-with-tour .total-amount-result-right .dollar-price"
        );
        const groupRiderDe = document.querySelector(
          ".popup-booktour-with-tour .group-riders-input-number:first-child"
        );
        let totalPrice1 = 0;
        let minPrice1 = 0;
        if (bikeArray1[0].one) {
          minPrice1 = bikeArray1[0].one;
        }
        for (let i = 0; i < bikeArray1.length; i++) {
          if (minPrice1 > bikeArray1[i].one) {
            minPrice1 = bikeArray1[i].one;
          }
        }
        const riderN1 = document.querySelector(
          ".popup-booktour-with-tour .group-riders-input-number:first-child"
        );
        const riderN2 = document.querySelector(
          ".popup-booktour-with-tour .group-riders-input-number:nth-child(2)"
        );
        const riderN3 = document.querySelector(
          ".popup-booktour-with-tour .group-riders-input-number:nth-child(3)"
        );
        const riderN4 = document.querySelector(
          ".popup-booktour-with-tour .group-riders-input-number:nth-child(6)"
        );
        riderN1.dataset.priceonerider = bikeArray1[0].one;
        riderN1.dataset.pricetworiders = bikeArray1[0].two;
        riderN1.dataset.pricethreeriders = bikeArray1[0].three;
        riderN1.dataset.pricemorethanthreeriders = bikeArray1[0].morethanthree;
        riderN2.dataset.priceonerider = bikeArray1[1].one;
        riderN2.dataset.pricetworiders = bikeArray1[1].two;
        riderN2.dataset.pricethreeriders = bikeArray1[1].three;
        riderN2.dataset.pricemorethanthreeriders = bikeArray1[1].morethanthree;
        riderN3.dataset.priceonerider = bikeArray1[2].one;
        riderN3.dataset.pricetworiders = bikeArray1[2].two;
        riderN3.dataset.pricethreeriders = bikeArray1[2].three;
        riderN3.dataset.pricemorethanthreeriders = bikeArray1[2].morethanthree;
        const ridersAll1 = document.querySelectorAll(
          ".popup-booktour-with-tour .group-riders-input-number"
        );
        for (let i = 0; i <= 2; i++) {
          if (minPrice1 == ridersAll1[i].dataset.priceonerider) {
            ridersAll1[i].querySelector("input").value = "1";
            totalPrice1 = parseInt(ridersAll1[i].dataset.priceonerider);
            const proVnd1 = totalPrice1 * dayDetail1;
            const bankVnd1 = (totalPrice1 * 0.035 * dayDetail1).toFixed(2);
            const totalVnd1 = (
              (totalPrice1 + totalPrice1 * 0.035) *
              dayDetail1
            ).toFixed(2);
            provisional1.innerText = String(totalPrice1 * dayDetail1);
            bankCharge1.innerText = String(
              (totalPrice1 * 0.035 * dayDetail1).toFixed(2)
            );
            totalAmount1.innerText = String(
              ((totalPrice1 + totalPrice1 * 0.035) * dayDetail1).toFixed(2)
            );
            document.querySelector(
              `.book-form-tour-confirm tr:nth-child(9) span:nth-child(${
                2 * i + 1
              })`
            ).innerText = "(x1)";
            document.querySelector(
              '.popup-booktour-with-tour input[name="group-riders4"]'
            ).max = 1;
            document.querySelector("input[name='usd-hidden']").value = (
              (totalPrice1 + totalPrice1 * 0.035) *
              dayDetail1
            ).toFixed(2);
            document.querySelector("input[name='usd-deposit-hidden']").value =
              "200";
            convertCurrency1(proVnd1, bankVnd1, totalVnd1);

            break;
          }
        }

        function convertCurrency1(p, b, t) {
          const usdProviAmount = p;
          const usdBankAmount = b;
          const usdTotalAmount = t;
          const apiKey = "9e03d394811f9fdec0f34fe8"; // Replace with your Open Exchange Rates API key
          const apiUrl = `https://open.er-api.com/v6/latest/USD?app_id=${apiKey}`;

          fetch(apiUrl)
            .then((response) => response.json())
            .then((data) => {
              const vndRate = data.rates.VND;
              const convertedProviAmount = (usdProviAmount * vndRate).toFixed(
                0
              );
              const convertedBankAmount = (usdBankAmount * vndRate).toFixed(0);
              const convertedTotalAmount = (usdTotalAmount * vndRate).toFixed(
                0
              );
              document.querySelector(
                ".provisional .vietnammese-price"
              ).innerText = `${convertedProviAmount}`;
              document.querySelector(
                ".bank-service-charge .vietnammese-price"
              ).innerText = `${convertedBankAmount}`;
              document.querySelector(
                ".total-amount-result .vietnammese-price"
              ).innerText = `${convertedTotalAmount}`;
              document.querySelector("input[name='vnd-hidden']").value = (
                usdTotalAmount * vndRate
              ).toFixed(0);
              document.querySelector("input[name='vnd-deposit-hidden']").value =
                (200 * vndRate).toFixed(0);
            })
            .catch((error) => {
              console.error("Error fetching data:", error);
            });
        }

        const priceChange1 = () => {
          const inputRider1 = document.querySelector(
            ".popup-booktour-with-tour .group-riders-button-minus1 ~ span input"
          );
          const inputRider2 = document.querySelector(
            ".popup-booktour-with-tour .group-riders-button-minus2 ~ span input"
          );
          const inputRider3 = document.querySelector(
            ".popup-booktour-with-tour .group-riders-button-minus3 ~ span input"
          );
          const inputRider4 = document.querySelector(
            ".popup-booktour-with-tour .group-riders-button-minus4 ~ span input"
          );
          const totalPax = document.querySelector(
            ".popup-booktour-with-tour .total-pax .total-pax-number p>span:first-child"
          ).innerText;
          const numberRider =
            parseInt(inputRider1.value) +
            parseInt(inputRider2.value) +
            parseInt(inputRider3.value);
          const pavillionCheck = [];
          let minNew = 0;
          totalPrice1 = 0;
          for (let i = 0; i <= 2; i++) {
            if (ridersAll1[i].querySelector("input").value != 0) {
              for (
                let j = 0;
                j < ridersAll1[i].querySelector("input").value;
                j++
              ) {
                pavillionCheck.push(
                  parseInt(ridersAll1[i].dataset.priceonerider / 2)
                );
              }
            }
          }
          pavillionCheck.sort(function (a, b) {
            return a - b;
          });

          for (let i = 0; i <= 2; i++) {
            if (ridersAll1[i].querySelector("input").value == 0) {
              totalPrice1 = totalPrice1;
            } else if (ridersAll1[i].querySelector("input").value == 1) {
              totalPrice1 =
                totalPrice1 + parseInt(ridersAll1[i].dataset.priceonerider);
            } else if (ridersAll1[i].querySelector("input").value == 2) {
              totalPrice1 =
                totalPrice1 + parseInt(ridersAll1[i].dataset.pricetworiders);
            } else if (ridersAll1[i].querySelector("input").value == 3) {
              totalPrice1 =
                totalPrice1 + parseInt(ridersAll1[i].dataset.pricethreeriders);
            } else {
              totalPrice1 =
                totalPrice1 +
                parseInt(ridersAll1[i].dataset.pricemorethanthreeriders);
            }
          }
          for (let i = 0; i < ridersAll1[3].querySelector("input").value; i++) {
            totalPrice1 = totalPrice1 + pavillionCheck[i];
          }

          if (
            document.querySelector(
              ".popup-booktour-with-tour table tr:nth-child(10) td"
            ).innerText == "Yes"
          ) {
            const proVnd = (totalPrice1 + 150) * dayDetail1;
            const bankVnd = ((totalPrice1 + 150) * 0.035 * dayDetail1).toFixed(
              2
            );
            const totalVnd = (
              (totalPrice1 + 150 + (totalPrice1 + 150) * 0.035) *
              dayDetail1
            ).toFixed(2);
            provisional1.innerText = String((totalPrice1 + 150) * dayDetail1);
            bankCharge1.innerText = String(
              ((totalPrice1 + 150) * 0.035 * dayDetail1).toFixed(2)
            );
            totalAmount1.innerText = String(
              (
                (totalPrice1 + 150 + (totalPrice1 + 150) * 0.035) *
                dayDetail1
              ).toFixed(2)
            );
            document.querySelector("input[name='usd-hidden']").value = (
              (totalPrice1 + 150 + (totalPrice1 + 150) * 0.035) *
              dayDetail1
            ).toFixed(2);
            convertCurrency1(proVnd, bankVnd, totalVnd);
          } else {
            const proVnd = totalPrice1 * dayDetail1;
            const bankVnd = (totalPrice1 * 0.035 * dayDetail1).toFixed(2);
            const totalVnd = (
              (totalPrice1 + totalPrice1 * 0.035) *
              dayDetail1
            ).toFixed(2);
            provisional1.innerText = String(totalPrice1 * dayDetail1);
            bankCharge1.innerText = String(
              (totalPrice1 * 0.035 * dayDetail1).toFixed(2)
            );
            totalAmount1.innerText = String(
              ((totalPrice1 + totalPrice1 * 0.035) * dayDetail1).toFixed(2)
            );
            document.querySelector("input[name='usd-hidden']").value = (
              (totalPrice1 + totalPrice1 * 0.035) *
              dayDetail1
            ).toFixed(2);
            convertCurrency1(proVnd, bankVnd, totalVnd);
          }
          document.querySelector(
            '.popup-booktour-with-tour input[name="group-riders4"]'
          ).max = numberRider;
        };
        document
          .querySelector(".popup-booktour-with-tour .group-riders-button-plus1")
          .addEventListener("click", (e) => {
            e.preventDefault();
            priceChange1();
          });
        document
          .querySelector(".popup-booktour-with-tour .group-riders-button-plus2")
          .addEventListener("click", (e) => {
            e.preventDefault();
            priceChange1();
          });
        document
          .querySelector(".popup-booktour-with-tour .group-riders-button-plus3")
          .addEventListener("click", (e) => {
            e.preventDefault();
            priceChange1();
          });
        document
          .querySelector(".popup-booktour-with-tour .group-riders-button-plus4")
          .addEventListener("click", (e) => {
            e.preventDefault();
            priceChange1();
          });
        document
          .querySelector(
            ".popup-booktour-with-tour .group-riders-button-minus1"
          )
          .addEventListener("click", (e) => {
            e.preventDefault();
            priceChange1();
          });
        document
          .querySelector(
            ".popup-booktour-with-tour .group-riders-button-minus2"
          )
          .addEventListener("click", (e) => {
            e.preventDefault();
            priceChange1();
          });
        document
          .querySelector(
            ".popup-booktour-with-tour .group-riders-button-minus3"
          )
          .addEventListener("click", (e) => {
            e.preventDefault();
            priceChange1();
          });
        document
          .querySelector(
            ".popup-booktour-with-tour .group-riders-button-minus4"
          )
          .addEventListener("click", (e) => {
            e.preventDefault();
            priceChange1();
          });

        const fromDate1 = document.querySelector(
          ".popup-booktour-with-tour input[name='departure-date']"
        );
        const toDate1 = document.querySelector(
          ".popup-booktour-with-tour input[name='end-date']"
        );
        const currentDateNew1 = new Date();
        fromDate1.value = currentDateNew1.toISOString().split("T")[0];
        fromDate1.min = currentDateNew1.toISOString().split("T")[0];

        const fiveDaysLater1 = new Date(currentDateNew1);
        fiveDaysLater1.setDate(currentDateNew1.getDate() + dayDetail1);
        toDate1.value = fiveDaysLater1.toISOString().split("T")[0];
        toDate1.min = fiveDaysLater1.toISOString().split("T")[0];
        document.querySelector(
          ".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(5) td"
        ).innerText = `${fromDate1.value}`;
        document.querySelector(
          ".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(6) td"
        ).innerText = `${toDate1.value}`;

        fromDate1.addEventListener("change", function () {
          const fiveDaysLater1 = new Date(this.value);
          fiveDaysLater1.setDate(fiveDaysLater.getDate() + dayDetail1);
          toDate1.value = fiveDaysLater.toISOString().split("T")[0];
          document.querySelector(
            ".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(6) td"
          ).innerText = `${toDate1.value}`;
        });

        toDate1.addEventListener("change", function () {
          const fiveDaysBefore = new Date(this.value);
          fiveDaysBefore.setDate(fiveDaysBefore.getDate() - dayDetail1);
          fromDate1.value = fiveDaysBefore.toISOString().split("T")[0];
          document.querySelector(
            ".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(5) td"
          ).innerText = `${fromDate.value}`;
        });

        document
          .querySelectorAll(
            ".popup-booktour-with-tour .book-tour-form-type input[name='confirm-radio']"
          )
          .forEach((item) => {
            item.addEventListener("change", () => {
              priceChange1();
            });
          });

        document.querySelector(
          ".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(2) td span:first-child"
        ).innerText = "1";
        document.querySelector(
          ".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(10) td"
        ).innerText = "No";
        document.querySelector(
          ".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(1) td"
        ).innerText = response.title;
        // 		console.log(response.title)
      },
    });
  });
}

jQuery(document).ready(function () {
  window.$ = jQuery;
  hompageTourFilter();
  homepageDestinationFilter();
  homepageJoinTourFilter();
  compareOurBikePage();
  booktour();
  bookByTourItem();
});
