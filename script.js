
// FUNCTION TO SWITCH BETWEEN PAGES

function showPage(pageId) {

    const pages = document.querySelectorAll(".page");

    pages.forEach(function (page) {
        page.classList.remove("active");
    });

    document.getElementById(pageId).classList.add("active");

    window.scrollTo(0, 0);
}


// FUNCTION TO SELECT EVENT FOR REGISTRATION

function registerEvent(eventName) {

    showPage("registration");

    document.getElementById("event_name").value = eventName;
}
