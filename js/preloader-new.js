// Preloader Handler
function initPreloader() {
  const loader = document.getElementById("pre-loader");
  const minimumLoadTime = 1500; // 1.5 seconds minimum display time
  const startTime = Date.now();
  const isIndexPage = window.location.pathname.endsWith("index.php");

  // Function to check if URL change is just a hash change on index.php
  function isInternalHashChange(url) {
    if (!isIndexPage) return false;
    const currentPathname = window.location.pathname;
    const newUrl = new URL(url, window.location.origin);
    return currentPathname === newUrl.pathname && newUrl.hash.length > 0;
  }

  // Function to check if link is a navbar link
  function isNavbarLink(element) {
    return (
      element.closest(".nav-links") !== null ||
      element.closest(".logo") !== null ||
      element.classList.contains("nav-link") ||
      (element.getAttribute("href") || "").startsWith("#")
    );
  }

  // Show preloader immediately
  if (loader && !window.location.hash) {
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
    if (form.method === "post" || form.method === "get") {
      loader.style.display = "flex";
      loader.classList.remove("fade-out");
    }
  });

  // Handle link clicks
  document.addEventListener("click", function (e) {
    const link = e.target.closest("a");
    if (!link) return;

    // Only handle links with href
    if (link.href && !link.target && !e.ctrlKey && !e.shiftKey) {
      // Don't show preloader for navbar links and hash changes on index.php
      if (
        isIndexPage &&
        (isNavbarLink(link) || isInternalHashChange(link.href))
      ) {
        return;
      }

      e.preventDefault();
      loader.style.display = "flex";
      loader.classList.remove("fade-out");

      setTimeout(() => {
        window.location.href = link.href;
      }, 500);
    }
  });

  // Handle browser back/forward buttons
  window.addEventListener("popstate", function (e) {
    // Don't show preloader for hash changes on index.php
    if (isIndexPage && window.location.hash) {
      return;
    }

    if (loader) {
      loader.style.display = "flex";
      loader.classList.remove("fade-out");
    }
  });

  // Handle hash changes
  window.addEventListener("hashchange", function (e) {
    if (isIndexPage) {
      // Prevent preloader from showing for hash changes on index.php
      e.preventDefault();
      if (loader) {
        loader.style.display = "none";
        loader.classList.add("fade-out");
      }
    }
  });
}

// Initialize preloader when DOM is ready
document.addEventListener("DOMContentLoaded", initPreloader);
