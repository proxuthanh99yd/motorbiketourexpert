document.addEventListener("DOMContentLoaded", function(){
    if(window.innerWidth < 768){
    const activeSlide = document.querySelector(".popularTours .swiper-slide-active")

        if(activeSlide){
            const btnViewDesPopularTour = document.querySelector(".popularTours .swiper-slide-active .tour-button-eye-mobile");
            var tourInfoDescriptions = document.querySelector(".popularTours .swiper-slide-active .tour-info-description:not(.pc)");
            btnViewDesPopularTour.addEventListener('click', () => {
        tourInfoDescriptions.classList.toggle("active");
    });
        }
    }
})	




if(window.innerWidth < 768 ){

var swiperWrapper = document.querySelector('.ourMotobikeSwiper .swiper-wrapper');

if (swiperWrapper) {
var newLink = document.createElement('a');

newLink.className = 'swiper-slide';
newLink.href = 'https://motorbiketourexpert.com/moderate-level-tours/';
var newSpan = document.createElement('span');

newSpan.textContent = 'VIEW ALL';

newLink.appendChild(newSpan);

swiperWrapper.appendChild(newLink);
}
}


if(window.innerWidth < 768){

// toggle Des PopularTour
var btnViewDesPopularTour = document.querySelectorAll(".tour-button-eye-mobile");
var tourInfoDescriptions = document.querySelectorAll(".popularTours .tour-info-description:not(.pc)");

btnViewDesPopularTour.forEach((item, index) => {
    console.log(index)
    item.addEventListener('click', () => {
        tourInfoDescriptions[index].classList.toggle("active");
    });
});

}
const listTab = document.querySelectorAll(".tourList-filter-category-wrapper .tourList-filter-category-item.btn-global");
const listCateTab = document.querySelectorAll(".tourList .tourList-category");

// Hiển thị nội dung của tab đầu tiên khi trang được tải và đặt màu sắc cho tab đầu tiên
listCateTab[0].style.display = 'flex';
listTab[0].style.background = "#222";
listTab[0].style.color = "#fff";

listTab.forEach((item, index) => {
item.addEventListener('click', () => {
    // Ẩn tất cả các nội dung của tab
    listCateTab.forEach((tab) => {
        tab.style.display = 'none';
    });

    // Hiển thị nội dung của tab được nhấn
    listCateTab[index].style.display = 'flex';

    // Đặt lại màu sắc của tất cả các tab
    listTab.forEach((tab) => {
        tab.style.background = "#fff";
        tab.style.color = "#1D1D1D";
    });

    // Đặt màu sắc cho tab được nhấn
    item.style.background = "#222";
    item.style.color = "#fff";
});
});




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
const searchTourSelect = document.querySelectorAll(
".banner-search-tour-input-label svg"
);
searchTourSelect.forEach((item, index) => {
selectArr[index] = false;
item.addEventListener("click", () => {
if (!selectArr[index]) {
    searchTourUl[index].style.visibility = "visible";
    searchTourUl[index].style.opacity = "1";
    selectArr[index] = true;
} else {
    searchTourUl[index].style.visibility = "hidden";
    searchTourUl[index].style.opacity = "0";
    selectArr[index] = false;
}
});
});

var popularTourSwiper = new Swiper(".popularTours", {
slidesPerView: 1,
navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
},
pagination: {
    el: ".swiper-pagination",
    clickable: true,
},
loop: true,
});
const btnViewAll = document.querySelector(".ppTours .view-all")
const btnNext = document.querySelector(".ppTours .swiper-button-next")
const popularTourSlide = document.querySelectorAll(
".popularTours .swiper-slide"
);
popularTourSwiper.on('slideChange',() => {
if(popularTourSwiper.realIndex === popularTourSlide.length - 1){
    btnViewAll.style.display = 'flex'
    btnNext.style.display = 'none'
}else{
    btnViewAll.style.display = 'none'
    btnNext.style.display = 'flex'
}
})




popularTourSlide.forEach((item, index)=>{
const tourThumbs = item.querySelectorAll(".tour-info-thumbs>div");
const tourThumbsImg = item.querySelectorAll(".tour-info-thumbs>div>img");
const mainPicture = item.querySelector(".main-pic-img");
if (tourThumbs[0]) {
mainPicture.src = tourThumbsImg[0].src
mainPicture.alt = tourThumbsImg[0].alt

}

tourThumbs.forEach((thumbItem, thumbIndex)=>{
thumbItem.addEventListener("click", function(){
    mainPicture.src = tourThumbsImg[thumbIndex].src
    mainPicture.alt = tourThumbsImg[thumbIndex].alt


})

})

})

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

const amazingDestinationSelect = document.querySelectorAll('.amazing-destinations-input')
let amazingDestinationUlOPen = []
amazingDestinationSelect.forEach((item, index) => {
amazingDestinationUlOPen[index] = false
const listSelect = item.querySelectorAll("ul li")
const btnDropdown = item.querySelector(".amazing-destinations-input-selected svg")
btnDropdown.addEventListener('click', () => {
if(!amazingDestinationUlOPen[index]){
    item.querySelector('ul').style.opacity = '1'
    amazingDestinationUlOPen[index] = true
}
else{
    item.querySelector('ul').style.opacity = '0'
    amazingDestinationUlOPen[index] = false
}
})
item.querySelector('.amazing-destinations-input-selected span').innerText = listSelect[0].innerText
listSelect.forEach((itm, indx) => {
itm.addEventListener('click', () => {
    item.querySelector('.amazing-destinations-input-selected span').innerText = itm.innerText
})
})
})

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
mainPicture.src = tourThumbsImg[0].src
mainPicture.alt = tourThumbsImg[0].alt

}

tourThumbs.forEach((thumbItem, thumbIndex)=>{
thumbItem.addEventListener("click", function(){
    mainPicture.src = tourThumbsImg[thumbIndex].src
    mainPicture.alt = tourThumbsImg[thumbIndex].alt

})

})

});



var tourGuideSwiper = new Swiper(".tourGuideSwiper", {
navigation: {
nextEl: ".swiper-button-next",
prevEl: ".swiper-button-prev",
},
breakpoints: {
240: {
    slidesPerView: 1.4,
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
0:{
    slidesPerView: "auto",
    spaceBetween: 16,
},
768: {
    slidesPerView: 2,
    spaceBetween: 24,
},
},
});
const liseBikeSl = document.querySelectorAll(".ourMotobikeSwiper .swiper-slide")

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

const faqList = document.querySelectorAll(".faq-item")

faqList.forEach((faqItem, index)=>{

const header = faqItem.querySelector(".faq-item-visible");
const des = faqItem.querySelector(".content-faq")
header.addEventListener("click", function(){
if(faqItem.className.includes("faq-item-active")){
    des.style.height = 0
    faqItem.classList.remove("faq-item-active");

}else{
    faqItem.classList.add("faq-item-active")
    des.style.height = des.scrollHeight + "px"

}

faqList.forEach((subItem, subIndex)=>{
    const des = subItem.querySelector(".content-faq")
    if(subIndex !== index){
        subItem.classList.remove("faq-item-active")
        des.style.height = 0
    }

})


})


})



const bestVietNamBtn = document.querySelector(".best-vietname-mb button:nth-child(3)")
const bestVietNamBtnClose = document.querySelector(".best-vietname-mb button:nth-child(4)")
bestVietNamBtn.addEventListener('click', () => {
bestVietNamBtn.style.display = 'none'
bestVietNamBtnClose.style.display = 'block'
document.querySelector(".best-vietname-mb>.best-content").classList.add("active")
})
bestVietNamBtnClose.addEventListener('click', () => {
bestVietNamBtn.style.display = 'block'
bestVietNamBtnClose.style.display = 'none'
document.querySelector(".best-vietname-mb>.best-content").classList.remove("active")
})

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
availableJoinItem[10].classList.add("active");

document
.querySelector(".about-mte-description-button-mb")
.addEventListener("click", () => {
document.querySelector(".about-mte-description").style.height =
"fit-content";

document.querySelectorAll(".about-mte-description-item p").forEach(item=>{
item.classList.add("about-mte-description-item-p")

})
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

//
let isOpenDropdownInfo = false;
let isOpenDropdownTour = false;

function showDropdownFooter() {
let labelInfoDropdown = document.getElementById("inforFooterDropdown");
let dropdownInfor = document.getElementById("dropdownInfoFooter");

if (isOpenDropdownInfo) {
isOpenDropdownInfo = false;
labelInfoDropdown.style.paddingBottom = "0px";
} else {
isOpenDropdownInfo = true;
labelInfoDropdown.style.paddingBottom = `${dropdownInfor.offsetHeight}px`;
}
}

function showDropdownTourFooter() {
let labelInfoDropdown = document.getElementById("labelTourDropdownFooter");
let dropdownInfor = document.getElementById("dropdownTourFooter");

if (isOpenDropdownTour) {
isOpenDropdownTour = false;
labelInfoDropdown.style.paddingBottom = "0px";
} else {
isOpenDropdownTour = true;
labelInfoDropdown.style.paddingBottom = `${dropdownInfor.offsetHeight}px`;
}
}



let isOpenDropdownTourMenu = false;
let isOpenDropdownAboutUsMenu = false;



function showDropdownTourMenu() {
let labelInfoMenu = document.getElementById("list-tour-tab-menu");
let dropdownMenu = document.getElementById("tour-tab-menu-ul");
let icon = document.getElementById('icon-arrow-tour-tab-menu');

const rotation = isOpenDropdownTourMenu ? '0deg' : '180deg';

icon.style.transform = `rotate(${rotation})`;

if (isOpenDropdownTourMenu) {
isOpenDropdownTourMenu = false;
labelInfoMenu.style.paddingBottom = "0px";
} else {
isOpenDropdownTourMenu = true;
labelInfoMenu.style.paddingBottom = `${dropdownMenu.offsetHeight + 15}px`;
}
}


function showDropdownAboutUsMenu() {
let labelInfoMenu = document.getElementById("list-about-us-tab-menu");
let dropdownMenu = document.getElementById("about-us-tab-menu-ul");
let icon = document.getElementById('icon-arrow-about-tab-menu');

const rotation = isOpenDropdownTourMenu ? '0deg' : '180deg';

icon.style.transform = `rotate(${rotation})`;

if (isOpenDropdownTourMenu) {
isOpenDropdownTourMenu = false;
labelInfoMenu.style.paddingBottom = "0px";
} else {
isOpenDropdownTourMenu = true;
labelInfoMenu.style.paddingBottom = `${dropdownMenu.offsetHeight + 15}px`;
}
}


// dropdown tab tour menu



document.querySelectorAll(".menu-trigger").forEach((item)=>{
item.addEventListener("click", () => {
document.querySelector(".tab-menu").style.transform = "translateX(0)";
});

})

// document
//   .querySelector(".tab-menu .header-logo svg")
//   .addEventListener("click", () => {
//     document.querySelector(".tab-menu").style.transform = "translateX(-100%)";
//   });

const tourInfoPopup = document.querySelectorAll(
".tourList-slide-info-img-hover"
);

const tourInfoPopupMb = document.querySelectorAll(
".tourList-slide-info-img-hover-mb"
);

const tourInfoContainer = document.querySelectorAll(
".tourList-swiper-info"
);


const seeDetailBtn = document.querySelectorAll(".tour-item-btn>div:last-child");


if(window.innerWidth > 1024){
let tourInfoPopupOpen = [];
seeDetailBtn.forEach((item, index) => {
tourInfoPopupOpen[index] = false;
item.addEventListener("click", () => {
    tourInfoContainer.forEach(item =>{
        item.style.zIndex = 10
    })  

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
    tourInfoContainer.forEach(item =>{
        item.style.zIndex = 10
    })
    for (let i = 0; i < seeDetailBtn.length; i++) {
        if (i != index) {
            tourInfoPopup[i].style.opacity = "0";
            tourInfoContainer.forEach(item =>{
                item.style.zIndex = 0
            })
        }
    }

    tourInfoContainer.forEach(item =>{
        item.style.zIndex = 10
    })
});
item.addEventListener("mouseleave", () => {
    tourInfoPopup[index].style.opacity = "0";
    tourInfoPopupOpen[index] = false;

    tourInfoContainer.forEach(item =>{
        item.style.zIndex = 0
    })

    tourInfoContainer.forEach(item =>{
        item.style.zIndex = 0
    })
});
});

} else if(window.innerWidth <= 1024){
Array.from(seeDetailBtn).forEach((item, index) => {
item.addEventListener("click", () => {
    if (!tourInfoPopupMb[index].style.opacity||tourInfoPopupMb[index].style.opacity == "0" ) {
        tourInfoPopupMb[index].style.opacity = 1;
        tourInfoPopupMb[index].style.zIndex = 1;
    } else {
        tourInfoPopupMb[index].style.opacity = 0;
        tourInfoPopupMb[index].style.zIndex = -1;
    }
});
});
}





const tourInfoPopupMostPopular = document.querySelectorAll(
".hover-most-popular"
);
const seeDetailBtnMostPopular = document.querySelectorAll(".tour-button-eye-mobile");
let tourInfoPopupOpenMostPopular = [];
seeDetailBtnMostPopular.forEach((item, index) => {
tourInfoPopupOpenMostPopular[index] = false;
item.addEventListener("click", () => {
if (!tourInfoPopupOpenMostPopular[index]) {

    tourInfoPopupMostPopular[index].style.opacity = "1";
    for (let i = 0; i < seeDetailBtnMostPopular.length; i++) {
        if (i != index) {
            tourInfoPopupMostPopular[i].style.opacity = "0";
        }
    }
    tourInfoPopupOpenMostPopular[index] = true;
} else {
    tourInfoPopupMostPopular[index].style.opacity = "0";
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
breakpoints:{
768:{
    slidesPerView: 2.5,	
}
}
});


// function search tour banner
// document.getElementById('button-search-banner-tour').addEventListener('click', function() {
// 	window.location.href = 'https://motorbiketourexpert.com/motorbike-tours-vietnam';
// });
// handle navbar scroll
const ElementMenuTrigger = document.getElementsByClassName('menu-trigger')[0];
const contentElement = document.getElementById('navbar-header');
const contentElementBanner = document.getElementById('id-homepage-banner');

var chieuRongManHinh = window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth;  

document.getElementById('Vector').style.stroke = "white";
document.getElementById('Vector-group').style.stroke = "white";
document.getElementById('vector-path').style.fill = "white";
document.getElementById('vector-group-path').style.fill = "white";

window.addEventListener('scroll', function() {
	const tabBarHeader = document.getElementsByClassName('tab-navbar-header');



	// Lấy vị trí hiện tại của trang
	var scrollPosition = window.scrollY;

	var heightChangeClassBanner;

	if(chieuRongManHinh <= 766){
		// 148rem = 2368 px;
		heightChangeClassBanner = contentElementBanner.offsetHeight;

	} else {
		heightChangeClassBanner = window.innerHeight - 50;
	}


	if (scrollPosition >= contentElementBanner.offsetHeight - 50) {
		contentElement.classList.add('background-color-change');


		if(chieuRongManHinh <= 767){
			ElementMenuTrigger.style.display = "none";
		}

		//document.getElementById('Vector').style.fill = "black";
		//document.getElementById('Vector-group').style.fill = "black";
		document.getElementById('Vector').style.stroke = "black";
		document.getElementById('Vector-group').style.stroke = "black";
		document.getElementById('vector-path').style.fill = "black";
		document.getElementById('vector-group-path').style.fill = "black";

		for (var i = 0; i < tabBarHeader.length; i++) {
			tabBarHeader[i].classList.add('color-tab-header');
		}
	} else {
		contentElement.classList.remove('background-color-change');


		if(chieuRongManHinh <= 766){
			ElementMenuTrigger.style.display = "block";
		}

		document.getElementById('Vector').style.stroke = "white";
		document.getElementById('Vector-group').style.stroke = "white";
		//document.getElementById('Vector').style.fill = "white";
		//document.getElementById('Vector-group').style.fill = "white";
		document.getElementById('vector-path').style.fill = "white";
		document.getElementById('vector-group-path').style.fill = "white";

		contentElement.classList.remove('background-color-change');
		for (var i = 0; i < tabBarHeader.length; i++) {
			tabBarHeader[i].classList.remove('color-tab-header');
		}
	}
});

// handle close sidebar menu mobile

const btnClose = document.querySelector(".close-btn-bar")
const tabMenu = document.querySelector('.tab-menu')
btnClose.addEventListener('click',() => {
	tabMenu.style.transform = 'translateX(-100%)'
})	

// 			
const bookTour = document.querySelectorAll(".book-tour");
const bookTourPopup = document.querySelector(".popup-booktour")
bookTour.forEach((item, index) => {
	item.addEventListener('click', () => {
		bookTourPopup.style.visibility = 'visible'
		bookTourPopup.style.opacity = '1'
	})
})
const bookTourClose = document.querySelector(".book-tour-form-close")
bookTourClose.addEventListener('click', () => {
	bookTourPopup.style.visibility = 'hidden'
	bookTourPopup.style.opacity = '0'
})

// 			handle scroll icon fixed
const scrollToTop = document.querySelector(".scroll-circle")
if(scrollToTop){
	scrollToTop.addEventListener("click", function(){
		const banner = document.getElementById("id-homepage-banner");
		banner.scrollIntoView({ behavior: "smooth" })
	})
}

// let triangle = document.getElementById("triangle");
if(triangle){
	let length = triangle.getTotalLength();

	triangle.style.strokeDasharray = length;

	triangle.style.strokeDashoffset = length;

	window.addEventListener("scroll", myFunction);

	function myFunction() {
		let scrollpercent = (document.body.scrollTop + document.documentElement.scrollTop) / (document.documentElement.scrollHeight - document.documentElement.clientHeight);
		let draw = length * scrollpercent;
		triangle.style.strokeDashoffset = length - draw;
	}

} 

// 			handle open icon

const bannerHeight = document.querySelector(".homepage-banner").clientHeight
window.addEventListener('scroll',() => {
	if(window.scrollY > bannerHeight/2){
		document.querySelector(".list-contact-banner").style.transform = 'translateX(0)'
	}else{
		document.querySelector(".list-contact-banner").style.transform = 'translateX(200%)'
	}
})

// handle change image navbar
	
		const img_tour = document.querySelectorAll(".img-tour img")
        const list_tour = document.querySelectorAll(".hover-popup-tour > div:first-child > li")
        list_tour.forEach((item,index) => {
          item.addEventListener('mouseover' ,() => {
            img_tour.forEach(img => {
              img.style.display = 'none';
            });
            img_tour[index].style.display = 'block';
          })
        })

		const img_about_us = document.querySelectorAll(".img-about-us img")
		const list_about_us = document.querySelectorAll(".hover-popup-about-us > div:nth-child(2) > li")
		list_about_us.forEach((item,index) => {
          item.addEventListener('mouseover' ,() => {
            img_about_us.forEach(img => {
              img.style.display = 'none';
            });
            img_about_us[index].style.display = 'block';
          })
        })
// handle change map
const imgMapChange = document.querySelector(".about-mte-expert .about-mte-right > img")
const listMap = [
"https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/sapaMap.svg",
"https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/hagiangMap.svg",
"https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/caobangMap.svg",
"https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/hanoiMap.svg",
"https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/hueMap.svg",
"https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/hoianMap.svg",
"https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/taynguyenMap.svg",
"https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/hcmMap.svg",
"https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/mekongMap.svg",
"https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/hcmTrailMap.svg"
]

const mapHover = document.querySelectorAll(".about-mte-expert .about-mte-right > span")
if(window.innerWidth < 768){
mapHover.forEach((item,index) => {
  item.addEventListener('click',() => {
    imgMapChange.src = listMap[index]
  })
})
}else{
mapHover.forEach((item,index) => {
  item.addEventListener('mouseover',() => {
    imgMapChange.src = listMap[index]
  })
})
}


	












