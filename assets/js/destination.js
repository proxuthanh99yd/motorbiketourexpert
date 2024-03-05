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
        success: function (data, textStatus, XMLHttpRequest) {
          if (data.status === 200) {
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
					for (
					  let i = 0;
					  i < item.querySelectorAll(".tour-info-thumbs>div").length;
					  i++
					) {
					  if (i != indx) {
						item
						  .querySelectorAll(".tour-info-thumbs>div")
						  [i].classList.remove("active");
					  }
					}
				  });
				});
			  })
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
      $page = 1;
      let params = {
        page: $page,
        discover: '',
        trail: '',
        experience: '',
      };
      get_des(params);

      $("#container-async").on(
        "click",
        ".destinations-filter-item-box-select li[data-filter], #content-amazing .pagination a, .destinations-filter-sort ul li",
        function (event) {
          event.preventDefault();

          if ($(event.target).closest(".pagination a").length) {
            let clickedPagination = $(event.target).closest(".pagination a");
            $("#content-amazing .pagination a").removeClass("current");
            clickedPagination.addClass("current");
            let page = clickedPagination.text();
            let params = {
              page: page,
            };
            get_des(params);
          } else if (
            $(event.target).closest(
              ".destinations-filter-item-box-select li[data-filter]"
            ).length > 0
          ) {
            let discover = $(
              ".destinations-filter-item-box-text.discover > span"
            ).text();
            let trail = $(
              ".destinations-filter-item-box-text.trails > span"
            ).text();
            let experience = $(
              ".destinations-filter-item-box-text.rider > span"
            ).text();
            let params = {
              discover: discover,
              trail: trail,
              experience: experience,
            };
            get_des(params);
          } else {
            let discover = $(
              ".destinations-filter-item-box-text.discover > span"
            ).text();
            let trail = $(
              ".destinations-filter-item-box-text.trails > span"
            ).text();
            let experience = $(
              ".destinations-filter-item-box-text.rider > span"
            ).text();
            let order = $(this).data("sort");
            let params = {
              discover: discover,
              trail: trail,
              experience: experience,
              order: order,
            };
            get_des(params);
          }
        }
      );
	  
		const listSelect = document.querySelectorAll(".destinations-filter-item-box-select")
      $("#container-async").on(
        "click",
        ".destinations-filter-item-box-text .close, #content-amazing .pagination a",
        function (e) {
          e.preventDefault();
		  e.stopPropagation();
          $this = $(this);
		  this.style.opacity = "0";
		  this.style.visibility = "hidden";
		  listSelect.forEach((item,index)=>{
			  item.style.opacity = "0"
			  item.style.visibility = "hidden"
		  })	
          let type = $(e.currentTarget).closest(".close").attr("type");

          if (type == "discover") {
            $("#text1").find(".text1").text("Choose an option");
          } else if (type == "trails") {
            $("#text2").find(".text2").text("Choose an option");
          } else {
            $("#text3").find(".text3").text("Choose an option");
          }

          let discover = $(
            ".destinations-filter-item-box-text.discover > span"
          ).text();
          let trail = $(
            ".destinations-filter-item-box-text.trails > span"
          ).text();
          let experience = $(
            ".destinations-filter-item-box-text.rider > span"
          ).text();

          if (discover == "Choose an option") {
            discoverValue = "";
          } else {
            discoverValue = discover;
          }

          if (trail == "Choose an option") {
            trailValue = "";
          } else {
            trailValue = trail;
          }

          if (experience == "Choose an option") {
            experienceValue = "";
          } else {
            experienceValue = experience;
          }

          if ($(event.target).closest(".pagination a").length) {
            let clickedPagination = $(event.target).closest(".pagination a");
            $("#content-amazing .pagination a").removeClass("current");
            clickedPagination.addClass("current");
            let page = clickedPagination.text();
            let params = {
              page: page,
              discover: discoverValue,
              trail: trailValue,
              experience: experienceValue,
            };
            get_des(params);
          } else {
            $page = 1;
            let params = {
              page: $page,
              discover: discoverValue,
              trail: trailValue,
              experience: experienceValue,
            };
//             console.log(params);
            get_des(params);
          }
        }
      );
    });
  });
})(jQuery);
