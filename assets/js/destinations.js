document.addEventListener("DOMContentLoaded", () => {
//   const topDestinationSlide = document.querySelectorAll(".topDestinationSwiper .swiper-slide");
//   topDestinationSlide.forEach((item, index) => {
//     item.querySelectorAll(".tour-info-thumbs>div").forEach((itm, indx) => {
//       itm.addEventListener("click", () => {
//         itm.classList.add("active");
//         item.querySelector(".top-destinations-item-picture img").src =
//           itm.querySelector("img").src;
//         for (
//           let i = 0;
//           i < item.querySelectorAll(".tour-info-thumbs>div").length;
//           i++
//         ) {
//           if (i != indx) {
//             item
//               .querySelectorAll(".tour-info-thumbs>div")
//               [i].classList.remove("active");
//           }
//         }
//       });
//     });
//   });

  // handle change map
  const imgMapChange = document.querySelector(".map-content > img");
  const listSpanMap = document.querySelectorAll(".map-content > a")
  const listMap = [
    "https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/blSapa.svg",
    "https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/blHaGiang.svg",
    "https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/blCaoBang.svg",
    "https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/blHaNoiC.svg",
    "https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/blHue.svg",
    "https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/blHoiAn.svg",
    "https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/blTayNguyen.svg",
    "https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/blHCM.svg",
    "https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/blMekong.svg",
    "https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Property-1Group-1000004112-1.svg",
  ];

  const mapHover = document.querySelectorAll(".map-content > a");
  if (window.innerWidth < 768) {
    mapHover.forEach((item, index) => {
      item.addEventListener("click", () => {
        imgMapChange.src = listMap[index];
      });
    });
  } else {
    mapHover.forEach((item, index) => {
      item.addEventListener("mouseover", () => {
        imgMapChange.src = listMap[index];
      });
    });
  }

  // 		handle clear option dropdown
  const boxTextOptions = document.querySelectorAll(
    ".destinations-filter-item-box-text"
  );
  const clearOptions = document.querySelectorAll(
    ".destinations-filter-item-box-text > div > span"
  );

  boxTextOptions.forEach((item, index) => {
    item.addEventListener("mouseover", () => {
      if (
        item.querySelector("span").textContent.trim() !== "Choose an option"
      ) {
        clearOptions[index].style.opacity = "1";
        clearOptions[index].style.visibility = "visible";
      }
    });
    item.addEventListener("mouseout", () => {
      if (clearOptions[index]) {
        clearOptions[index].style.opacity = "0";
        clearOptions[index].style.visibility = "hidden";
      }
    });
  });
//   clearOptions.forEach((item, index) => {
//     item.addEventListener("click", (e) => {
//       e.stopPropagation();
//       boxTextOptions[index].querySelector("span").textContent =
//         "Choose an option";
//       clearOptions[index].style.opacity = "0";
//       clearOptions[index].style.visibility = "hidden";
//     });
//   });

	
	window.addEventListener("mouseover",(e) => {
		const swiperSlide = e.target.closest('.swiper-slide');
		if (swiperSlide) {
			const spanCompare = swiperSlide.querySelector(".top-destinations-item-info-destination > span");
			if (spanCompare) {
				listSpanMap.forEach((item,index) => {
					if(item.innerText.toLowerCase() === spanCompare.innerText.toLowerCase()){
						imgMapChange.src = listMap[index];
					}
				})
			}
		}
	})
});

const filterSort = document.querySelector(".destinations-filter-sort>div");
const filterSortLi = document.querySelectorAll(
  ".destinations-filter-sort>div ul li"
);
let filterSortOpen = false;
filterSortLi.forEach((item, index) => {
  item.addEventListener("click", () => {
    document.querySelector(".destinations-sorted").innerText = item.innerText;
  });
});
filterSort.addEventListener("click", () => {
  if (!filterSortOpen) {
    filterSort.querySelector("ul").style.visibility = "visible";
    filterSort.querySelector("ul").style.opacity = "1";
    filterSortOpen = true;
  } else {
    filterSort.querySelector("ul").style.visibility = "hidden";
    filterSort.querySelector("ul").style.opacity = "0";
    filterSortOpen = false;
  }
});

const allDestinationsPagination = document.querySelectorAll(
  ".all-destinations-pagination .page"
);
allDestinationsPagination.forEach((item, index) => {
  item.addEventListener("click", () => {
    item.classList.add("active");
    for (let i = 0; i < allDestinationsPagination.length; i++) {
      if (index != i) {
        allDestinationsPagination[i].classList.remove("active");
      }
    }
  });
});

// =========================================================================================================================================

const destinationsFilterItemBox = document.querySelectorAll(
  ".destinations-filter-item-box"
);
let destinationsFilterOpen = [];
destinationsFilterItemBox.forEach((item, index) => {
  destinationsFilterOpen[index] = false;
  const filterList = item.querySelectorAll("ul li");
  item.addEventListener("click", () => {
    if (!destinationsFilterOpen[index]) {
      item.querySelector(
        ".destinations-filter-item-box-select"
      ).style.visibility = "visible";
      item.querySelector(".destinations-filter-item-box-select").style.opacity =
        "1";
      destinationsFilterOpen[index] = true;
    } else {
      item.querySelector(
        ".destinations-filter-item-box-select"
      ).style.visibility = "hidden";
      item.querySelector(".destinations-filter-item-box-select").style.opacity =
        "0";
      destinationsFilterOpen[index] = false;
    }
  });
  filterList.forEach((itm, indx) => {
    itm.addEventListener("click", () => {
      item.querySelector(".destinations-filter-item-box-text span").innerText =
        itm.innerText;
    });
  });
});
document.addEventListener("click", (event) => {
  // Close all open filter items when clicking outside
  destinationsFilterItemBox.forEach((item, index) => {
    if (destinationsFilterOpen[index] && !item.contains(event.target)) {
      item.querySelector(
        ".destinations-filter-item-box-select"
      ).style.visibility = "hidden";
      item.querySelector(".destinations-filter-item-box-select").style.opacity =
        "0";
      destinationsFilterOpen[index] = false;
    }
  });
});

// =========================================================================================================================================
let topDestinationSwiper = new Swiper("#content-amazing", {
	  pagination: {
		el: ".swiper-pagination",
		type: "progressbar",
	  },
	  breakpoints: {
		0: {
		  slidesPerView: 2,
		  spaceBetween: 16,
		},
		768: {
		  slidesPerView: 3,
		  spaceBetween: 0,
		  allowTouchMove: false,
		},
	  },
	});



