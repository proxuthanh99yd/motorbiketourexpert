var galleryDesSwiper = new Swiper(".galleryDestinationSwiper", {
  breakpoints: {
    0: {
      slidesPerView: 1,
      grid: {
        rows: 3,
      },
    },
    767: {
      slidesPerView: 3,
      grid: {
        rows: 2,
      },
      slidesPerGroup: 3,
    },
  },
  spaceBetween: 2,
  pagination: {
    el: ".swiper-pagination",
    type: "fraction",
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

let galleryDesSwiperPopUp = new Swiper(".galleryDestinationSwiperPopUp", {
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    767: {
      slidesPerView: 1,
    },
  },
  spaceBetween: 0,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

const galleryFilter = document.querySelector(".gallery-filter");
const galleryFilterTitle = document.querySelector(".gallery-filter-title span");
const galleryFilterList = document.querySelector(".gallery-filter-list");
let galleryFilterOpen = false;
galleryFilter.addEventListener("click", () => {
  if (!galleryFilterOpen) {
    //         galleryFilterList.style.visibility = 'visible'
    //         galleryFilterList.style.opacity = '1'
    //         galleryFilterOpen = true
  } else {
    //         galleryFilterList.style.visibility = 'hidden'
    //         galleryFilterList.style.opacity = '0'
    //         galleryFilterOpen = false
  }
});

var allTourPopularTourSwiper = new Swiper(".letRideSwiper", {
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    240: {
      slidesPerView: 1.2,
      spaceBetween: 16,
      pagination: {
        el: ".swiper-pagination",
        type: "progressbar",
      },
    },
    768: {
      slidesPerView: 4,
      spaceBetween: 24,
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

// const galleryFilterListItem = document.querySelectorAll('.gallery-filter-list li')
const galleryFilterListItem = document.querySelectorAll("#desGallery option");
const galleryDestinationSwiper = document.querySelectorAll(
  ".gallery-slide-hidden .swiper-slide"
);
galleryFilterListItem.forEach((item, index) => {
  item.addEventListener("click", () => {
    document.querySelector(
      ".galleryDestinationSwiper"
    ).innerHTML = `<div class='swiper-wrapper'></div>
			<div class="swiper-button-next btn-swiper-global">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</div>
			<div class="swiper-button-prev btn-swiper-global">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</div>
			<div class="swiper-pagination"></div>`;
	document.querySelector(
      ".galleryDestinationSwiperPopUp"
    ).innerHTML = `<div class='swiper-wrapper'></div>
			<div class="swiper-button-next btn-swiper-global">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</div>
			<div class="swiper-button-prev btn-swiper-global">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</div>`
//     galleryDestinationSwiper.forEach((itm, indx) => {
//       if (itm.dataset.destination == item.innerText) {
//         document.querySelector(".galleryDestinationSwiperPopUp .swiper-wrapper").appendChild(itm);
//         document.querySelector(".galleryDestinationSwiper .swiper-wrapper").appendChild(itm);
		  
//       }
//     });
		galleryDestinationSwiper.forEach((itm, indx) => {
			if (itm.dataset.destination == item.innerText) {
				// Clone the element before appending it to the second parent
				const clonedItem = itm.cloneNode(true);

				document.querySelector(".galleryDestinationSwiperPopUp .swiper-wrapper").appendChild(itm);
				document.querySelector(".galleryDestinationSwiper .swiper-wrapper").appendChild(clonedItem);
			}
		});

    var galleryDesSwiperNew = new Swiper(".galleryDestinationSwiper", {
      breakpoints: {
        0: {
          slidesPerView: 1,
          grid: {
            rows: 3,
          },
        },
        767: {
          slidesPerView: 3,
          grid: {
            rows: 2,
          },
          slidesPerGroup: 3,
        },
      },
      spaceBetween: 2,
      pagination: {
        el: ".swiper-pagination",
        type: "fraction",
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
    });
	  
	  let galleryDesSwiperPopUp = new Swiper(".galleryDestinationSwiperPopUp", {
		  breakpoints: {
			0: {
			  slidesPerView: 1,
			},
			767: {
			  slidesPerView: 1,
			},
		  },
		  spaceBetween: 0,
		  navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		  },
		});
  	});
});

window.addEventListener("click", function (e) {
  if (galleryFilter.contains(e.target)) {
    document.getElementById("input").style.display = "block";
  } else {
    document.getElementById("desGallery").style.display = "none";
  }
});

const inputDes = document.querySelector(".gallery-filter > input");
inputDes.onfocus = function () {
  desGallery.style.display = "block";
};
for (let option of desGallery.options) {
  option.onclick = function () {
    inputDes.value = option.value;
    desGallery.style.display = "none";
  };
}

inputDes.oninput = function () {
  currentFocus = -1;
  var text = inputDes.value.toUpperCase();
  for (let option of desGallery.options) {
    if (option.value.toUpperCase().indexOf(text) > -1) {
      option.style.display = "block";
    } else {
      option.style.display = "none";
    }
  }
};
var currentFocus = -1;
inputDes.onkeydown = function (e) {
  if (e.keyCode == 40) {
    currentFocus++;
    addActive(desGallery.options);
  } else if (e.keyCode == 38) {
    currentFocus--;
    addActive(desGallery.options);
  } else if (e.keyCode == 13) {
    e.preventDefault();
    if (currentFocus > -1) {
      /*and simulate a click on the "active" item:*/
      if (desGallery.options) desGallery.options[currentFocus].click();
    }
  }
};

function addActive(x) {
  if (!x) return false;
  removeActive(x);
  if (currentFocus >= x.length) currentFocus = 0;
  if (currentFocus < 0) currentFocus = x.length - 1;
  x[currentFocus].classList.add("active");
}
function removeActive(x) {
  for (var i = 0; i < x.length; i++) {
    x[i].classList.remove("active");
  }
}
