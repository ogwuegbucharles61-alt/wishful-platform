// ===== Navbar toggle
const navbarTogglerNine = document.querySelector(
  ".navbar-nine .navbar-toggler"
);

if (navbarTogglerNine) {
  navbarTogglerNine.addEventListener("click", function () {
    navbarTogglerNine.classList.toggle("active");
  });
}

// ===== Sidebar toggle
const sidebarLeft = document.querySelector(".sidebar-left");
const overlayLeft = document.querySelector(".overlay-left");
const sidebarClose = document.querySelector(".sidebar-close .close");
const sideMenuLeftNine = document.querySelector(".navbar-nine .menu-bar");

if (overlayLeft) {
  overlayLeft.addEventListener("click", function () {
    sidebarLeft.classList.toggle("open");
    overlayLeft.classList.toggle("open");
  });
}

if (sidebarClose) {
  sidebarClose.addEventListener("click", function () {
    sidebarLeft.classList.remove("open");
    overlayLeft.classList.remove("open");
  });
}

if (sideMenuLeftNine) {
  sideMenuLeftNine.addEventListener("click", function () {
    sidebarLeft.classList.add("open");
    overlayLeft.classList.add("open");
  });
}

// ===== GLightbox
GLightbox({
  href: "https://www.youtube.com/watch?v=r44RKWyfcFw",
  type: "video",
  source: "youtube",
  width: 900,
  autoplayVideos: true,
});
