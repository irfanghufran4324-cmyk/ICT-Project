
document.addEventListener("DOMContentLoaded", function () {
    const dropdown = document.querySelector(".nav-dropdown");
    const button = document.querySelector(".dropdown-toggle");

    if (!dropdown || !button) return;

    button.addEventListener("click", function (event) {
        event.stopPropagation();

        const isOpen = dropdown.classList.toggle("open");

        button.setAttribute("aria-expanded", String(isOpen));
    });

    document.addEventListener("click", function (event) {
        if (!dropdown.contains(event.target)) {
            dropdown.classList.remove("open");
            button.setAttribute("aria-expanded", "false");
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            dropdown.classList.remove("open");
            button.setAttribute("aria-expanded", "false");
        }
    });
});
