(function ($) {
  $doc = $(document);
  $doc.ready(function () {
    /**
     * Retrieve posts
     */
    function get_des($params) {
      $container = $("#container-async");
      $content = $container.find("#content-amazing");
      $status = $container.find(".status");
      $status.text("Loading posts ...");
      $.ajax({
        url: "/wp-admin/admin-ajax.php",
        data: {
          action: "do_filter_destination",
          params: $params,
        },
        type: "POST",
        dataType: "json",
        beforeSend: function () {
          const loaderElement = document.querySelector("#content-amazing .loader");
          if (loaderElement) {
            loaderElement.classList.add("active");
          }
        },
        success: function (data, textStatus, XMLHttpRequest) {
          if (data.status === 200) {
            const loaderElement = document.querySelector("#content-amazing .loader");
            if (loaderElement) {
              loaderElement.classList.remove("active");
            }
            $content.html(data.content);
          } else if (data.status === 201) {
            $content.html(data.message);
          } else {
            $status.html(data.message);
          }
          const topDestinationSlide = document.querySelectorAll(".topDestinationSwiper .swiper-slide");
          topDestinationSlide.forEach((item, index) => {
            item.querySelectorAll(".tour-info-thumbs>div").forEach((itm, indx) => {
              itm.addEventListener("click", () => {
                itm.classList.add("active");
                item.querySelector(".top-destinations-item-picture img").src =
                  itm.querySelector("img").src;
                for (let i = 0; i < item.querySelectorAll(".tour-info-thumbs>div").length; i++) {
                  if (i != indx) {
                    item.querySelectorAll(".tour-info-thumbs>div")[i].classList.remove("active");
                  }
                }
              });
            });
          });
        },
        error: function (MLHttpRequest, textStatus, errorThrown) {
          $status.html(textStatus);
        },
        complete: function (data, textStatus) {
          msg = textStatus;
          if (textStatus === "success") {
            msg = data.responseJSON.found;
          }
          $status.text("Posts found: " + msg);
        },
      });
    }

    // Function to get filter values
    function getFilterParams() {
      let discover = $(".destinations-filter-item-box-text.discover > span").text();
      let trail = $(".destinations-filter-item-box-text.trails > span").text();
      let experience = $(".destinations-filter-item-box-text.rider > span").text();
      return {
        discover: discover === "Choose an option" ? "" : discover,
        trail: trail === "Choose an option" ? "" : trail,
        experience: experience === "Choose an option" ? "" : experience,
      };
    }

    // Event delegation for filtering and pagination
    function setupEventHandlers() {
      $("#container-async").off("click").on("click",
        ".destinations-filter-item-box-select li[data-filter], #content-amazing .pagination a, .destinations-filter-sort ul li",
        function (event) {
          event.preventDefault();
          event.stopImmediatePropagation();

          let params = getFilterParams();
          if ($(event.target).closest(".pagination a").length) {
            let clickedPagination = $(event.target).closest(".pagination a");
            $("#content-amazing .pagination a").removeClass("current");
            clickedPagination.addClass("current");
            params.page = clickedPagination.text();
          } else if ($(event.target).closest(".destinations-filter-sort ul li").length) {
            params.order = $(this).data("sort");
          }
          get_des(params);
        });

      $("#container-async").off("click", ".destinations-filter-item-box-text .close").on("click", ".destinations-filter-item-box-text .close",
        function (e) {
          e.preventDefault();
          e.stopImmediatePropagation();

          let type = $(e.currentTarget).closest(".close").attr("type");
          if (type == "discover") {
            $("#text1").find(".text1").text("Choose an option");
          } else if (type == "trails") {
            $("#text2").find(".text2").text("Choose an option");
          } else {
            $("#text3").find(".text3").text("Choose an option");
          }

          let params = getFilterParams();
          params.page = 1;
          get_des(params);
        });
    }

    setupEventHandlers();
  });
})(jQuery);
