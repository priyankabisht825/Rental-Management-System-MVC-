export function initAdminNavigation() {
  document.querySelectorAll(".admin-nav-link").forEach((link) => {
    link.addEventListener("click", () => {
      sessionStorage.setItem("realSpacesLastAdminPage", link.getAttribute("href") || "");
    });
  });

  let helpModal = null;
  let navbarEmptyRow = null;
  let gPressed = false;
  let gTimer = null;

  window.nbOpenHelp = function () {
    if (!helpModal) {
      helpModal = new bootstrap.Modal(document.getElementById("helpModal"));
    }
    helpModal.show();
  };

  window.nbSearch = function (raw) {
    const q = raw.trim().toLowerCase();
    const clearBtn = document.getElementById("nb-search-clear");
    if (clearBtn) clearBtn.classList.toggle("d-none", !q);

    const pageInput = document.getElementById("searchInput");
    if (pageInput && typeof window.applyFilters === "function") {
      pageInput.value = raw;
      window.applyFilters();
      return;
    }
    if (document.querySelector(".db-card") !== null) return;
    if (document.getElementById("global-search-results")) {
      filterSearchPage(q);
      return;
    }

    const rows = Array.from(document.querySelectorAll("tbody tr")).filter((row) => row.id !== "nb-empty-row");
    if (!rows.length) return;

    let visible = 0;
    rows.forEach((row) => {
      const hay = (row.dataset.search || row.textContent).toLowerCase();
      const show = !q || hay.includes(q);
      row.style.display = show ? "" : "none";
      if (show) visible++;
    });

    if (q && visible === 0) {
      if (!navbarEmptyRow) {
        navbarEmptyRow = document.createElement("tr");
        navbarEmptyRow.id = "nb-empty-row";
        navbarEmptyRow.innerHTML =
          '<td colspan="99" class="text-center py-5 text-muted">' +
          '<span class="material-symbols-outlined d-block mb-2" style="font-size:40px;color:#ccc;">search_off</span>' +
          'No results for &ldquo;<strong id="nb-empty-term"></strong>&rdquo;</td>';
        rows[0].closest("tbody").appendChild(navbarEmptyRow);
      }
      const termEl = document.getElementById("nb-empty-term");
      if (termEl) termEl.textContent = q;
      navbarEmptyRow.style.display = "";
    } else if (navbarEmptyRow) {
      navbarEmptyRow.style.display = "none";
    }
  };

  window.nbDoSearch = function () {
    const inp = document.getElementById("navbar-search-input");
    if (!inp) return;
    const q = inp.value.trim();
    if (!q) return;
    window.location.href = "search?q=" + encodeURIComponent(q);
  };

  function filterSearchPage(q) {
    document.querySelectorAll(".search-section").forEach((sec) => {
      const cards = sec.querySelectorAll(".search-result-card");
      let visible = 0;
      cards.forEach((card) => {
        const hay = (card.dataset.search || card.textContent).toLowerCase();
        const show = !q || hay.includes(q);
        card.style.display = show ? "" : "none";
        if (show) visible++;
      });
      const empty = sec.querySelector(".search-section-empty");
      if (empty) empty.style.display = q && visible === 0 ? "" : "none";
      const badge = sec.querySelector(".search-count-badge");
      if (badge) badge.textContent = visible;
    });
  }

  window.nbClearSearch = function () {
    const inp = document.getElementById("navbar-search-input");
    if (inp) {
      inp.value = "";
      window.nbSearch("");
      inp.focus();
    }
  };

  document.addEventListener("keydown", (e) => {
    const tag = (e.target.tagName || "").toLowerCase();
    const inInput = ["input", "textarea", "select"].includes(tag) || e.target.isContentEditable;

    if (e.key === "/" && !inInput) {
      e.preventDefault();
      const searchInput = document.getElementById("navbar-search-input");
      if (searchInput) searchInput.focus();
      return;
    }
    if (e.key === "?" && !inInput) {
      window.nbOpenHelp();
      return;
    }
    if (e.key === "Escape") {
      if (inInput) window.nbClearSearch();
      return;
    }
    if (inInput) return;

    if (e.key.toLowerCase() === "g" && !e.ctrlKey && !e.metaKey) {
      gPressed = true;
      clearTimeout(gTimer);
      gTimer = setTimeout(() => {
        gPressed = false;
      }, 1500);
      return;
    }
    if (gPressed) {
      const map = { d: "dashboard", p: "properties", b: "bookings", u: "users", r: "reviews", s: "settings" };
      const page = map[e.key.toLowerCase()];
      if (page) {
        gPressed = false;
        window.location.href = page === "dashboard" ? "dashboard" : page;
      }
    }
  });
}
