// Enhanced Navbar Transition Handler
document.addEventListener("DOMContentLoaded", function () {
  const navbar = document.querySelector(".navbar");
  const heroSection = document.querySelector(".hero-section");

  function updateNavbarState() {
    if (!heroSection) return;

    const heroBottom = heroSection.offsetTop + heroSection.offsetHeight;
    const scrollPosition = window.scrollY + navbar.offsetHeight;

    if (scrollPosition >= heroBottom) {
      navbar.classList.add("outside-hero");
    } else {
      navbar.classList.remove("outside-hero");
    }
  }

  // Initial check
  updateNavbarState();

  // Update on scroll with smooth performance
  let ticking = false;
  window.addEventListener("scroll", function () {
    if (!ticking) {
      window.requestAnimationFrame(function () {
        updateNavbarState();
        ticking = false;
      });
      ticking = true;
    }
  });

  // Update on window resize
  let resizeTimer;
  window.addEventListener("resize", function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(updateNavbarState, 100);
  });
});
