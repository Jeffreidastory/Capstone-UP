document.addEventListener("DOMContentLoaded", function () {
  const navbar = document.querySelector(".navbar");
  let heroSection = document.querySelector(".hero-section");
  let menuSection = document.querySelector(".menu-section");

  function updateNavbarStyle() {
    if (!heroSection || !menuSection) return;

    const heroRect = heroSection.getBoundingClientRect();
    const menuRect = menuSection.getBoundingClientRect();
    const isInHeroSection = heroRect.top <= 0 && heroRect.bottom > 0;

    if (isInHeroSection) {
      // When navbar is in hero section
      navbar.classList.add("navbar-transparent");
    } else {
      // When navbar is in menu section or below
      navbar.classList.remove("navbar-transparent");
    }
  }

  // Update on scroll
  window.addEventListener("scroll", updateNavbarStyle);

  // Initial check
  updateNavbarStyle();
});
