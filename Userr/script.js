
// ==============================
// NAVBAR SCROLL
// ==============================

const navbar = document.getElementById("navbar");

window.addEventListener("scroll", function () {
    if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});


// ==============================
// ANIMATION REVEAL
// ==============================

const observer = new IntersectionObserver(
    function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add("active");

                // Animasi hanya dijalankan sekali
                observer.unobserve(entry.target);
            }
        });
    },
    {
        threshold: 0.15
    }
);

// Memilih semua elemen dengan class reveal
document.querySelectorAll(".reveal").forEach(function (element) {
    observer.observe(element);
});


// ==============================
// NAVBAR MOBILE AUTO CLOSE
// ==============================

const navLinks = document.querySelectorAll(".navbar-nav .nav-link");
const navbarMenu = document.getElementById("navbarMenu");

navLinks.forEach(function (link) {
    link.addEventListener("click", function () {
        if (navbarMenu.classList.contains("show")) {
            const collapse = bootstrap.Collapse.getOrCreateInstance(navbarMenu);
            collapse.hide();
        }
    });
});
