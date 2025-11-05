// Preloader Handler with Enhanced Navbar Detection
const initPreloader = () => {
  const loader = document.getElementById("pre-loader");
  const minimumLoadTime = 1500;
  const startTime = Date.now();

  // Only show initial preloader if not a hash URL
  if (loader && !window.location.hash) {
    loader.style.display = "flex";
    loader.classList.remove("fade-out");
  }

  // Load complete handler
  window.addEventListener("load", () => {
    const currentTime = Date.now();
    const elapsedTime = currentTime - startTime;
    const remainingTime = Math.max(0, minimumLoadTime - elapsedTime);

    setTimeout(() => {
      if (loader) {
        loader.classList.add("fade-out");
        setTimeout(() => (loader.style.display = "none"), 500);
      }
    }, remainingTime);
  });

  // Click handler for links
  document.addEventListener("click", (e) => {
    const link = e.target.closest("a");

    // Return early if no link or not on index page
    if (!link) return;

    // Check if this is a navbar or hash link
    const isNavLink =
      link.closest(".nav-links") ||
      link.closest(".logo") ||
      link.matches(".nav-link");
    const isHashLink = link.getAttribute("href")?.startsWith("#");

    // Don't show preloader for navbar or hash links
    if (isNavLink || isHashLink) {
      return;
    }

    // Handle other links
    if (link.href && !link.target && !e.ctrlKey && !e.shiftKey) {
      e.preventDefault();
      loader.style.display = "flex";
      loader.classList.remove("fade-out");
      setTimeout(() => (window.location.href = link.href), 500);
    }
  });

  // Form submission handler
  document.addEventListener("submit", (e) => {
    const form = e.target;
    if (
      (form.method === "post" || form.method === "get") &&
      !form.hasAttribute("data-no-preloader")
    ) {
      loader.style.display = "flex";
      loader.classList.remove("fade-out");
    }
  });

  // Hash change handler
  window.addEventListener(
    "hashchange",
    (e) => {
      // Never show preloader for hash changes
      if (loader) {
        loader.style.display = "none";
        loader.classList.add("fade-out");
      }
    },
    false
  );
};

// Initialize when DOM is ready
document.addEventListener("DOMContentLoaded", initPreloader);
