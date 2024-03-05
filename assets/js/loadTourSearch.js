(function ($) {
  $(document).ready(function () {
    function get_tour_tax($params) {
      $container = $("#all-tours");
      $content = $container.find(".all-tours-list");
      $status = $container.find(".status");
      $status.text("Loading posts ...");
      $.ajax({
        url: "/wp-admin/admin-ajax.php",
        data: {
          action: "get_post_term",
          params: $params,
        },
        type: "POST",
        dataType: "json",

        success: function (data, textStatus, XMLHttpRequest) {
          if (data.status === 200) {
            $content.html(data.content);
            // fix hover eye when search
            const tourItemBtn1 =
              document.querySelectorAll(".tour-item-btn>div");
            console.log(
              document.querySelectorAll(".all-tours-list .tour-item-btn")
            );
            const tourItemHover1 = document.querySelectorAll(
              ".tourList-slide-info-img-hover"
            );
            // console.log(tourItemHover);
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
                      tourItemHover1[index].style.visibility = "visible";
                      tourItemHover1[index].style.opacity = "1";
                      viewed[index] = true;
                    } else {
                      tourItemHover1[index].style.visibility = "hidden";
                      tourItemHover1[index].style.opacity = "0";
                      viewed[index] = false;
                    }
                  });
                });
              } else {
                tourItemBtn1.forEach((item, index) => {
                  item.addEventListener("mouseenter", () => {
                    console.log(item);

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
          } else if (data.status === 201) {
            $content.html(data.message);
          } else {
            $status.html(data.message);
          }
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

    $(document).ready(function () {
      let filterSlug = $("#all-tours input").attr("data-value");

      $page = 1;
      let params = {
        page: $page,
        tax: filterSlug,
      };
      get_tour_tax(params);

      $(document).on("click", ".pagination a", function (event) {
        event.preventDefault();
        $this = $(this);

        let clickedPagination = $(event.target).closest(".pagination a");
        let page = clickedPagination.text();

        let filterSlug = $("#all-tours input").attr("data-value");

        let params = {
          page: page,
          tax: filterSlug,
        };
        console.log(params);
        get_tour_tax(params);
      });
    });
  });
})(jQuery);
