let contact_departure_mode_wrap = null;
let contact_departure_custom_wrap = null;
let contact_departure_custom_input = null;
let contact_departure_mode_inputs = [];

function normalizeHomeDepartureFieldLayout() {
  const departureWrap = document.querySelector(
    ".popup-booktour-with-tour span[data-name='departureDateContactUi']"
  );

  if (!departureWrap) {
    return;
  }

  departureWrap.querySelectorAll(":scope > br").forEach((lineBreak) => {
    lineBreak.remove();
  });

  const parentParagraph = departureWrap.parentElement;
  if (parentParagraph && parentParagraph.tagName === "P") {
    const paragraphChildren = Array.from(parentParagraph.childNodes).filter(
      (node) => !(node.nodeType === Node.TEXT_NODE && !node.textContent.trim())
    );
    const containsOnlyDepartureField = paragraphChildren.every((node) => {
      return (
        node === departureWrap ||
        (node.nodeType === Node.ELEMENT_NODE && node.tagName === "BR")
      );
    });

    if (containsOnlyDepartureField) {
      parentParagraph.replaceWith(departureWrap);
    }
  }
}

function ensureDepartureDateModeControls() {
  const contact_departure_wrap = document.querySelector(
    ".popup-booktour-with-tour span[data-name='departureDateContactUi']"
  );

  if (!contact_departure_wrap) {
    return;
  }

  contact_departure_mode_wrap = document.querySelector(
    ".popup-booktour-with-tour [data-departure-date-mode]"
  );
  contact_departure_custom_wrap = document.querySelector(
    ".popup-booktour-with-tour [data-departure-date-custom-ui]"
  );

  if (!contact_departure_mode_wrap) {
    contact_departure_mode_wrap = document.createElement("div");
    contact_departure_mode_wrap.className = "departure-date-mode";
    contact_departure_mode_wrap.setAttribute("data-departure-date-mode", "");
    contact_departure_mode_wrap.innerHTML =
      '<label class="departure-date-mode__option"><input type="radio" name="departureDateModeUi" value="scheduled" checked> <span>Scheduled departure</span></label>' +
      '<label class="departure-date-mode__option"><input type="radio" name="departureDateModeUi" value="custom"> <span>Choose my own date</span></label>';
    contact_departure_wrap.insertAdjacentElement(
      "beforebegin",
      contact_departure_mode_wrap
    );
  }

  if (!contact_departure_custom_wrap) {
    contact_departure_custom_wrap = document.createElement("span");
    contact_departure_custom_wrap.className = "departure-date-custom-ui";
    contact_departure_custom_wrap.setAttribute(
      "data-departure-date-custom-ui",
      ""
    );
    contact_departure_custom_wrap.innerHTML =
      '<input type="date" name="departureDateCustomUi" aria-label="Departure date">';
    contact_departure_wrap.insertAdjacentElement(
      "afterend",
      contact_departure_custom_wrap
    );
  }

  contact_departure_mode_inputs = Array.from(
    contact_departure_mode_wrap.querySelectorAll(
      "input[name='departureDateModeUi']"
    )
  );
  contact_departure_custom_input = contact_departure_custom_wrap.querySelector(
    "input[name='departureDateCustomUi']"
  );

  contact_departure_mode_inputs.forEach((modeInput) => {
    if (modeInput.dataset.departureModeBound === "true") {
      return;
    }
    modeInput.dataset.departureModeBound = "true";
    modeInput.addEventListener("change", syncDepartureDateModeValue);
  });

  if (
    contact_departure_custom_input &&
    contact_departure_custom_input.dataset.departureDateBound !== "true"
  ) {
    contact_departure_custom_input.dataset.departureDateBound = "true";
    contact_departure_custom_input.addEventListener(
      "input",
      syncDepartureDateModeValue
    );
    contact_departure_custom_input.addEventListener(
      "change",
      syncDepartureDateModeValue
    );
  }
}

function getSelectedDepartureDateMode() {
  const checkedMode = contact_departure_mode_inputs.find(
    (modeInput) => modeInput.checked
  );
  return checkedMode ? checkedMode.value : "scheduled";
}

function setDepartureDateMode(mode) {
  contact_departure_mode_inputs.forEach((modeInput) => {
    modeInput.checked = modeInput.value === mode;
  });
  syncDepartureDateModeValue();
}

function syncDepartureDateModeValue() {
  const contact_departure_wrap = document.querySelector(
    ".popup-booktour-with-tour span[data-name='departureDateContactUi']"
  );
  const contact_departure_select = document.querySelector(
    ".popup-booktour-with-tour select[name='departureDateContactUi']"
  );
  const contact_departure_hidden = document.querySelector(
    ".popup-booktour-with-tour input[name='departureDateContact']"
  );

  if (
    !contact_departure_wrap ||
    !contact_departure_select ||
    !contact_departure_hidden
  ) {
    return;
  }

  if (getSelectedDepartureDateMode() === "custom") {
    contact_departure_wrap.style.setProperty("display", "none", "important");
    contact_departure_select.required = false;

    if (contact_departure_custom_wrap) {
      contact_departure_custom_wrap.style.setProperty(
        "display",
        "block",
        "important"
      );
    }
    if (contact_departure_custom_input) {
      contact_departure_custom_input.required = true;
      contact_departure_hidden.value =
        contact_departure_custom_input.value.trim();
    }
    return;
  }

  contact_departure_wrap.style.setProperty("display", "block", "important");
  contact_departure_select.required = true;

  if (contact_departure_custom_wrap) {
    contact_departure_custom_wrap.style.setProperty(
      "display",
      "none",
      "important"
    );
  }
  if (contact_departure_custom_input) {
    contact_departure_custom_input.required = false;
  }

  contact_departure_hidden.value = contact_departure_select.value.trim();
}

function syncHomeDepartureDateField(tourData) {
  const contact_departure_wrap = document.querySelector(
    ".popup-booktour-with-tour span[data-name='departureDateContactUi']"
  );
  const contact_departure_select = document.querySelector(
    ".popup-booktour-with-tour select[name='departureDateContactUi']"
  );
  const contact_departure_hidden = document.querySelector(
    ".popup-booktour-with-tour input[name='departureDateContact']"
  );

  normalizeHomeDepartureFieldLayout();
  ensureDepartureDateModeControls();

  const hasDepartureDates =
    tourData &&
    tourData.hasCalendarDeparture === true &&
    Array.isArray(tourData.departureDates) &&
    tourData.departureDates.length > 0;

  if (
    !hasDepartureDates ||
    !contact_departure_wrap ||
    !contact_departure_select ||
    !contact_departure_hidden
  ) {
    if (contact_departure_wrap) {
      contact_departure_wrap.style.setProperty("display", "none", "important");
    }
    if (contact_departure_mode_wrap) {
      contact_departure_mode_wrap.style.setProperty("display", "none", "important");
    }
    if (contact_departure_custom_wrap) {
      contact_departure_custom_wrap.style.setProperty("display", "none", "important");
    }
    if (contact_departure_select) {
      contact_departure_select.required = false;
      contact_departure_select.innerHTML =
        '<option value="" disabled selected hidden>Departure date*</option>';
      contact_departure_select.value = "";
    }
    if (contact_departure_hidden) {
      contact_departure_hidden.value = "";
    }
    if (contact_departure_custom_input) {
      contact_departure_custom_input.required = false;
      contact_departure_custom_input.value = "";
    }
    return;
  }

  contact_departure_wrap.style.setProperty("display", "block", "important");
  if (contact_departure_mode_wrap) {
    contact_departure_mode_wrap.style.removeProperty("display");
  }
  contact_departure_select.innerHTML =
    '<option value="" disabled selected hidden>Departure date*</option>';

  tourData.departureDates.forEach((dateValue) => {
    const cleanDateValue = String(dateValue).trim();
    if (!cleanDateValue) {
      return;
    }

    const option = document.createElement("option");
    option.value = cleanDateValue;
    option.textContent = cleanDateValue;
    contact_departure_select.appendChild(option);
  });

  contact_departure_select.value = "";
  contact_departure_hidden.value = "";
  if (contact_departure_custom_input) {
    contact_departure_custom_input.value = "";
  }
  contact_departure_select.onchange = function () {
    syncDepartureDateModeValue();
  };
  setDepartureDateMode("scheduled");
}

function bookByTourItem() {
  var $ = jQuery;
  $(document).on("click", ".book-tour-by-item", function (e) {
    document.querySelector(".popup-booktour-with-tour").style.visibility =
      "visible";
    document.querySelector(".popup-booktour-with-tour").style.opacity = "1";
    syncHomeDepartureDateField(null);
    const bookFormWithTourThumbnail1 = document.querySelector(
      ".book-form-with-tour .tourList-slide-info-img img"
    );
	const bookFormWithTourLevelHidden = document.querySelector(
      ".book-form-with-tour input[name='tourLevel']"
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
	const contactNameTour = document.querySelector(
      ".contact-in-detail input[name='nameTourContact']"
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
	      beforeSend: function () {
          syncHomeDepartureDateField(null);
	        const loaderElement5 = document.querySelector(
	          ".spinner-box"
	        );
        if (loaderElement5) {
          loaderElement5.classList.add("active");
        }
      },
      success: function (response) {
        const loaderElement6 = document.querySelector(".spinner-box");
        if (loaderElement6) {
	          loaderElement6.classList.remove("active");
	        }
          syncHomeDepartureDateField(response);
			bookFormWithTourLevelHidden.value = `${response.tourLevel}`
        bookFormWithTourThumbnail1.src = `${response.thumbnail}`;
        bookFormWithTourTitle1.innerHTML = `${response.title}`;
		bookFormWithTourTitle1.href = `${response.url}`;
        bookFormWithTourDuration1.innerHTML = `${response.duration}`;
        bookFormWithTourDestination1.innerHTML = `${response.shortDestination}`;
        bookFormWithTourTourLevel1.innerHTML =
          response.tourLevel != ""
            ? `${response.tourLevel}`
            : "Chill Level Tour";
        bookFormWithTourPrice1.innerHTML =
          response.price != "" ? `$${response.price} USD` : "$1000 USD";
        bookFormWithTourHighlight1.innerHTML = "";
        bookFormWithTourDestinationList1.innerHTML = "";
        bookFormWithTourSuitableBikes1.innerHTML = "";
        if (
          Array.isArray(response.hightlight) &&
          response.hightlight.length > 0
        ) {
          response.hightlight.forEach((item, index) => {
            bookFormWithTourHighlight1.innerHTML += `<li><p>${item.content}</p></li>`;
          });
        } else {
          bookFormWithTourHighlight1.innerHTML +=
            "<p>- Off the beaten track</p>";
          bookFormWithTourHighlight1.innerHTML +=
            "<p>- Motobike tour with local driver</p>";
          bookFormWithTourHighlight1.innerHTML +=
            "<p>- Meeting more friend long life</p>";
          bookFormWithTourHighlight1.innerHTML +=
            "<p>- Try Vietnam cuisine</p>";
          bookFormWithTourHighlight1.innerHTML +=
            "<p>- Meditation/ swimming on waterfall</p>";
          bookFormWithTourHighlight1.innerHTML +=
            "<p>- Family Dinner and more</p>";
        }
        if (Array.isArray(response.destination)) {
          response.destination.forEach((item, index) => {
            bookFormWithTourDestinationList1.innerHTML += `<li><p>${item.title}</p></li>`;
          });
        }
		if(response.pickupFrom !== ''){
			 bookFormWithTourPickup1.innerHTML = `${response.pickupFrom}`;
		}else{
			bookFormWithTourPickup1.innerHTML = 'Hanoi, Airport or any hotel in Ha Noi city';
		}

        if (Array.isArray(response.motor) && response.motor.length > 0) {
			response.motor.forEach((item, index) => {
				bookFormWithTourSuitableBikes1.innerHTML += `${item.post_title}&nbsp;`;
			});
		} else {
			// Nếu không có dữ liệu, hiển thị dữ liệu mặc định
			bookFormWithTourSuitableBikes1.innerHTML = 'Honda CRF350L,&nbsp;Honda CRF250L,&nbsp;Honda XR150';
		}
		contactNameTour.value = `${response.title}`;
        contactFormWithTourThumbnail1.src = `${response.thumbnail}`;
        contactFormWithTourTitle1.innerHTML = `${response.title}`;
		contactFormWithTourTitle1.href = `${response.url}`;
        document.querySelector("input[name='nameTour']").value = `${response.title}`;
        contactFormWithTourDuration1.innerHTML = `${response.duration}`;
        document.querySelector("input[name='duration']").value = `${response.duration}`;
        contactFormWithTourDestination1.innerHTML = `${response.shortDestination}`;
        contactFormWithTourTourLevel1.innerHTML =
          response.tourLevel != ""
            ? `${response.tourLevel}`
            : "Chill Level Tour";
        contactFormWithTourPrice1.innerHTML =
          response.price != "" ? `$${response.price} USD` : "$1000 USD";
        contactFormWithTourHighlight1.innerHTML = "";
        contactFormWithTourDestinationList1.innerHTML = "";
        contactFormWithTourSuitableBikes1.innerHTML = "";
        if (
          Array.isArray(response.hightlight) &&
          response.hightlight.length > 0
        ) {
          response.hightlight.forEach((item, index) => {
            contactFormWithTourHighlight1.innerHTML += `<li><p>${item.content}</p></li>`;
          });
        } else {
          contactFormWithTourHighlight1.innerHTML +=
            "<p>- Off the beaten track</p>";
          contactFormWithTourHighlight1.innerHTML +=
            "<p>- Motobike tour with local driver</p>";
          contactFormWithTourHighlight1.innerHTML +=
            "<p>- Meeting more friend long life</p>";
          contactFormWithTourHighlight1.innerHTML +=
            "<p>- Try Vietnam cuisine</p>";
          contactFormWithTourHighlight1.innerHTML +=
            "<p>- Meditation/ swimming on waterfall</p>";
          contactFormWithTourHighlight1.innerHTML +=
            "<p>- Family Dinner and more</p>";
        }
        if (Array.isArray(response.destination)) {
          response.destination.forEach((item, index) => {
            contactFormWithTourDestinationList1.innerHTML += `<li><p>${item.title}</p></li>`;
          });
        }
		if(response.pickupFrom !== ''){
			 contactFormWithTourPickup1.innerHTML = `${response.pickupFrom}`;
		}else{
			contactFormWithTourPickup1.innerHTML = 'Hanoi, Airport or any hotel in Ha Noi city';
		}

		if (Array.isArray(response.motor) && response.motor.length > 0) {
			response.motor.forEach((item, index) => {
				contactFormWithTourSuitableBikes1.innerHTML += `${item.post_title}&nbsp;`;
			});
		} else {
			// Nếu không có dữ liệu, hiển thị dữ liệu mặc định
			contactFormWithTourSuitableBikes1.innerHTML = 'Honda CRF350L,&nbsp;Honda CRF250L,&nbsp;Honda XR150';
		}
        document.querySelector(
          ".book-form-with-tour .book-form-tour-confirm table tbody>tr:nth-child(7)>td"
        ).innerText = response.duration;
        document.querySelector(
          ".book-form-with-tour .book-form-tour-confirm table tbody>tr:nth-child(8)>td"
        ).innerText = response.tourLevel;

        const destinationFromTo1 = response.destination;
//         const desSplit1 = destinationFromTo1.split("-");
        document.querySelector(
          ".book-form-with-tour select[name='start-city']"
        ).options[0].text = destinationFromTo1[0]?.title;
        document.querySelector(
          ".book-form-with-tour select[name='end-city']"
        ).options[0].text = destinationFromTo1[destinationFromTo1?.length - 1]?.title;

        document.querySelector("input[name='startCity']").value = destinationFromTo1[0]?.title;
        document.querySelector("input[name='finishCity']").value = destinationFromTo1[destinationFromTo1?.length - 1]?.title;

        document.querySelector(
          ".book-form-with-tour tr:nth-child(4) td span:nth-child(1)"
        ).innerText = destinationFromTo1[0]?.title;
        document.querySelector(
          ".book-form-with-tour tr:nth-child(4) td span:nth-child(2)"
        ).innerText = destinationFromTo1[destinationFromTo1?.length - 1]?.title;


        let bikeArray1 = [];
        let riderFinal = 0;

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
        riderN1.dataset.priceonerider = bikeArray1[2].one;
        riderN1.dataset.pricetworiders = bikeArray1[2].two;
        riderN1.dataset.pricethreeriders = bikeArray1[2].three;
        riderN1.dataset.pricemorethanthreeriders = bikeArray1[2].morethanthree;
        riderN2.dataset.priceonerider = bikeArray1[1].one;
        riderN2.dataset.pricetworiders = bikeArray1[1].two;
        riderN2.dataset.pricethreeriders = bikeArray1[1].three;
        riderN2.dataset.pricemorethanthreeriders = bikeArray1[1].morethanthree;
        riderN3.dataset.priceonerider = bikeArray1[0].one;
        riderN3.dataset.pricetworiders = bikeArray1[0].two;
        riderN3.dataset.pricethreeriders = bikeArray1[0].three;
        riderN3.dataset.pricemorethanthreeriders = bikeArray1[0].morethanthree;
        const ridersAll1 = document.querySelectorAll(
          ".popup-booktour-with-tour .group-riders-input-number"
        );
        const proVnd1 = Number(totalPrice1);
        const bankVnd1 = proVnd1 * 0.05;
        const totalVnd1 = proVnd1 + bankVnd1;

        function formatCurrency(amount) {
          return amount.toLocaleString("vi-VN");
        }
        document.querySelector(
          '.popup-booktour-with-tour input[name="group-riders4"]'
        ).max = 1;

        function convertCurrency1(p, b, t,u) {
          const usdProviAmount = p;
          const usdBankAmount = b;
          const usdTotalAmount = t;
          const apiKey = "9e03d394811f9fdec0f34fe8"; // Replace with your Open Exchange Rates API key
          const apiUrl = `https://open.er-api.com/v6/latest/USD?app_id=${apiKey}`;
          fetch(apiUrl)
            .then((response) => response.json())
            .then((data) => {
              const vndRate = data.rates.VND;
              const convertedProviAmount = formatCurrency(
                usdProviAmount * vndRate
              );
              const convertedBankAmount = formatCurrency(
                usdBankAmount * vndRate
              );
              const convertedTotalAmount = formatCurrency(
                usdTotalAmount * vndRate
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
             document.querySelector("input[name='vnd-deposit-hidden']").value = Math.round(
			  200 *
			  vndRate *
			  parseInt(
				document.querySelector(".popup-booktour-with-tour .total-pax .total-pax-number span:first-child").innerHTML
			  ) * (1 + 0.05)
			);

              document.querySelector("input[name='usd-deposit-hidden']").value =
               (200 * (parseInt(
                  document.querySelector(
                    ".popup-booktour-with-tour .total-pax .total-pax-number span:first-child"
                  ).innerHTML
                )) * (1 + 0.05)).toFixed(0);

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

          let totalPax = parseInt(
            document.querySelector(
              ".popup-booktour-with-tour .total-pax .total-pax-number p>span:first-child"
            ).innerText
          );
          document.querySelector("input[name='quantity']").value = document.querySelector(
            ".popup-booktour-with-tour .total-pax .total-pax-number p>span:first-child").innerText
            let buttonSubmit = document.querySelectorAll(
              ".book-form-with-tour .payment p button"
            );
            riderFinal = parseInt(
              document.querySelector(
                ".popup-booktour-with-tour .total-pax .total-pax-number span:first-child"
              ).textContent
            );

            const numberRider =
              parseInt(inputRider1.value) +
              parseInt(inputRider2.value) +
              parseInt(inputRider3.value);
            document.querySelector("input[name='rider']").value = numberRider
            document.querySelector("input[name='pilion']").value = inputRider4.value
            document.querySelector("input[name='CRF300L']").value = inputRider1.value
            document.querySelector("input[name='CRF250L']").value = inputRider2.value
            document.querySelector("input[name='XR150L']").value = inputRider3.value
            const pavillionCheck = [];
            let minNew = 0;
            let totalPrice1 =  0;
            let lowestPrice = Infinity; // Initialize with a very high value to find the minimum
			if (numberRider === 1) {
				for (let i = 0; i <= 2; i++) {
				  if (parseInt(ridersAll1[i].querySelector("input").value) === 1) {
					lowestPrice = parseInt(ridersAll1[i].dataset.priceonerider);
					break;
				  }
				}
			  } else if (numberRider === 2) {
				lowestPrice = Math.min(
				  ...(inputRider1.value > 0 ? [parseInt(ridersAll1[0].dataset.pricetworiders)] : []),
				  ...(inputRider2.value > 0 ? [parseInt(ridersAll1[1].dataset.pricetworiders)] : []),
				  ...(inputRider3.value > 0 ? [parseInt(ridersAll1[2].dataset.pricetworiders)] : [])
				);
			  } else if (numberRider === 3) {
				lowestPrice = Math.min(
				  ...(inputRider1.value > 0 ? [parseInt(ridersAll1[0].dataset.pricethreeriders)] : []),
				  ...(inputRider2.value > 0 ? [parseInt(ridersAll1[1].dataset.pricethreeriders)] : []),
				  ...(inputRider3.value > 0 ? [parseInt(ridersAll1[2].dataset.pricethreeriders)] : [])
				);
			  } else if (numberRider > 3) {
				lowestPrice = Math.min(
				  ...(inputRider1.value > 0 ? [parseInt(ridersAll1[0].dataset.pricemorethanthreeriders)] : []),
				  ...(inputRider2.value > 0 ? [parseInt(ridersAll1[1].dataset.pricemorethanthreeriders)] : []),
				  ...(inputRider3.value > 0 ? [parseInt(ridersAll1[2].dataset.pricemorethanthreeriders)] : [])
				);
			  }
			for (let i = 0; i <= 2; i++) {
			  let riderCount = parseInt(ridersAll1[i].querySelector("input").value);
			  let dayMultiplier = parseInt(dayDetail1);
			  if (numberRider > 0) {
				let pricePerRider;
				if (numberRider === 1) {
				  pricePerRider = parseInt(ridersAll1[i].dataset.priceonerider);
				} else if (numberRider === 2) {
				  pricePerRider = parseInt(ridersAll1[i].dataset.pricetworiders);
				} else if (numberRider === 3) {
				  pricePerRider = parseInt(ridersAll1[i].dataset.pricethreeriders);
				} else {
				  let additionalRiders = parseInt(ridersAll1[i].querySelector("p span input").value);
				  pricePerRider = parseInt(ridersAll1[i].dataset.pricemorethanthreeriders);
				}
				totalPrice1 += riderCount * pricePerRider * dayMultiplier;
			  }
			}

			// Ktra pillion rider và tính theo giá xe nhỏ nhất
			if (ridersAll1[3].querySelector("input").value > 0) {
			  let pillionCount = parseInt(ridersAll1[3].querySelector("input").value);
			  if (lowestPrice !== Infinity) {
				totalPrice1 += pillionCount * (lowestPrice * dayDetail1 / 2);
			  }
			}

            if (
              document.querySelector(
                ".popup-booktour-with-tour table tr:nth-child(10) td"
              ).innerText == "Yes"
            ) {
              const proVnd = totalPrice1 + 150 * dayDetail1;
              const bankVnd = ((totalPrice1 + 150 * dayDetail1) * 0.05).toFixed(2);
              const totalVnd = (totalPrice1 + 150 * dayDetail1 + (totalPrice1 + 150 * dayDetail1) * 0.05).toFixed(2);
              provisional1.innerText = String(totalPrice1 + 150 * dayDetail1);
              bankCharge1.innerText = String(
                ((totalPrice1 + 150 * dayDetail1) * 0.05).toFixed(2)
              );
              totalAmount1.innerText = String(
                (
                  totalPrice1 +
                  150 * dayDetail1 +
                  (totalPrice1 + 150 * dayDetail1) * 0.05
                ).toFixed(2)
              );
              document.querySelector("input[name='usd-hidden']").value = (
                totalPrice1 +
                150 * dayDetail1 +
                (totalPrice1 + 150 * dayDetail1) * 0.05
              ).toFixed(2);
              convertCurrency1(proVnd, bankVnd, totalVnd,totalPrice1);
            } else {
              const proVnd = totalPrice1.toFixed(2);
              const bankVnd = (totalPrice1 * 0.05).toFixed(2);
              const totalVnd = (totalPrice1 + totalPrice1 * 0.05).toFixed(2);
              provisional1.innerText = String(proVnd);
              bankCharge1.innerText = String((totalPrice1 * 0.05).toFixed(2));
              totalAmount1.innerText = String(
                (totalPrice1 + totalPrice1 * 0.05).toFixed(2)
              );
              document.querySelector("input[name='usd-hidden']").value = (
                totalPrice1 +
                totalPrice1 * 0.05
              ).toFixed(2);
              convertCurrency1(proVnd, bankVnd, totalVnd,totalPrice1);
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
        fiveDaysLater1.setDate(currentDateNew1.getDate() + dayDetail1 - 1);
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
          fiveDaysLater1.setDate(fiveDaysLater1.getDate() + dayDetail1 - 1);
          toDate1.value = fiveDaysLater1.toISOString().split("T")[0];
          document.querySelector(
            ".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(6) td"
          ).innerText = `${toDate1.value}`;
        });

        toDate1.addEventListener("change", function () {
          const fiveDaysBefore = new Date(this.value);
          fiveDaysBefore.setDate(fiveDaysBefore.getDate() - dayDetail1 + 1);
          fromDate1.value = fiveDaysBefore.toISOString().split("T")[0];
          document.querySelector(
            ".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(5) td"
          ).innerText = `${fromDate1.value}`;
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
        ).innerText = "0";
        document.querySelector(
          ".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(10) td"
        ).innerText = "No";
        document.querySelector(
          ".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(1) td"
        ).innerText = response.title;
        // 		console.log(response.title)
        let buttonSubmit = document.querySelectorAll(
          ".book-form-with-tour .payment p button"
        );
        let errorBox = document.querySelectorAll(
          ".popup-booktour-with-tour form .wpcf7-response-output"
        );
        let btnCloseEr = document.querySelector(
          ".popup-booktour-with-tour .btn-close-error"
        );
        let formBooks = document.querySelector(
          ".popup-booktour-with-tour .wpcf7.js form"
        );
        let contactFormBook = document.querySelector(
          ".popup-booktour-with-tour .contact-in-detail form"
        );
        let btnContactMb = document.querySelector(
          ".popup-booktour-with-tour .motor-contact-form input[type='submit']"
        );
			let buttonSubmitBook = document.querySelectorAll(".book-form-with-tour .payment p button")
        let intervalId = null;
		buttonSubmitBook.forEach(item => {
			item.addEventListener("click",(e) => {
				if(riderFinal === 0){
					alert("Please choose at least one bike!");
					e.preventDefault();
						document.querySelector(".book-form-with-tour .payment .loader").style.display = 'none'
				}
				})
			})
      },
    });
  });
}

// lock copy content in website
// document.addEventListener("copy", function (e) {
//     var copiedText = `Important Notice:

// We would like to inform you that the content on this website is protected by intellectual property rights and copyright laws. Any copying, storing, or distribution of content from this website in any form is strictly prohibited. We request that you respect our intellectual property rights and refrain from making any copies or using the content displayed on this website without explicit permission from us.

// We appreciate your respect and compliance. Thank you for your cooperation.`;

//     e.preventDefault();

//     if (e.clipboardData) {
//       e.clipboardData.setData("text/plain", copiedText);
//     } else if (window.clipboardData) {
//       window.clipboardData.setData("Text", copiedText);
//     }
//   });

//   (function () {
//     var hidden = false;

//     function hideContent() {
//       if (hidden) return;
//       hidden = true;
//       document.body.innerHTML =
//         "<p>This content has been hidden. Please close DevTools and refresh your page.</p>";
//     }

//     function detectDevTools() {
//       var threshold = 160;
//       var widthThreshold = window.outerWidth - window.innerWidth > threshold;
//       var heightThreshold = window.outerHeight - window.innerHeight > threshold;
//       if (widthThreshold || heightThreshold) {
//         hideContent();
//       }
//     }

//     setInterval(detectDevTools, 100);
//   })();


jQuery(document).ready(function () {
  window.$ = jQuery;
  bookByTourItem();
});
