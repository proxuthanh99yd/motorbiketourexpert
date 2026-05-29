  const bikeInfo = document.querySelectorAll('.bike-info')

  bikeInfo.forEach((item, index) => {
    var bikeThumbSwiper = new Swiper(item.querySelector('.bikeThumbSwiper'), {
      freeMode: true,
      watchSlidesProgress: true,
      breakpoints: {
        0: {
          spaceBetween: 2,
          slidesPerView: 3,
        },
        768: {
          spaceBetween: 8,
          slidesPerView: 3,
        }
      }
    });
    var bikeGallerySwiper = new Swiper(item.querySelector('.bikeGallerySwiper'), {
      spaceBetween: 10,
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      thumbs: {
        swiper: bikeThumbSwiper,
      },
    });
  })

  const bikePopupFunction = (bikePopup, bikeInfoItems, index) => {
    if (!bikePopup || !bikeInfoItems[index]) {
      return
    }

    bikePopup.classList.add('active')
    bikeInfoItems[index].classList.add('active')
  }

  document.querySelectorAll('.tour-prices-bikes-table-list').forEach((priceTable) => {
    const bikePopup = priceTable.querySelector('.bike-popup')
    const bikeInfoItems = bikePopup ? bikePopup.querySelectorAll('.bike-info') : []

    priceTable.querySelectorAll('.item-hover-details').forEach((item, index) => {
      item.addEventListener('click', () => {
        bikePopupFunction(bikePopup, bikeInfoItems, index)
      })
    })

    priceTable.querySelectorAll('.item-top-name button').forEach((item, index) => {
      item.addEventListener('click', () => {
        bikePopupFunction(bikePopup, bikeInfoItems, index)
      })
    })
  })

  const popUpCloseFuntion = (bikePopup) => {
    if (!bikePopup) {
      return
    }

    bikePopup.classList.remove('active')
    bikePopup.querySelectorAll('.bike-info').forEach((itm, indx) => {
      itm.classList.remove('active')
    })
  }

  document.querySelectorAll('.bike-popup').forEach((bikePopup) => {
    const bikePopupOverlay = bikePopup.querySelector('.bike-popup-overlay')
    if (bikePopupOverlay) {
      bikePopupOverlay.addEventListener('click', () => {
        popUpCloseFuntion(bikePopup)
      })
    }

    bikePopup.querySelectorAll('.bike-popup-close').forEach((item, index) => {
      item.addEventListener('click', () => {
        popUpCloseFuntion(bikePopup)
      })
    })
  })
