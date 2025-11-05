// Preloader Handler
function initPreloader() {
  // Check if we're on the index page
  const isIndexPage = window.location.pathname.endsWith("index.php");
  const loader = document.getElementById("pre-loader");
  const minimumLoadTime = 1500; // 1.5 seconds minimum display time
  const startTime = Date.now();

  // Show preloader immediately
  if (loader) {
    loader.style.display = "flex";
    loader.classList.remove("fade-out");
  }

  window.addEventListener("load", function () {
    const currentTime = Date.now();
    const elapsedTime = currentTime - startTime;
    const remainingTime = Math.max(0, minimumLoadTime - elapsedTime);

    setTimeout(function () {
      if (loader) {
        loader.classList.add("fade-out");
        setTimeout(() => {
          loader.style.display = "none";
        }, 500);
      }
    }, remainingTime);
  });

  // Handle form submissions
  document.addEventListener("submit", function (e) {
    const form = e.target;
    // Only handle forms that are actually submitting to a new page
    if (form.method === "post" || form.method === "get") {
      loader.style.display = "flex";
      loader.classList.remove("fade-out");
    }
  });

  // Handle link clicks
  document.addEventListener("click", function (e) {
    const link = e.target.closest("a");
    if (link && link.href && !link.target && !e.ctrlKey && !e.shiftKey) {
      e.preventDefault();
      loader.style.display = "flex";
      loader.classList.remove("fade-out");

      setTimeout(() => {
        window.location.href = link.href;
      }, 500);
    }
  });

  // Handle browser back/forward buttons
  window.addEventListener("popstate", function () {
    if (loader) {
      loader.style.display = "flex";
      loader.classList.remove("fade-out");
    }
  });
}

// Initialize preloader when DOM is ready
document.addEventListener("DOMContentLoaded", initPreloader);
