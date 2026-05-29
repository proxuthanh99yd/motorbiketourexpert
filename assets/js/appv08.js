function hompageTourFilter() {
  $(document).on(
    "click",
    ".home .banner-search-tour-input-choose li",
    function (e) {
      let text = $(e.currentTarget).text();
      let nameSearch = $(e.currentTarget).attr('value-data')
      $(e.currentTarget)
        .closest(".banner-search-tour-input")
        .find(".banner-search-tour-input-label span")
        .text(text)
        .addClass("data")
        .attr("data-value", nameSearch);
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

    let ourTourName = $(
      ".banner-search-tour-input.our-tour .banner-search-tour-input-label > span"
    ).attr('data-value');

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
      data.day = btoa(number_day);
    }
    if (level == "Tour level") {
      data.level = "";
    } else {
      data.level = level;
    }

//     if (ourTourName) {
//       data.ourTourName = ourTourName
//     } else {
//       data.ourTourName = ""
//     }


    // let url = '/tour?';
    // url += 'start=' + encodeURIComponent(start) + '&';
    // url += 'our_tour=' + encodeURIComponent(our_tour) + '&';
    // url += 'day=' + encodeURIComponent(number_day) + '&';
    // url += 'level=' + encodeURIComponent(level) + '&';
    // url += 'ourTourName=' + encodeURIComponent(ourTourName);
    function encodeQueryData(data) {
      const ret = [];
      for (let d in data)
        ret.push(encodeURIComponent(d) + "=" + encodeURIComponent(data[d]));
      return ret.join("&");
    }

    const querystring = encodeQueryData(data);
	console.log(querystring)
    const searchParams = new URLSearchParams(data);
    // window.location.href = url;
    window.location.href = `/motorbike-tours-vietnam?${querystring}`;
  }

  $(document).on("click", ".banner-button-search-tour", function () {
    submitFilter();
  });
}

function homepageDestinationFilter() {
  $ = jQuery;
  var ajaxSearchDes = function (discover, trail_in, exp) {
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
        const loaderElement1 = document.querySelector(
          ".amazingDestinationSwiper .loader"
        );
        if (loaderElement1) {
          loaderElement1.classList.add("active");
        }
      },
      success: function (response) {
        const loaderElement2 = document.querySelector(
          ".amazingDestinationSwiper .loader"
        );
        if (loaderElement2) {
          loaderElement2.classList.remove("active");
        }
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
		  
		  const amazingTourSlide = document.querySelectorAll(
			  ".amazingDestinationSwiper .swiper-slide"
			);
			amazingTourSlide.forEach((itm, indx) => {
			  const tourThumbs = itm.querySelectorAll(".tour-info-thumbs>div");

			  const tourThumbsImg = itm.querySelectorAll(".tour-info-thumbs>div>img");
			  const mainPicture = itm.querySelector(
				".amazing-destination-item-main-picture"
			  );

			  if (tourThumbs[0]) {
				mainPicture.src = tourThumbsImg[0].src;
				mainPicture.alt = tourThumbsImg[0].alt;
			  }

			  tourThumbs.forEach((thumbItem, thumbIndex) => {
				thumbItem.addEventListener("click", function () {
				  mainPicture.src = tourThumbsImg[thumbIndex].src;
				  mainPicture.alt = tourThumbsImg[thumbIndex].alt;
				});
			  });
			});
      },
    });
  };

  $(document).on("click", ".amazing-destinations-input ul li", (e) => {
    let discover =
      $(".amazing-destinations-input-selected.discover > span").text() ===
        "Choose one"
        ? ""
        : $(".amazing-destinations-input-selected.discover > span").text();
    let trail_in =
      $(".amazing-destinations-input-selected.trail-in > span").text() ===
        "Choose one"
        ? ""
        : $(".amazing-destinations-input-selected.trail-in > span").text();
    let exp =
      $(".amazing-destinations-input-selected.exp > span").text() ===
        "Choose one"
        ? ""
        : $(".amazing-destinations-input-selected.exp > span").text();
    ajaxSearchDes(discover, trail_in, exp);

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
        const loaderElement3 = document.querySelector(
            ".tourToJoinSwiper .loader"
          );
          if (loaderElement3) {
            loaderElement3.classList.add("active");
          }
      },
      success: function (response) {
        const loaderElement4 = document.querySelector(
          ".tourToJoinSwiper .loader"
        );
        if (loaderElement4) {
          loaderElement4.classList.remove("active");
        }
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

//   $(document).ready(function () {
//     let year = $(".available-join-year.active").attr("year");
//     let month = $(".available-join-time-item.active").attr("month");

//     let params = {
//       year: year,
//       month: month,
//     };

//     getAvai(params);
//   });

	
	$(document).ready(function () {
    const setupInteractionListeners = () => {
        const runOnce = () => {
            // Get the active year and month attributes
            let year = $(".available-join-year.active").attr("year");
            let month = $(".available-join-time-item.active").attr("month");

            // Prepare the params object
            let params = {
                year: year,
                month: month,
            };

            // Call the getAvai function with the params
            getAvai(params);

            // Remove event listeners after the first interaction
            window.removeEventListener('click', runOnce);
            window.removeEventListener('keydown', runOnce);
            window.removeEventListener('mousemove', runOnce);
            window.removeEventListener('scroll', runOnce);
        };

        // Add event listeners for user interactions
        window.addEventListener('click', runOnce);
        window.addEventListener('keydown', runOnce);
        window.addEventListener('mousemove', runOnce);
        window.addEventListener('scroll', runOnce);
    };

    setupInteractionListeners();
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

//   const d = new Date();

//   let month = d.getMonth() + 1;
//   let year = d.getFullYear();

//   $(`.available-join-time-item`).removeClass("active");
//   $(`.available-join-time-item[mon=${month}]`).addClass("active");

//   $(`.available-join-year`).removeClass("active");
//   $(`.available-join-year[year=${year}]`).addClass("active");
//   
	const d = new Date();

	let month = d.getMonth() + 2; // Tháng hiện tại + 1 (vì `getMonth()` trả về giá trị từ 0-11)
	let year = d.getFullYear();

	// Kiểm tra nếu vượt qua tháng 12
	if (month > 12) {
	  month = 1; // Tháng tiếp theo là tháng 1
	  year += 1; // Tăng năm lên 1
	}

	$(`.available-join-time-item`).removeClass("active");
	$(`.available-join-time-item[mon=${month}]`).addClass("active");

	$(`.available-join-year`).removeClass("active");
	$(`.available-join-year[year=${year}]`).addClass("active");

}
// function compareOurBikePage() {
//   let fillupData = function (pos, newID) {
//     let selectedMoto = allMotor[newID];
//     let bikeItem = $(`.bike-item[pos=${pos}]`);
//     bikeItem.find("img.thumbnail").attr("src", selectedMoto.thumbnail);
//     bikeItem.find(".name").html(selectedMoto.name);
//     $(".infomation-compare-bottom .compare-index").each((index, item) => {
//       let att = $(item).attr("attribute");
//       if (
//         selectedMoto["attribute"][att] !== undefined &&
//         selectedMoto["attribute"][att]["value"] !== undefined
//       ) {
//         $(item)
//           .find(`[pos="${[pos]}"]`)
//           .html(selectedMoto["attribute"][att]["value"]);
//       }
//     });
//   };

//   $(document).on("click", ".bike-item .add_icon", function (e) {
//     window.currentPos = $(e.currentTarget).closest(".bike-item").attr("pos");
//   });

//   $(document).on("click", ".bike-item .edit-btn", function (e) {
//     window.currentPos = $(e.currentTarget).closest(".bike-item").attr("pos");
//   });

//   $(document).on("click", ".switch_item_box", function (e) {
//     let motoId = $(e.currentTarget).attr("moto_id");
//     fillupData(window.currentPos, motoId);
//   });
// }

function booktour() {
  $ = jQuery;
  $(document).ready(function () {
    $(".popup-booktour > form").submit(function (e) {
      if (e.preventDefault) {
        e.preventDefault();
      }
    });
  });
}





jQuery(document).ready(function () {
  window.$ = jQuery;
  hompageTourFilter();
  homepageDestinationFilter();
  homepageJoinTourFilter();
  booktour();
//   bookByTourItem();
});
