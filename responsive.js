document.addEventListener("DOMContentLoaded", function () {
    const header = document.querySelector(".dh-main-header");

    if (!header) return;

    const toggle = header.querySelector(".dh-mobile-menu");
    if (!toggle) return;

    function closeMenu() {
        header.classList.remove("dh-nav-open");
        toggle.setAttribute("aria-expanded", "false");
        toggle.setAttribute("aria-label", "Open navigation");
        toggle.textContent = "☰";
    }

    toggle.setAttribute("aria-expanded", "false");
    toggle.setAttribute("aria-label", "Open navigation");
    toggle.addEventListener("click", function () {
        const isOpen = header.classList.toggle("dh-nav-open");
        toggle.setAttribute("aria-expanded", String(isOpen));
        toggle.setAttribute("aria-label", isOpen ? "Close navigation" : "Open navigation");
        toggle.textContent = isOpen ? "×" : "☰";
    });

    document.addEventListener("click", function (event) {
        if (!header.contains(event.target)) closeMenu();
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") closeMenu();
    });

    window.addEventListener("resize", function () {
        if (window.innerWidth > 850) closeMenu();
    });

    window.matchMedia("(min-width: 851px)").addEventListener("change", function (event) {
        if (event.matches) closeMenu();
    });
});
