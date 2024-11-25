// accordion is open

// Define a media query
const mediaQuery = window.matchMedia('(max-width: 600px)');

// Check if the media query matches
if (mediaQuery.matches) {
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
} else {
    console.log('The screen width is greater than 600px.');
}




// Function to handle dropdown selection and switch tabs
const tabContentDiv = document.getElementById('tabContentDisplay');
const dropdownMenus = document.querySelectorAll('.dropdown-tabs select');
dropdownMenus.forEach(menu => {
    menu.addEventListener('change', function () {
        const targetTabId = this.value;
        const tabButton = document.querySelector(`[data-bs-target='#${targetTabId}']`);
        console.log('tabButton', tabButton);

        // Log the content of the tab pane
        const tabContent = document.querySelector(`#${targetTabId}`);
        console.log('Tab Content:', tabContent.innerHTML);
        if (tabContent) {
            // Display the content of the selected tab in the specified div
            tabContentDiv.innerHTML = tabContent.innerHTML;
        }
        tabButton.click(); // Programmatically click the tab to show content
    });
});