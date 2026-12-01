
const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", function () {
        navLinks.classList.toggle("open");

        const expanded = navLinks.classList.contains("open");

        menuToggle.setAttribute("aria-expanded", expanded);
        menuToggle.textContent = expanded ? "✕" : "☰";
    });
}
