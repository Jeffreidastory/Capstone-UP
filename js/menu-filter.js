document.addEventListener("DOMContentLoaded", function () {
  const categoryButtons = document.querySelectorAll(".category-btn");
  const productCards = document.querySelectorAll(".product-card");
  const searchInput = document.getElementById("productSearch");
  let isTransitioning = false;
  const productsGrid = document.querySelector(".products-grid");

  async function filterProducts() {
    const activeBtn = document.querySelector(".category-btn.active");
    const category = activeBtn
      ? activeBtn.getAttribute("data-category")
      : "all";
    const searchQuery = searchInput
      ? searchInput.value.trim().toLowerCase()
      : "";

    let visibleCount = 0;

    // Step 1: Fade out all currently visible cards
    const visibleCards = Array.from(productCards).filter(
      (card) => window.getComputedStyle(card).display !== "none"
    );

    await Promise.all(
      visibleCards.map(
        (card) =>
          new Promise((resolve) => {
            card.style.opacity = "0";
            card.style.transform = "translateY(10px)";
            setTimeout(resolve, 250); // Short fade out duration
          })
      )
    );

    // Helper function to escape special characters in search query
    const escapeRegExp = (string) => {
      return string.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
    };

    // Reset all highlights first
    productCards.forEach((card) => {
      ["product-name", "product-description"].forEach((className) => {
        const element = card.querySelector("." + className);
        if (element && element.originalText) {
          element.textContent = element.originalText;
        }
      });
    });

    // Filter and highlight products
    productCards.forEach((card) => {
      const productCategory = card.getAttribute("data-category");
      const nameEl = card.querySelector(".product-name");
      const descEl = card.querySelector(".product-description");

      // Store original text if not already stored
      if (nameEl && !nameEl.originalText) {
        nameEl.originalText = nameEl.textContent;
      }
      if (descEl && !descEl.originalText) {
        descEl.originalText = descEl.textContent;
      }

      const productName = nameEl?.originalText.toLowerCase() || "";
      const productDesc = descEl?.originalText.toLowerCase() || "";

      // Category matching
      const categoryMatch = category === "all" || productCategory === category;

      // Search matching
      const searchMatch =
        !searchQuery ||
        productName.includes(searchQuery) ||
        productDesc.includes(searchQuery);

      // Prepare the card's new state
      if (categoryMatch && searchMatch) {
        // First make the card invisible but displayed
        card.style.display = "flex";
        card.style.opacity = "0";
        card.style.transform = "translateY(10px)";
        visibleCount++;

        // Add highlights if needed
        if (searchQuery) {
          const escapedQuery = escapeRegExp(searchQuery);
          const regex = new RegExp(`(${escapedQuery})`, "gi");

          if (nameEl && productName.includes(searchQuery)) {
            nameEl.innerHTML = nameEl.originalText.replace(
              regex,
              '<span class="highlight">$1</span>'
            );
          }
          if (descEl && productDesc.includes(searchQuery)) {
            descEl.innerHTML = descEl.originalText.replace(
              regex,
              '<span class="highlight">$1</span>'
            );
          }
        }

        // Queue the fade in
        setTimeout(() => {
          requestAnimationFrame(() => {
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
          });
        }, 50); // Slight delay for smoother transition
      } else {
        card.style.display = "none";
      }
    });

    // Show/hide no results message
    const noResultsEl = document.getElementById("noResults");
    const productsGrid = document.querySelector(".products-grid");

    if (visibleCount === 0) {
      if (!noResultsEl && productsGrid) {
        const message = document.createElement("div");
        message.id = "noResults";
        message.className = "no-results-message";
        message.innerHTML = `
                    <i class="fas fa-search"></i>
                    <h3>No matching items found</h3>
                    <p>Try adjusting your search or category selection</p>
                    ${searchQuery ? `` : ""}
                `;
        productsGrid.appendChild(message);
      }
    } else if (noResultsEl) {
      noResultsEl.remove();
    }
  }

  // Category button click handlers
  categoryButtons.forEach((button) => {
    button.addEventListener("click", () => {
      categoryButtons.forEach((btn) => btn.classList.remove("active"));
      button.classList.add("active");
      filterProducts();
    });
  });

  // Enhanced search input handling with debounce
  if (searchInput) {
    let searchTimeout;
    searchInput.addEventListener("input", function () {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(() => {
        filterProducts();
      }, 300);
    });

    // Add clear button within search input
    const searchContainer = searchInput.parentElement;
    const clearBtn = document.createElement("button");
    clearBtn.className = "search-clear-btn";
    clearBtn.innerHTML = '<i class="fas fa-times"></i>';
    clearBtn.style.display = "none";
    searchContainer.appendChild(clearBtn);

    searchInput.addEventListener("input", function () {
      clearBtn.style.display = this.value ? "block" : "none";
    });

    clearBtn.addEventListener("click", clearSearch);
  }

  function clearSearch() {
    if (searchInput) {
      searchInput.value = "";
      document.querySelector(".search-clear-btn").style.display = "none";
      filterProducts();
    }
  }

  // Run once on load to ensure initial state
  filterProducts();
});
