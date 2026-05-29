setTimeout(() => {
  var allTourPopularTourSwiper = new Swiper(".allToursPopularTOurSwiper", {
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      240: {
        slidesPerView: 1,
        spaceBetween: 16,
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
      },
      768: {
        slidesPerView: 3,
        spaceBetween: 20,
      },
      1024: {
        slidesPerView: 4,
        spaceBetween: 24,
      },
    },
  });

  var topDestinationSwiper = new Swiper(".topDestinationSwiper", {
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

  const allTourFilterInput = document.querySelectorAll(
    ".all-tours .banner-search-tour-input"
  );
  const searchTourUl2 = document.querySelectorAll(
    ".banner-search-tour-input-choose"
  );
  let allTourFilterInputOpen = [];
  allTourFilterInput.forEach((item, index) => {
    allTourFilterInputOpen[index] = false;
    const allTourFilterItem = item.querySelectorAll(
      ".banner-search-tour-input-choose li"
    );
    allTourFilterItem.forEach((itm, indx) => {
      itm.addEventListener("click", () => {
        item.querySelector(".banner-search-tour-input-label span").innerText =
          itm.innerText;
        document.querySelectorAll(".alltour-filter-selected span")[
          index
        ].innerText = itm.innerText;
        document.querySelectorAll(".alltour-filter-selected .filter-item")[
          index
        ].style.display = "block";
        if (item.querySelector(".banner-search-tour-input-label input")) {
          item.querySelector(".banner-search-tour-input-label input").setAttribute("data-value", itm.getAttribute("value-data"));
        }
      });
    });
    item.addEventListener("click", () => {
      if (!allTourFilterInputOpen[index]) {
        searchTourUl2[index].style.visibility = "visible";
        searchTourUl2[index].style.opacity = "1";
        allTourFilterInputOpen[index] = true;
      } else {
        searchTourUl2[index].style.visibility = "hidden";
        searchTourUl2[index].style.opacity = "0";
        allTourFilterInputOpen[index] = false;
      }
    });
    window.addEventListener("click", function (e) {
      if (item.contains(e.target)) {
        return;
        // Clicked in box
        //     console.log(true)
      } else {
        searchTourUl2[index].style.visibility = "hidden";
        searchTourUl2[index].style.opacity = "0";
        allTourFilterInputOpen[index] = false;
      }
    });
  });

  const allTourFilterRight = document.querySelector(
  ".alltour-filter-selected .filter-right .filter-right-wrapper"
);
let allTourFilterRightOpen = false;
const dropdown = document.querySelector(".alltour-filter-selected .filter-right ul");

if (allTourFilterRight) {
  allTourFilterRight.addEventListener("click", (event) => {
    event.stopPropagation(); // Prevent this click from closing the dropdown
    if (!allTourFilterRightOpen) {
      dropdown.style.visibility = "visible";
      dropdown.style.opacity = "1";
      allTourFilterRightOpen = true;
    } else {
      dropdown.style.visibility = "hidden";
      dropdown.style.opacity = "0";
      allTourFilterRightOpen = false;
    }
  });

  document
    .querySelectorAll(".alltour-filter-selected .filter-right ul li")
    .forEach((item) => {
      item.addEventListener("click", () => {
        document.querySelector(
          ".alltour-filter-selected .filter-right .filter-right-wrapper span"
        ).innerText = item.innerText;
        dropdown.style.visibility = "hidden";
        dropdown.style.opacity = "0";
        allTourFilterRightOpen = false;
      });
    });

  // Add a click listener to the document to close the dropdown when clicking outside
  document.addEventListener("click", (event) => {
    if (allTourFilterRightOpen && !allTourFilterRight.contains(event.target)) {
      dropdown.style.visibility = "hidden";
      dropdown.style.opacity = "0";
      allTourFilterRightOpen = false;
    }
  });
}


  document
    .querySelectorAll(".alltour-filter-selected .filter-item svg")
    .forEach((item, index) => {
      item.addEventListener("click", (e) => {
        document.querySelectorAll(".alltour-filter-selected .filter-item")[
          index
        ].style.display = "none";
        document.querySelectorAll(".alltour-filter-selected .filter-item span")[
          index
        ].innerText = "";
        const parentDiv = e.target.closest(".filter-item[type='our_tour']");
        if(parentDiv){
          document.querySelector(".all-tours input[name='our_tour']").setAttribute("data-value",'')
        }
        let sortByPc = document.querySelector(".alltour-filter-selected .filter-right .filter-right-wrapper span")
        if(sortByPc){
          sortByPc.innerText = ""
        }
      });
    });

  const allToursPagination = document.querySelectorAll(
    ".all-tours-pagination .page"
  );
  allToursPagination.forEach((item, index) => {
    item.addEventListener("click", () => {
      item.classList.add("active");
      for (let i = 0; i < allToursPagination.length; i++) {
        if (index != i) {
          allToursPagination[i].classList.remove("active");
        }
      }
    });
  });

  const topDestinationSlide = document.querySelectorAll(
    ".topDestinationSwiper .swiper-slide"
  );
  topDestinationSlide.forEach((item, index) => {
    item.querySelectorAll(".tour-info-thumbs>div").forEach((itm, indx) => {
      itm.addEventListener("click", () => {
        itm.classList.add("active");
        item.querySelector(".amazing-destination-item-picture img").src =
          itm.querySelector("img").src;
        for (
          let i = 0;
          i < item.querySelectorAll(".tour-info-thumbs>div").length;
          i++
        ) {
          if (i != indx) {
            item
              .querySelectorAll(".tour-info-thumbs>div")
            [i].classList.remove("active");
          }
        }
      });
    });
  });

  const seeMoreNorthOverview = document.querySelector(
    ".overview-btn button:first-child"
  );
  const seeLessNorthOverview = document.querySelector(
    ".overview-btn button:last-child"
  );
  if (seeMoreNorthOverview && seeLessNorthOverview) {
    seeMoreNorthOverview.addEventListener("click", () => {
      document
        .querySelector(".northern-vietnam-overview>.northern-vietnam-content")
        .classList.add("active");
      seeMoreNorthOverview.style.display = "none";
      seeLessNorthOverview.style.display = "flex";
		const contentViewShow = document.querySelector(".northern-vietnam-overview")
		if(contentViewShow){
			contentViewShow.style.boxShadow = '0px 4px 30px rgba(17, 34, 57, .1)'
		}
    });
    seeLessNorthOverview.addEventListener("click", () => {
      document
        .querySelector(".northern-vietnam-overview>.northern-vietnam-content")
        .classList.remove("active");
      seeMoreNorthOverview.style.display = "flex";
      seeLessNorthOverview.style.display = "none";
		const contentViewShow = document.querySelector(".northern-vietnam-overview")
		if(contentViewShow){
			contentViewShow.style.boxShadow = '0 -50px 30px rgba(17, 34, 57, .1)'
		}
    });
  }


  var aboutTextInfinite = new Swiper(".aboutTextInfinite", {
    loop: true,
    allowTouchMove: false,
    speed: 12000,
    autoplay: {
      delay: 0,
    },
    breakpoints: {
      240: {
        slidesPerView: 0.7,
      },
      768: {
        slidesPerView: 1.2,
      },
    },
  });

  const tourItemBtn = document.querySelectorAll(".tour-item-btn>div");
  const tourItemHover = document.querySelectorAll(
    ".tourList-slide-info-img-hover"
  );

  const popularTourSlide = document.querySelectorAll(".all-tours-item");

  function myViewFunction(x) {
    if (x.matches) {
      // If media query matches
      let viewed = [];
      tourItemBtn.forEach((item, index) => {
        viewed[index] = false;
        item.addEventListener("click", () => {
          if (!viewed[index]) {
            tourItemHover[index].style.visibility = "visible";
            tourItemHover[index].style.opacity = "1";
            viewed[index] = true;
          } else {
            tourItemHover[index].style.visibility = "hidden";
            tourItemHover[index].style.opacity = "0";
            viewed[index] = false;
          }
        });
      });
    } else {
      tourItemBtn.forEach((item, index) => {
        item.addEventListener("mouseenter", () => {
          tourItemHover[index].style.visibility = "visible";
          tourItemHover[index].style.opacity = "1";
          popularTourSlide[index].style.zIndex = "2";
        });
        item.addEventListener("mouseleave", () => {
          tourItemHover[index].style.visibility = "hidden";
          tourItemHover[index].style.opacity = "0";
          popularTourSlide[index].style.zIndex = "1";
        });
      });
    }
  }

  // Create a MediaQueryList object
  var x = window.matchMedia("(max-width: 767px)");

  // Call listener function at run time
  myViewFunction(x);

  // Attach listener function on state changes
  x.addEventListener("change", function () {
    myViewFunction(x);
  });

  const filterPriceMb = document.querySelector(".price-filter-mb");
  const filterPriceMbList = document.querySelector(".price-filter-mb-list");
  const listPriceMb = document.querySelectorAll(".price-filter-mb-list li");
  let filterMbOpened = false;
  if (filterPriceMb) {
    filterPriceMb.addEventListener("click", () => {
      if (!filterMbOpened) {
        filterPriceMbList.style.visibility = "visible";
        filterPriceMbList.style.opacity = "1";
        filterMbOpened = true;
      } else {
        filterPriceMbList.style.visibility = "hidden";
        filterPriceMbList.style.opacity = "0";
        filterMbOpened = false;
      }
    });
  }

  listPriceMb.forEach((item, index) => {
    item.addEventListener("click", (event) => {
      event.stopPropagation();
      document.querySelector(".price-filter-mb > span").innerText =
        item.innerText;
      filterMbOpened = false;
      filterPriceMbList.style.visibility = "hidden";
      filterPriceMbList.style.opacity = "0";
    });
  });
}, 1000);


window.addEventListener("scroll", () => {
  if (window.innerWidth < 768) {
    const sortMb = document.querySelector(".all-tours-list-container .sort-mb")
    const tourBoxContainer = document.querySelector(".all-tours-list-container.box-container")
    // Kiểm tra xem có phần tử ".all-tours .child-page-banner" hay không
    var bannerElement = document.querySelector(".all-tours .child-page-banner");

    if (bannerElement && sortMb) {
      // Kiểm tra nếu window.scrollY lớn hơn chiều cao của phần tử
      if (window.scrollY >= bannerElement.scrollHeight) {
        sortMb.style.position = "fixed";
        sortMb.style.zIndex = "3";
      } else {
        sortMb.style.zIndex = "2";
        sortMb.style.position = "relative";
      }

      if (window.scrollY >= tourBoxContainer.scrollHeight) {
        sortMb.style.position = "relative";
        sortMb.style.zIndex = "2";
      } else if (window.scrollY < tourBoxContainer.scrollHeight && window.scrollY >= bannerElement.scrollHeight) {
        sortMb.style.position = "fixed";
		sortMb.style.zIndex = "3";
      }
    }
  }
})
