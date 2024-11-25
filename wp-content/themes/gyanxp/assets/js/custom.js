// accordion is open
$(document).ready(function () {
    $(".accordion").on("click", function () {
      $(this).toggleClass("is-open");

      let content = $(this).next();
      if (content.css("max-height") !== "0px" && content.css("max-height") !== "none") {
        // If the accordion is open
        content.css("max-height", "0px");
      } else {
        // If the accordion is currently closed
        content.css("max-height", content.prop("scrollHeight") + "px");
      }
    });
  });