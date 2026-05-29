// initializeChangeMap
function initializeChangeMap() {
	// handle change map
	const imgMapChange = document.querySelector(
		".about-mte-expert .about-mte-right > img"
	);
	const listMap = [
		"/wp-content/uploads/2024/01/sapaMap.svg",
		"/wp-content/uploads/2024/01/hagiangMap.svg",
		"/wp-content/uploads/2024/01/caobangMap.svg",
		"/wp-content/uploads/2024/01/hanoiMap.svg",
		"/wp-content/uploads/2024/01/hueMap.svg",
		"/wp-content/uploads/2024/01/hoianMap.svg",
		"/wp-content/uploads/2024/01/taynguyenMap.svg",
		"/wp-content/uploads/2024/01/hcmMap.svg",
		"/wp-content/uploads/2024/01/mekongMap.svg",
		"/wp-content/uploads/2024/01/hcmTrailMap.svg",
	];

	const mapHover = document.querySelectorAll(
		".about-mte-expert .about-mte-right > a"
	);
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





	if (window.innerWidth < 768) {
		const activeSlide = document.querySelector(
			".popularTours .swiper-slide-active"
		);

		if (activeSlide) {
			const btnViewDesPopularTour = document.querySelector(
				".popularTours .swiper-slide-active .tour-button-eye-mobile"
			);
			var tourInfoDescriptions = document.querySelector(
				".popularTours .swiper-slide-active .tour-info-description:not(.pc)"
			);
			btnViewDesPopularTour.addEventListener("click", () => {
				tourInfoDescriptions.classList.toggle("active");
			});
		}
	}

	var youtubeVideos = document.querySelectorAll('.youtube-video');
	const btnPlayIf = document.querySelectorAll('.youtube-video svg')
	youtubeVideos.forEach(function (video,index) {
		btnPlayIf[index].addEventListener('click', function () {
			var videoId = video.dataset.videoId;
			var iframe = createYouTubePlayer(videoId);

			video.innerHTML = ''; // Remove placeholder content
			video.appendChild(iframe);
		});
	});

	function createYouTubePlayer(videoId) {
		var iframe = document.createElement('iframe');
		iframe.setAttribute('src', 'https://www.youtube.com/embed/' + videoId + '?autoplay=1&loop=1&playlist=' + videoId);
		iframe.setAttribute('frameborder', '0');
		iframe.setAttribute('allow', 'autoplay; encrypted-media');
		iframe.setAttribute('allowfullscreen', '');

		return iframe;
	}

	var youtubeVideosBanner = document.querySelectorAll('#video-banner-pc');
	var videoThumbBanner = document.querySelector("#video-banner-pc > img")

	youtubeVideosBanner.forEach(function (video) {
		var isMobile = window.innerWidth <= 768;
		var videoId = isMobile ? video.getAttribute("video-id-mobile") : video.getAttribute("video-id-pc");

		var iframe = createYouTubePlayerBanner(videoId);
		// Autoplay on the first visit
		video.appendChild(iframe);
		if(videoThumbBanner){
			videoThumbBanner.style.display  = 'none';
		}
		window.onYouTubePlayerAPIReady = function () {
			var player = new YT.Player(iframe, {
				events: {
					'onStateChange': function (event) {
						// Check if the video has started playing (state 1 is playing)
						if (event.data === YT.PlayerState.PLAYING) {
							// Remove the thumbnail when the video starts playing
							if(videoThumbBanner){
								videoThumbBanner.style.display  = 'none';
							}
						}
					}
				}
			});
		};
	});

	function createYouTubePlayerBanner(videoId) {
		var iframe = document.createElement('iframe');
		iframe.setAttribute('src', 'https://www.youtube.com/embed/' + videoId + '?loop=1&controls=0&showinfo=0&autohide=1&modestbranding=1&frameborder=0&autoplay=1&mute=1&enablejsapi=1&playlist=' + videoId + '&rel=0');

		iframe.setAttribute('frameborder', '0');
		iframe.setAttribute('allow', 'autoplay; encrypted-media');
		iframe.setAttribute('allowfullscreen', '');

		return iframe;
	}

	// Asynchronously load the YouTube Player API script
	var tag = document.createElement('script');
	tag.src = 'https://www.youtube.com/iframe_api';
	var firstScriptTag = document.getElementsByTagName('script')[0];
	firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);





	// 	handle close popup thanh toán thành công

	const btnCloseSuccess = document.querySelector("#book-success > div img.last-child")
	const popupSuccess = document.querySelector("#book-success")
	if(btnCloseSuccess){
		btnCloseSuccess.addEventListener("click",() => {
			popupSuccess.style.visibility = 'hidden'
			popupSuccess.style.opacity = '0'
			popupSuccess.style.zIndex = '-1'
			window.location.href = '/'
		})
		
	}

}
// initializeJSHomepage
function initializeJSHomepage() {
    if (window.innerWidth < 768) {
        var swiperWrapper = document.querySelector(
          ".ourMotobikeSwiper .swiper-wrapper"
        );
        let swiperWrapper2 = document.querySelector(".tourGuideSwiper .swiper-wrapper")
        if (swiperWrapper) {
          var newLink = document.createElement("a");
       
          newLink.className = "swiper-slide";
          newLink.href = "/our-motorbikes-to-tour-in-vietnam/";
          var newSpan = document.createElement("span");
       
          newSpan.textContent = "VIEW ALL";
       
          newLink.appendChild(newSpan);
       
          swiperWrapper.appendChild(newLink);
        }
          
          if(swiperWrapper2){
              let newLink2 = document.createElement("a");
              newLink2.className = "swiper-slide";
              newLink2.href = "/our-tour-guide/";
              let newp = document.createElement("p");
              let newSpan2 = document.createElement("span")
              
              newp.appendChild(newSpan2)
              newSpan2.textContent = "OUR TOUR GUIDE";
       
              newLink2.appendChild(newp);
       
              swiperWrapper2.appendChild(newLink2);
          }
       }
       
       if (window.innerWidth < 768) {
        // toggle Des PopularTour
        var btnViewDesPopularTour = document.querySelectorAll(
          ".tour-button-eye-mobile"
        );
        var tourInfoDescriptions = document.querySelectorAll(
          ".popularTours .tour-info-description:not(.pc)"
        );
       
        btnViewDesPopularTour.forEach((item, index) => {
          item.addEventListener("click", () => {
            tourInfoDescriptions[index].classList.toggle("active");
          });
        });
       }
       const listTab = document.querySelectorAll(
        ".tourList-filter-category-wrapper .tourList-filter-category-item.btn-global"
       );
       if(listTab[0]){
          const listCateTab = document.querySelectorAll(".tourList .tourList-category");
          if(listCateTab[0]){
             listCateTab[0].style.display = "flex";
             }
          listTab[0].style.background = "#222";
          listTab[0].style.color = "#fff";
       
          listTab.forEach((item, index) => {
            item.addEventListener("click", () => {
              listCateTab.forEach((tab) => {
                tab.style.display = "none";
              });
       
              listCateTab[index].style.display = "flex";
       
              listTab.forEach((tab) => {
                tab.style.background = "#fff";
                tab.style.color = "#1D1D1D";
              });
       
              item.style.background = "#222";
              item.style.color = "#fff";
            });
          });
       }
       
       var bannerHomeSwiper = new Swiper(".homepageBannerSwiper", {
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        loop: true,
       });
       
       var topheader = new Swiper(".topheader", {
        loop: true,
        allowTouchMove: false,
        speed: 12000,
        autoplay: {
          delay: 0,
        },
        breakpoints: {
          240: {
            slidesPerView: 1,
          },
          768: {
            slidesPerView: 2,
          },
        },
       });
       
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
       
       let selectArr = [];
       const searchTourUl = document.querySelectorAll(
        ".banner-search-tour-input-choose"
       );
       // Function to check if an element is in the viewport
       const isElementInViewport = (el) => {
        const rect = el.getBoundingClientRect();
        return (
          rect.top >= 0 &&
          rect.left >= 0 &&
          rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
          rect.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
       };
       
       // Get the homepage banner element
       const homepageBanner = document.querySelector('.homepage-banner.banner-trigger');
       const searchTourSelect = document.querySelectorAll(".banner-search-tour-input");
       searchTourSelect.forEach((item, index) => {
        selectArr[index] = false;
        item.addEventListener("click", () => {
          if (!selectArr[index]) {
            searchTourUl[index].style.visibility = "visible";
            searchTourUl[index].style.opacity = "1";
            selectArr[index] = true;
            if (isElementInViewport(homepageBanner)) {
              window.scrollBy({
                top: 300,
                behavior: 'smooth'
              });
            }
          } else {
            searchTourUl[index].style.visibility = "hidden";
            searchTourUl[index].style.opacity = "0";
            selectArr[index] = false;
          }
        });
        window.addEventListener("click", function (e) {
          if (item.contains(e.target)) {
            return;
            // Clicked in box
            //     console.log(true)
          } else {
            searchTourUl[index].style.visibility = "hidden";
            searchTourUl[index].style.opacity = "0";
            selectArr[index] = false;
          }
        });
       });
       
       var popularTourSwiper = new Swiper(".popularTours", {
        slidesPerView: 1,
        spaceBetween: 16,
        navigation: {
          nextEl: ".ppTours .swiper-button-next",
          prevEl: ".ppTours .swiper-button-prev",
        },
        pagination: {
          el: ".ppTours .swiper-pagination",
          clickable: true,
        },
         breakpoints: {
              767: {
                slidesPerView: 1,
                spaceBetween: 0,
              }
            },	
        loop: true,
       });
       const btnViewAll = document.querySelector(".ppTours .view-all");
       const btnNext = document.querySelector(".ppTours .swiper-button-next");
       const popularTourSlide = document.querySelectorAll(
        ".popularTours .swiper-slide"
       );
       popularTourSwiper.on("slideChange", () => {
          if(btnViewAll){
              if (popularTourSwiper.realIndex === popularTourSlide.length - 1) { 
                  btnViewAll.style.display = "flex";
                  btnNext.style.display = "none";
              } else {
                  btnViewAll.style.display = "none";
                  btnNext.style.display = "flex";
              }
          }
        
       });
       
       popularTourSlide.forEach((item, index) => {
        const tourThumbs = item.querySelectorAll(".tour-info-thumbs>div");
        const tourThumbsImg = item.querySelectorAll(".tour-info-thumbs>div>img");
        const mainPicture = item.querySelector(".main-pic-img");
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
       
       const destinationBtn = document.querySelectorAll(
        ".tour-info-detail>.tour-info-detail-item:nth-child(3) button"
       );
       const destinationPopup = document.querySelectorAll(".tour-destination-popup");
       
       let destinationPopupOpen = [];
       destinationBtn.forEach((item, index) => {
        destinationPopupOpen[index] = false;
        item.addEventListener("click", () => {
          if (!destinationPopupOpen[index]) {
            destinationPopup[index].classList.add("active");
            destinationPopupOpen[index] = true;
          } else {
            destinationPopup[index].classList.remove("active");
            destinationPopupOpen[index] = false;
          }
        });
       });
       
       const tourListSwiper = document.querySelectorAll(".tourListSwiper");
       tourListSwiper.forEach((item, index) => {
        var tourItemSwiper = new Swiper(item, {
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
              slidesPerView: 3,
              spaceBetween: 24,
            },
          },
        });
       });
       
       const amazingDestinationSelect = document.querySelectorAll(
        ".amazing-destinations-input"
       );
       let amazingDestinationUlOPen = [];
       amazingDestinationSelect.forEach((item, index) => {
        amazingDestinationUlOPen[index] = false;
        const listSelect = item.querySelectorAll("ul li");
        const btnDropdown = item.querySelector(
          ".amazing-destinations-input-selected"
        );
        item.addEventListener("click", () => {
          if (!amazingDestinationUlOPen[index]) {
            item.querySelector("ul").style.opacity = "1";
            item.querySelector("ul").style.zIndex = "5";
            amazingDestinationUlOPen[index] = true;
          } else {
            item.querySelector("ul").style.zIndex = "-3";
            item.querySelector("ul").style.opacity = "0";
            amazingDestinationUlOPen[index] = false;
          }
        });
        
        listSelect.forEach((itm, indx) => {
          itm.addEventListener("click", () => {
            item.querySelector(
              ".amazing-destinations-input-selected span"
            ).innerText = itm.innerText;
          });
        });
       
        window.addEventListener("click", function (e) {
          if (item.contains(e.target)) {
            return;
            // Clicked in box
            //     console.log(true)
          } else {
            item.querySelector("ul").style.opacity = "0";
            item.querySelector("ul").style.zIndex = "-3";
            amazingDestinationUlOPen[index] = false;
          }
        });
       });
       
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
       
       var tourGuideSwiper = new Swiper(".tourGuideSwiper", {
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        breakpoints: {
          240: {
            slidesPerView: 1.2,
            spaceBetween: 16,
          },
          768: {
            slidesPerView: 4,
            spaceBetween: 24,
          },
        },
       });
       
       var ourMotorbikeSwiper = new Swiper(".ourMotobikeSwiper", {
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        breakpoints: {
          0: {
            slidesPerView: "auto",
            spaceBetween: 16,
          },
          768: {
            slidesPerView: 2,
            spaceBetween: 24,
          },
        },
       });
       const liseBikeSl = document.querySelectorAll(
        ".ourMotobikeSwiper .swiper-slide"
       );
       
       var maybeYdkSwiper = new Swiper(".maybeYdkSwiper", {
        pagination: {
          el: ".swiper-pagination-mb",
          type: "bullets",
        },
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        breakpoints: {
          767: {
            pagination: {
              el: ".swiper-pagination",
              type: "fraction",
            },
          },
        },
       });
       
       // toggle active faq-item
       
       const faqList = document.querySelectorAll(".faq-item");
       
       faqList.forEach((faqItem, index) => {
        const header = faqItem.querySelector(".faq-item-visible");
        const des = faqItem.querySelector(".content-faq");
        header.addEventListener("click", function () {
          if (faqItem.className.includes("faq-item-active")) {
            des.style.height = 0;
            faqItem.classList.remove("faq-item-active");
          } else {
            faqItem.classList.add("faq-item-active");
            des.style.height = des.scrollHeight + "px";
          }
       
          faqList.forEach((subItem, subIndex) => {
            const des = subItem.querySelector(".content-faq");
            if (subIndex !== index) {
              subItem.classList.remove("faq-item-active");
              des.style.height = 0;
            }
          });
        });
       });
       
       const bestVietNamBtn = document.querySelector(
        ".best-vietname-mb button:nth-child(3)"
       );
       const bestVietNamBtnClose = document.querySelector(
        ".best-vietname-mb button:nth-child(4)"
       );
       bestVietNamBtn.addEventListener("click", () => {
        bestVietNamBtn.style.display = "none";
        bestVietNamBtnClose.style.display = "flex";
        document
          .querySelector(".best-vietname-mb>.best-content")
          .classList.add("active");
       });
       bestVietNamBtnClose.addEventListener("click", () => {
        bestVietNamBtn.style.display = "flex";
        bestVietNamBtnClose.style.display = "none";
        document
          .querySelector(".best-vietname-mb>.best-content")
          .classList.remove("active");
       });
       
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
       
       const availableJoinItem = document.querySelectorAll(
         ".available-join-time-item"
       );
       if (availableJoinItem[10]) {
         availableJoinItem[10].classList.add("active");
       }
       
       document
        .querySelector(".about-mte-description-button-mb")
        .addEventListener("click", () => {
          document.querySelector(".about-mte-description").style.height =
            "fit-content";
       
          document
            .querySelectorAll(".about-mte-description-item p")
            .forEach((item) => {
              item.classList.add("about-mte-description-item-p");
            });
          document.querySelector(".about-mte-description-button-mb").style.display =
            "none";
        });
       
       const tourCategory = document.querySelectorAll(".tourList-category");
       const tourListFilter = document.querySelectorAll(
        ".tourList-filter-category-item"
       );
       function myFunction(x) {
        if (x.matches) {
          if (tourCategory[0]) {
            tourCategory[0].classList.add("active");
            tourListFilter[0].classList.add("active");
          }
          tourListFilter.forEach((item, index) => {
            item.addEventListener("click", () => {
              item.classList.add("active");
              tourCategory[index].classList.add("active");
              for (let i = 0; i < tourListFilter.length; i++) {
                if (i != index) {
                  tourListFilter[i].classList.remove("active");
                  tourCategory[i].classList.remove("active");
                }
              }
            });
          });
        }
       }
       
       // Create a MediaQueryList object
       var mediaScreen = window.matchMedia("(max-width: 767px)");
       
       // Call listener function at run time
       myFunction(mediaScreen);
       
       // Attach listener function on state changes
       mediaScreen.addEventListener("change", function () {
        myFunction(mediaScreen);
       });
       
       document.addEventListener("DOMContentLoaded",()=>{
          const tourInfoPopup = document.querySelectorAll(
        ".tourList-slide-info-img-hover"
       );
       
       const tourInfoPopupMb = document.querySelectorAll(
        ".tourList-slide-info-img-hover-mb"
       );
       
       const tourInfoContainer = document.querySelectorAll(".tourList-swiper-info");
       
       const seeDetailBtn = document.querySelectorAll(".tour-item-btn>div:last-child");
       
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
               function clickHandler() {
                   let computedStyle = window.getComputedStyle(tourInfoPopupMb[index]);
                   let currentOpacity = parseFloat(computedStyle.getPropertyValue("opacity"));
       
                   if (isNaN(currentOpacity) || currentOpacity === 0) {
                       tourInfoPopupMb[index].style.opacity = 1;
                       tourInfoPopupMb[index].style.zIndex = 1;
                   } else {
                       tourInfoPopupMb[index].style.opacity = 0;
                       tourInfoPopupMb[index].style.zIndex = -1;
                   }
       
                   // Remove the click event listener after it's been triggered once
                   item.removeEventListener("click", clickHandler);
               }
       
               item.addEventListener("click", clickHandler);
           });
       
       }
       })
       
       const tourInfoPopupMostPopular = document.querySelectorAll(
        ".hover-most-popular"
       );
       const seeDetailBtnMostPopular = document.querySelectorAll(
        ".tour-button-eye-mobile"
       );
       let tourInfoPopupOpenMostPopular = [];
       seeDetailBtnMostPopular.forEach((item, index) => {
        tourInfoPopupOpenMostPopular[index] = false;
        item.addEventListener("click", () => {
          if (!tourInfoPopupOpenMostPopular[index]) {
            tourInfoPopupMostPopular[index].style.opacity = "1";
            tourInfoPopupMostPopular[index].style.visibility = "visible";
            for (let i = 0; i < seeDetailBtnMostPopular.length; i++) {
              if (i != index) {
                tourInfoPopupMostPopular[i].style.opacity = "0";
                  tourInfoPopupMostPopular[i].style.visibility = "hidden";
              }
            }
            tourInfoPopupOpenMostPopular[index] = true;
          } else {
            tourInfoPopupMostPopular[index].style.opacity = "0";
            tourInfoPopupMostPopular[index].style.visibility = "hidden";
            tourInfoPopupOpenMostPopular[index] = false;
          }
        });
        item.addEventListener("mouseenter", () => {
          tourInfoPopupMostPopular[index].style.opacity = "1";
          for (let i = 0; i < seeDetailBtnMostPopular.length; i++) {
            if (i != index) {
              tourInfoPopupMostPopular[i].style.opacity = "0";
            }
          }
        });
        item.addEventListener("mouseleave", () => {
          tourInfoPopupMostPopular[index].style.opacity = "0";
          tourInfoPopupOpenMostPopular[index] = false;
        });
       });
       
       var marqueeslide = new Swiper(".marqueeslide", {
        loop: true,
        slidesPerView: 1.5,
        speed: 5000,
        autoplay: {
          delay: 0,
        },
        breakpoints: {
          768: {
            slidesPerView: 2.5,
          },
        },
       });
       
}


function loadScript(url, callback) {
    var script = document.createElement('script');
    script.type = 'text/javascript';
    script.src = url;
    script.onload = callback;
    document.head.appendChild(script);
}

// Check window width and load scripts accordingly
if (window.innerWidth > 767) {
    // Load Swiper script for PC and initialize
    loadScript('https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', () => {
        initializeChangeMap();
        initializeJSHomepage();
    });
} else {
    // Load Swiper script for mobile and initialize on user interaction
    const mobileRunScriptHomepage = () => {
        loadScript('https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', () => {
            initializeChangeMap();
            initializeJSHomepage();
        });
        window.removeEventListener('click', mobileRunScriptHomepage);
        window.removeEventListener('keydown', mobileRunScriptHomepage);
        window.removeEventListener('mousemove', mobileRunScriptHomepage);
        window.removeEventListener('scroll', mobileRunScriptHomepage);
    };

    window.addEventListener('click', mobileRunScriptHomepage);
    window.addEventListener('keydown', mobileRunScriptHomepage);
    window.addEventListener('mousemove', mobileRunScriptHomepage);
    window.addEventListener('scroll', mobileRunScriptHomepage);
}
