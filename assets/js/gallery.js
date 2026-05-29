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
	pagination: {
		el: ".swiper-pagination",
		type: "fraction",
	},
  spaceBetween: 0,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});


function changeSlideClick() {
	const imagePopUpDes = document.querySelector("#popup-image-desItem swiper-slide")
	const btnNextpop = document.querySelector("#popup-image-desItem .swiper-button-next")
	const btnPrevpop = document.querySelector("#popup-image-desItem .swiper-button-prev")
	const listImagePop =  document.querySelectorAll(".galleryDestinationSwiper .swiper-slide")
	let flagPop = false
	if (window.innerWidth >= 768) {
		window.addEventListener("click", (e) => {
			if (e.target.closest(".galleryDestinationSwiper") || e.target.closest("#popup-image-desItem .swiper-button-next") || 							e.target.closest("#popup-image-desItem .swiper-button-prev")) {
				const closestDesItemPage = e.target.closest(".swiper-slide")
				if (closestDesItemPage && !flagPop) {
					flagPop = true
					document.querySelector("#popup-image-desItem").classList.add("active")
				}
			} else {
				if (e.target !== imagePopUpDes) {
					flagPop = false
					document.querySelector("#popup-image-desItem").classList.remove("active")
				}
			}
		})

		listImagePop.forEach((item,index) => {
			item.addEventListener('click',() => {
				galleryDesSwiperPopUp.slideTo(index)
			})
		})

	}
}
changeSlideClick()
//  filter

const galleryFilter = document.querySelector(".gallery-filter");
const galleryFilterTitle = document.querySelector(".gallery-filter-title span");
const galleryFilterList = document.querySelector(".gallery-filter-list");
let galleryFilterOpen = false;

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
		if(popularTourSlide[index]){
			popularTourSlide[index].style.zIndex = "2";
		}
        
      });
      item.addEventListener("mouseleave", () => {
        tourItemHover[index].style.visibility = "hidden";
        tourItemHover[index].style.opacity = "0";
        if(popularTourSlide[index]){
			popularTourSlide[index].style.zIndex = "2";
		}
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

const galleryFilterSelect = document.getElementById("desGallery");
    const galleryDestinationSwiper = document.querySelectorAll(
      ".gallery-slide-hidden .swiper-slide"
    );

    galleryFilterSelect.addEventListener("change", (event) => {
      const selectedOption = event.target.options[event.target.selectedIndex];
      let selectedText = selectedOption.innerText;
      // Clear existing content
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
			<div class="swiper-pagination"></div>
			
        
			`;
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
			</div>
			<div class="swiper-pagination"></div>
		<div class='closePopup'>
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"> <path d="M21 21L12 12M12 12L3 3M12 12L21.0001 3M12 12L3 21.0001" stroke="#222" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </svg>
			</div>`;
		
		if(selectedText === "Choose an option"){
			galleryDestinationSwiper.forEach((itm) => {
				const clonedItem = itm.cloneNode(true);
				document
					.querySelector(".galleryDestinationSwiperPopUp .swiper-wrapper")
					.appendChild(itm);
				document
					.querySelector(".galleryDestinationSwiper .swiper-wrapper")
					.appendChild(clonedItem);
        	});
		}else{
			galleryDestinationSwiper.forEach((itm) => {
			if (itm.dataset.destination.trim() == selectedOption.innerText.trim()) {
			  // Clone the element before appending it to the second parent
			  const clonedItem = itm.cloneNode(true);

			  document
				.querySelector(".galleryDestinationSwiperPopUp .swiper-wrapper")
				.appendChild(itm);
			  document
				.querySelector(".galleryDestinationSwiper .swiper-wrapper")
				.appendChild(clonedItem);
			}
		  });
		}
		gsap.from(".galleryDestinationSwiper .swiper-slide", { opacity: 0, y: -50, stagger: 0.1, duration: 0.5, ease: "power4.out" });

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
	    pagination: {
			el: ".swiper-pagination",
			type: "fraction",
		},
      });
	const imagePopUpDes = document.querySelector("#popup-image-desItem swiper-slide")
	const btnNextpop = document.querySelector("#popup-image-desItem .swiper-button-next")
	const btnPrevpop = document.querySelector("#popup-image-desItem .swiper-button-prev")
	const listImagePop =  document.querySelectorAll(".galleryDestinationSwiper .swiper-slide")
	let flagPop = false
	if (window.innerWidth >= 768) {
		window.addEventListener("click", (e) => {
			if (e.target.closest(".galleryDestinationSwiper") || e.target.closest("#popup-image-desItem .swiper-button-next") || 							e.target.closest("#popup-image-desItem .swiper-button-prev")) {
				const closestDesItemPage = e.target.closest(".swiper-slide")
				if (closestDesItemPage && !flagPop) {
					flagPop = true
					document.querySelector("#popup-image-desItem").classList.add("active")
				}
			} else {
				if (e.target !== imagePopUpDes) {
					flagPop = false
					document.querySelector("#popup-image-desItem").classList.remove("active")
				}
			}
		})

		listImagePop.forEach((item,index) => {
			item.addEventListener('click',() => {
				galleryDesSwiperPopUp.slideTo(index)
			})
		})

	}
    });

