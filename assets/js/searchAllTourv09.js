//  =========================================================================================================================================================================

// function trả về template item tour

function createTourItem(data) {
    return `<div class="all-tours-item">
  <div class="tourList-slide-info">
    <div class="tourList-slide-info-img">
      <a
        href="/${data.slug}"
      >
        <img
          src="${data.thumb}"
          alt=" ${data.name}"
        />
      </a>
    </div>
    <div class="tour-item-price">From <span> ${data.price} USD </span></div>
    <h3 class="tour-item-title">
      <a
        href="/${data.slug}"
      >
        ${data.name}</a
      >
    </h3>
    <div class="tour-info-list">
      <div class="tour-info-detail-item">
        <img
          src="/wp-content/uploads/2023/12/Group-1.svg"
        />
        <span> Duration: </span>
        <span>  ${data.duration}</span>
      </div>
      <div class="tour-info-detail-item">
        <img
          src="/wp-content/uploads/2023/12/Component-147.svg"
        />
        <span> Destinations: </span>
        <span>  ${data.short_destination} </span>
      </div>
      <div class="tour-info-detail-item">
        <img
          src="/wp-content/uploads/2023/12/ROAD.svg"
        />
        <span> Tour Level: </span>
        <span> ${data.tour_level} </span>
      </div>
    </div>
  </div>
  <div class="tour-item-btn">
    <button
      class="book-tour-btn-g btn-global book-tour-by-item"
      data-slug="${data.id}"
    >
      <a href="javascript:void(0)">BOOK NOW &nbsp; <span>+</span> </a>
    </button>
    <button class="details-btn btn-global">
      <a
        href="/${data.slug}"
      >
        Details &nbsp;
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="17"
          height="16"
          viewBox="0 0 17 16"
          fill="none"
        >
          <path
            d="M4.08398 8H13.4173M13.4173 8L9.41732 4M13.4173 8L9.41732 12"
            stroke="white"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
          ></path>
        </svg>
      </a>
    </button>
    <div>
      <svg
        xmlns="http://www.w3.org/2000/svg"
        width="22"
        height="22"
        viewBox="0 0 22 22"
        fill="none"
      >
        <path
          d="M3.63845 12.5565C5.19545 14.1044 7.91084 16.2499 11.0002 16.2499C14.0895 16.2499 16.8043 14.1044 18.3614 12.5565C18.772 12.1482 18.978 11.9434 19.1088 11.5426C19.202 11.2566 19.202 10.7434 19.1088 10.4574C18.978 10.0566 18.772 9.85174 18.3613 9.44347C16.8043 7.89557 14.0895 5.75 11.0002 5.75C7.91084 5.75 5.19545 7.89557 3.63845 9.44347C3.2275 9.85202 3.022 10.0564 2.8912 10.4574C2.79791 10.7434 2.79791 11.2566 2.8912 11.5426C3.022 11.9436 3.22749 12.1479 3.63845 12.5565Z"
          stroke="#262626"
          stroke-width="1.75"
          stroke-linecap="round"
          stroke-linejoin="round"
        ></path>
        <path
          d="M9.25 11C9.25 11.9665 10.0335 12.75 11 12.75C11.9665 12.75 12.75 11.9665 12.75 11C12.75 10.0335 11.9665 9.25 11 9.25C10.0335 9.25 9.25 10.0335 9.25 11Z"
          stroke="#262626"
          stroke-width="1.75"
          stroke-linecap="round"
          stroke-linejoin="round"
        ></path>
      </svg>
    </div>
  </div>
  <div
    class="tourList-slide-info-img-hover"
    style="
      background: linear-gradient(
          180deg,
          rgba(0, 0, 0, 0.7) 0%,
          rgba(0, 0, 0, 0.7) 100%
        ),
        url(${data.thumb});
      background-position: center;
      background-size: cover;
      background-repeat: no-repeat;
    "
  >
    <img
      data-src="/wp-content/uploads/2023/12/bg.jpg"
      alt=""
      class="info-img-hover-bg"
    /><noscript
      ><img
        src="/wp-content/uploads/2023/12/bg.jpg"
        alt=""
        class="info-img-hover-bg"
    /></noscript>
    <div class="info-img-hover-header">
      <p class="info-img-hover-header-title">
        ${data.name}
      </p>
      <div class="info-img-hover-header-price">
        <span>From</span>
        <span>${data.price}</span>
      </div>
    </div>
    <div class="info-img-hover-sub">
      <div class="info-img-hover-sub-item">
        <img
          src="/wp-content/uploads/2023/12/Group-12.svg"
          alt=""
        />
        <span>Duration:</span>
        <span> ${data.duration} </span>
      </div>
      <div class="info-img-hover-sub-item">
        <img
          src="/wp-content/uploads/2023/12/ROAD-1.svg"
          alt=""
        />
        <span> Tour Level: </span>
        <span> ${data.tour_level} </span>
      </div>
    </div>
    <div class="info-img-hover-main">
      <div class="info-img-hover-main-highlight">
        <div>HIGHLIGHT</div>
        ${data.highlight}
      </div>
      <div class="info-img-hover-main-destination">
        <div>DESTINATIONS:</div>
        <ol>
          ${data.destination.map((dest) => `<li>${dest}</li>`).join("")}
        </ol>
      </div>
    </div>
  </div>
</div>
`;
}

// Khởi tạo biến mặc định ban đầu
let our_tour = "";
let start = "";
let day = "";
let level = "";
// let date_order = "";
let most_view_order = "";
let price_order = "";
// Danh sách các thẻ li trong dropdown
const listTable_Choose = document.querySelectorAll(".banner-search-tour li");

// Danh sách các thẻ li sort
const listSort = document.querySelectorAll("#sortby li");
const listSort_text = []; // Khởi tạo một mảng để lưu trữ nội dung của các phần tử trong danh sách

listSort.forEach((item) => {
    listSort_text.push(item.textContent.trim()); // Thêm nội dung vào mảng
});

// danh sách thẻ span placeholader của dropdown
const listPlaceHolder = document.querySelectorAll(
    ".banner-search-tour-input-label > span"
);

// Danh sách các trang phân trang
const totalPage = document.querySelectorAll("#number-pages li");
let totalPage2 = document.querySelectorAll("#numberpage li");

// Danh sách nút x huỷ option
const listCancle = document.querySelectorAll(
    ".alltour-filter-selected .filter-left .filter-item svg"
);

// Hàm thêm query param vào URL
function addQueryParam(url, key, value) {
    return (
        url +
        (url.includes("?") ? "&" : "?") +
        key +
        "=" +
        encodeURIComponent(value)
    );
}

// Hàm gọi API lấy dữ liệu tour
function getDataTourApi(
    our_tour = "",
    start = "",
    page = 1,
    limit = 12,
    day = "",
    level = "",
    most_view_order = "",
    price_order = ""
) {
    // thêm loading
    const loadingElement = document.querySelector(".all-tours-list .loader");
    if (loadingElement) {
        loadingElement.classList.add("active");
    }

    // Tạo URL API với các tham số được truyền vào
    let url = "/wp-json/okhub/v1/gettour";
    url = addQueryParam(url, "our_tour", our_tour);
    url = addQueryParam(url, "start", start);
    url = addQueryParam(url, "page", page);
    url = addQueryParam(url, "limit", limit);
    url = addQueryParam(url, "day", day);
    url = addQueryParam(url, "level", level);
    url = addQueryParam(url, "most_view_order", most_view_order);
    url = addQueryParam(url, "price_order", price_order);

    // Gọi API bằng phương thức fetch
    fetch(url, {
        method: "GET",
        headers: {
            "Content-Type": "application/json",
        },
    })
        .then((res) => res.json())
        .then((data) => {
            if (loadingElement) {
                loadingElement.classList.remove("active");
            }
            // Cập nhật danh sách tour sau khi nhận được dữ liệu từ API
            updateToursList(data);
            // Lấy giá trị của tham số 'page' từ URL
            const urlParams = new URLSearchParams(window.location.search);
            const currentPage = parseInt(urlParams.get("page")) || 1; // Giá trị mặc định là 1 nếu không tìm thấy tham số 'page'

            // Lấy danh sách các thẻ li trong ul có id là 'pagenumber'
            const pageItems = document.querySelectorAll("#numberpage li");

            // Lặp qua từng thẻ li để so sánh với giá trị của page
            pageItems.forEach((item) => {
                const pageNumber = parseInt(item.textContent);
                if (pageNumber === currentPage) {
                    item.classList.add("current");
                } else {
                    item.classList.remove("current");
                }
            });

            const tourItemBtn1 =
                document.querySelectorAll(".tour-item-btn>div");
            const tourItemHover1 = document.querySelectorAll(
                ".tourList-slide-info-img-hover"
            );
            const popularTourSlide1 =
                document.querySelectorAll(".all-tours-item");

            function myViewFunction1(x1) {
                if (x1.matches) {
                    // If media query matches
                    let viewed = [];
                    tourItemBtn1.forEach((item, index) => {
                        viewed[index] = false;
                        item.addEventListener("click", () => {
                            if (!viewed[index]) {
                                tourItemHover1[index].style.visibility =
                                    "visible";
                                tourItemHover1[index].style.opacity = "1";
                                viewed[index] = true;
                            } else {
                                tourItemHover1[index].style.visibility =
                                    "hidden";
                                tourItemHover1[index].style.opacity = "0";
                                viewed[index] = false;
                            }
                        });
                    });
                } else {
                    tourItemBtn1.forEach((item, index) => {
                        item.addEventListener("mouseenter", () => {
                            tourItemHover1[index].style.visibility = "visible";
                            tourItemHover1[index].style.opacity = "1";
                            popularTourSlide1[index].style.zIndex = "2";
                        });
                        item.addEventListener("mouseleave", () => {
                            tourItemHover1[index].style.visibility = "hidden";
                            tourItemHover1[index].style.opacity = "0";
                            popularTourSlide1[index].style.zIndex = "1";
                        });
                    });
                }
            }

            // Create a MediaQueryList object
            var x1 = window.matchMedia("(max-width: 767px)");

            // Call listener function at run time
            myViewFunction1(x1);

            // Attach listener function on state changes
            x1.addEventListener("change", function () {
                myViewFunction1(x1);
            });
        })
        .catch((error) => {
            console.error("Error:", error);
        });
}

function getContentOurTour(our_tour = "") {
    // Tạo URL API với các tham số được truyền vào
    let url = "/wp-json/okhub/v1/getcontent";
    url = addQueryParam(url, "our_tour", our_tour);

    // Gọi API bằng phương thức fetch
    fetch(url, {
        method: "GET",
        headers: {
            "Content-Type": "application/json",
        },
    })
        .then((res) => res.json())
        .then((data) => {
            // Cập nhật content cuối bài sau khi nhận được dữ liệu từ API
            const dataContent = document.querySelector(
                ".northern-vietnam-content"
            );
            const boxContent = document.querySelector(
                ".northern-vietnam-overview"
            );
            const btnSeemore = document.querySelector(
                ".overview-btn > button:first-child"
            );
            const title_content = document.querySelector(
                ".northern-vietnam-overview .section-title"
            );
            // Kiểm tra nếu data là rỗng hoặc null thì ẩn dataContent đi
            if (
                data.content === null ||
                data.content === undefined ||
                data.content === ""
            ) {
                boxContent.style.display = "none";
                btnSeemore.style.display = "none";
            } else {
                boxContent.style.display = "block"; // Hiển thị lại nếu trước đó đã ẩn
                btnSeemore.style.display = "flex";
                dataContent.innerHTML = ""; // Xóa nội dung cũ
                const tempDiv = document.createElement("div");
                tempDiv.innerHTML = data.content;
                while (tempDiv.firstChild) {
                    dataContent.appendChild(tempDiv.firstChild);
                }
                if (title_content) {
                    title_content.innerHTML = "";
                    title_content.innerHTML = data.titleContent;
                }
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        });
}

//  Hàm cập nhật số trang
function updatePagination(totalItems) {
    const itemsPerPage = 12;
    const totalPages = Math.ceil(totalItems / itemsPerPage); // Tính toán số lượng trang

    const numberPage = document.getElementById("numberpage");
    numberPage.innerHTML = ""; // Xóa nội dung cũ của numberpage trước khi cập nhật lại
    if (totalItems === 0) {
        return;
    }
    for (let i = 1; i <= totalPages; i++) {
        const li = document.createElement("li");
        li.textContent = i;
        numberPage.appendChild(li);
    }
    totalPage2 = document.querySelectorAll("#numberpage li");
    handlePageFilter();
}

// Hàm cập nhật danh sách tour
function updateToursList(data) {
    let allToursList = document.querySelector(".all-tours-list");
    if (allToursList) {
        allToursList.innerHTML = "";

        if (!data || data.data.status === 404) {
            // Kiểm tra nếu không có data hoặc data rỗng
            const messageElement = document.createElement("div");
            messageElement.textContent = "No tours found";
            allToursList.appendChild(messageElement);
            // Tạo một thẻ cha mới có class là 'loader'
            const loaderContainer = document.createElement("div");
            loaderContainer.classList.add("loader");
            // Tạo thẻ con với class là 'loading'
            const loadingElement = document.createElement("div");
            loadingElement.classList.add("loading");
            // Gắn thẻ con vào thẻ cha
            loaderContainer.appendChild(loadingElement);
            allToursList.appendChild(loaderContainer);
            updatePagination(0);
            return; // Kết thúc hàm nếu không có data
        }

        data.data.forEach((tour) => {
            const tourHTML = createTourItem(tour);
            // Thêm HTML của mỗi tour vào allToursList
            allToursList.insertAdjacentHTML("beforeend", tourHTML);
        });
        // Tạo một thẻ cha mới có class là 'loader'
        const loaderContainer = document.createElement("div");
        loaderContainer.classList.add("loader");
        // Tạo thẻ con với class là 'loading'
        const loadingElement = document.createElement("div");
        loadingElement.classList.add("loading");
        // Gắn thẻ con vào thẻ cha
        loaderContainer.appendChild(loadingElement);
        allToursList.appendChild(loaderContainer);
        updatePagination(data.countItem);
    }
}

// Hàm xử lý khi click vào một trang cụ thể
function handlePageClick(page) {
    // Lấy danh sách các phần tử filter-item
    const filterItems = document.querySelectorAll(".filter-left .filter-item");
    // Duyệt qua từng phần tử filter-item
    filterItems.forEach((item, index) => {
        // Lấy thẻ span bên trong phần tử filter-item
        const span = item.querySelector("span");

        // Lấy nội dung của thẻ span
        const spanContent = span.textContent.trim();

        // Dựa vào index của phần tử filter-item để xác định loại thông tin
        switch (index) {
            case 0:
                our_tour = spanContent;
                break;
            case 1:
                start = spanContent;
                break;
            case 2:
                day = spanContent;
                break;
            case 3:
                level = spanContent;
                break;
            default:
                break;
        }
    });

    // Kiểm tra xem có nên bao gồm trang hay không
    const shouldIncludePage = Array.from(filterItems).some(
        (item) => window.getComputedStyle(item).display === "block"
    );

    // Gọi hàm getDataTourApi với các tham số đã được cập nhật
    getDataTourApi(
        our_tour,
        start,
        shouldIncludePage ? page : page,
        12,
        day,
        level,
        most_view_order,
        price_order
    );
}

// Xử lý sự kiện click cho mỗi trang phân trang
totalPage.forEach((page, index) => {
    page.addEventListener("click", () => {
        // Truyền số trang được chọn vào hàm xử lý
        handlePageClick(index + 1); // index + 1 vì index bắt đầu từ 0
        // Truyền biến page lên url để xử lý css
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set("page", index + 1);
        const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
        window.history.pushState({ path: newUrl }, "", newUrl);
    });
});

// Hàm xử lý khi phân trang lại mà k có totalpage => sử dụng totalPage2
function handlePageFilter() {
    // 	let date_order = '';
    let most_view_order = "";
    let price_order = "";
    totalPage2.forEach((page, index) => {
        page.addEventListener("click", () => {
            page.classList.add("current");
            const condition_order = document
                .querySelector(".filter-right-wrapper > span")
                .textContent.trim();
            if (condition_order === "Most viewed") {
                most_view_order = "DESC";
                price_order = "";
            } else if (condition_order === "Price from lowest") {
                price_order = "ASC";
                most_view_order = "";
            } else if (condition_order === "Price from highest") {
                price_order = "DESC";
                most_view_order = "";
            }
            // Truyền số trang được chọn vào hàm xử lý
            getDataTourApi(
                our_tour,
                start,
                index + 1,
                12,
                day,
                level,
                most_view_order,
                price_order
            );

            // Truyền biến page lên url để xử lý css
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set("page", index + 1);
            const newUrl = `${
                window.location.pathname
            }?${urlParams.toString()}`;
            window.history.pushState({ path: newUrl }, "", newUrl);
        });
    });
}
const condition_order = document.querySelector(".filter-right-wrapper > span");
// Xử lý sự kiện click cho mỗi lựa chọn trong dropdown
if (window.innerWidth > 768) {
    listTable_Choose.forEach((li, index) => {
        li.addEventListener("click", (e) => {
            if (li.parentElement.classList.contains("outTour")) {
                our_tour = li.textContent.trim();
                getContentOurTour(our_tour);
            } else if (li.parentElement.classList.contains("start")) {
                start = li.textContent.trim();
            } else if (li.parentElement.classList.contains("day")) {
                day = li.textContent.trim();
            } else if (li.parentElement.classList.contains("level")) {
                level = li.textContent.trim();
            }
            condition_order.textContent = "";
            getDataTourApi(our_tour, start, 1, 12, day, level);
            // Truyền biến page lên url để xử lý css
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set("page", 1);
            const newUrl = `${
                window.location.pathname
            }?${urlParams.toString()}`;
            window.history.pushState({ path: newUrl }, "", newUrl);
        });
    });
}
// Xử lý sự kiện click vào nút x để clear option hiện tại

listCancle.forEach((item, index) => {
    item.addEventListener("click", () => {
        const span = item.parentElement.querySelector("span");
        condition_order.textContent = "";
        if (span) {
            // Đặt nội dung của thẻ span thành chuỗi rỗng
            span.textContent = "";
            listPlaceHolder[index].textContent;
            switch (index) {
                case 0:
                    listPlaceHolder[index].textContent = "Choose our tour";
                    break;
                case 1:
                    listPlaceHolder[index].textContent = "Choose start city";
                    break;
                case 2:
                    listPlaceHolder[index].textContent = "Number of days";
                    break;
                case 3:
                    listPlaceHolder[index].textContent = "Tour level";
                    break;
            }
            // Gọi hàm handlePageClick với trang 1
            handlePageClick(1);
        }
    });
});

// xử lý truyền dữ liệu từ trang home sang
window.onload = function () {
    let urlParams = new URLSearchParams(window.location.search);
    let start = urlParams.get("start");
    let level = urlParams.get("level") || "";
    let day = urlParams.get("day") || "";
    let our_tour = urlParams.get("our_tour") || "";
    let most_view_order = "DESC";
    // 	gọi khi chuyển từ trang home
    if (start !== null && level !== null && day !== null && our_tour !== null) {
        getDataTourApi(
            our_tour,
            start,
            1,
            12,
            atob(day),
            level,
            most_view_order
        );
        if (our_tour !== "") {
            getContentOurTour(our_tour);
        }
    }
    // 	gọi khi click trực tiếp vào trang tour
    if (our_tour === null || our_tour === "") {
        let defaultOurTour = "Vietnam motorbike tours";
        getContentOurTour(defaultOurTour);
    }

    // 	if(level !== null || level !== ""){
    // 		getDataTourApi(our_tour, start, 1, 12, atob(day), level,most_view_order);
    // 	}
};

// Xử lý sự kiện sort
listSort.forEach((item, index) => {
    item.addEventListener("click", () => {
        const data_sort = item.getAttribute("data-sort");
        //         let date_order = '';
        let price_order = "";
        let most_view_order = "";

        // Sử dụng switch-case để xác định thứ tự sắp xếp dựa trên index của phần tử được nhấp
        switch (index) {
            case 0:
                most_view_order = "DESC";
                break;
            case 1:
                price_order = "ASC";
                break;
            case 2:
                price_order = "DESC";
                break;
            //             case 3:
            //                 price_order = 'DESC';
            //                 break;
        }

        // Gọi hàm getDataTourApi với các tham số đã xác định
        getDataTourApi(
            our_tour,
            start,
            1,
            12,
            day,
            level,
            most_view_order,
            price_order
        );
        // Truyền biến page lên url để xử lý css
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set("page", 1);
        const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
        window.history.pushState({ path: newUrl }, "", newUrl);
    });
});

// Xử lý sự kiện sort trên MB
if (window.innerWidth < 768) {
    const listSortMb = document.querySelectorAll(".sort-mb > div");
    if (listSortMb) {
        listSortMb[0].classList.add("active");
        listSortMb.forEach((item, index) => {
            item.addEventListener("click", () => {
                let most_view_order = "";
                let price_order = "";
                listSortMb.forEach((list) => {
                    list.classList.remove("active");
                });
                item.classList.add("active");
                // Sử dụng switch-case để xác định thứ tự sắp xếp dựa trên index của phần tử được nhấp
                switch (index) {
                    case 0:
                        most_view_order = "DESC";
                        break;
                    case 1:
                        price_order = "ASC";
                        break;
                    case 2:
                        price_order = "DESC";
                        break;
                    // 					case 3:
                    // 						price_order = 'DESC';
                    // 						break;
                }
                let our_tour_content = document
                    .querySelector(
                        ".banner-search-tour-input.our-tour .banner-search-tour-input-label > span"
                    )
                    .textContent.trim();
                let our_tour =
                    our_tour_content === "Choose Our Tour"
                        ? ""
                        : our_tour_content;
                let start_content = document
                    .querySelector(
                        ".banner-search-tour-input.start .banner-search-tour-input-label > span"
                    )
                    .textContent.trim();
                let start =
                    start_content === "Choose start city" ? "" : start_content;
                let day_content = document
                    .querySelector(
                        ".banner-search-tour-input.number-day .banner-search-tour-input-label > span"
                    )
                    .textContent.trim();
                let day = day_content === "Number of days" ? "" : day_content;
                let level_content = document
                    .querySelector(
                        ".banner-search-tour-input.level .banner-search-tour-input-label > span"
                    )
                    .textContent.trim();
                let level = level_content === "Tour level" ? "" : level_content;
                // Gọi hàm getDataTourApi với các tham số đã xác định
                getDataTourApi(
                    our_tour,
                    start,
                    1,
                    12,
                    day,
                    level,
                    most_view_order,
                    price_order
                );
                // Truyền biến page lên url để xử lý css
                const urlParams = new URLSearchParams(window.location.search);
                urlParams.set("page", 1);
                const newUrl = `${
                    window.location.pathname
                }?${urlParams.toString()}`;
                window.history.pushState({ path: newUrl }, "", newUrl);
            });
        });
    }
}
