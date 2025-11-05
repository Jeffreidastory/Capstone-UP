document.addEventListener("DOMContentLoaded", () => {
  const preloader = document.getElementById("pre-loader");
  const navbar = document.querySelector(".navbar");
  let isHashChange = false;
  let minDisplayTime = 1500; // Minimum time to show preloader in milliseconds

  // Show preloader function
  function showPreloader() {
    preloader.style.display = "flex";
    preloader.classList.remove("fade-out");
    document.body.style.overflow = "hidden";
  }

  // Hide preloader function with minimum display time
  function hidePreloader() {
    const now = Date.now();
    const timeElapsed = now - window.preloaderStartTime;
    const remainingTime = Math.max(0, minDisplayTime - timeElapsed);

    setTimeout(() => {
      preloader.classList.add("fade-out");
      document.body.style.overflow = "";
      setTimeout(() => {
        preloader.style.display = "none";
      }, 500); // Match the CSS transition time
    }, remainingTime);
  }

  // Handle initial page load
  window.preloaderStartTime = Date.now();
  hidePreloader();

  // Handle hash changes
  window.addEventListener("hashchange", (event) => {
    isHashChange = true;
    const newHash = window.location.hash;

    // Only show preloader for specific hash changes that need loading
    if (newHash.match(/#(menu|about|home|order|reviews)/)) {
      showPreloader();
      window.preloaderStartTime = Date.now();
      // Hide preloader after content is presumably loaded
      hidePreloader();
    }
  });

  // Handle form submissions
  document.addEventListener("submit", (event) => {
    const form = event.target;
    if (form.method === "post" || form.method === "get") {
      showPreloader();
      window.preloaderStartTime = Date.now();
    }
  });

  // Handle link clicks
  document.addEventListener("click", (event) => {
    const link = event.target.closest("a");
    if (!link) return;

    const href = link.getAttribute("href");
    if (!href) return;

    // Skip preloader for hash links if within navbar
    if (navbar && navbar.contains(link) && href.startsWith("#")) {
      return;
    }

    // Skip preloader for external links or specific patterns
    if (
      href.startsWith("http") ||
      href.startsWith("mailto:") ||
      href.startsWith("tel:") ||
      href.includes("login") ||
      href.includes("register")
    ) {
      return;
    }

    // Don't show preloader for hash changes handled by hashchange event
    if (href.startsWith("#")) {
      return;
    }

    // Show preloader for all other internal links
    event.preventDefault();
    showPreloader();
    window.preloaderStartTime = Date.now();

    setTimeout(() => {
      window.location.href = href;
    }, 500);
  });

  // Handle browser back/forward
  window.addEventListener("popstate", () => {
    if (!isHashChange) {
      showPreloader();
      window.preloaderStartTime = Date.now();
    }
    isHashChange = false;
  });
});
