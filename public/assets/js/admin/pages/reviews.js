export function initReviewsPage() {
  window.rsToggleReply = function (id) {
    const el = document.getElementById("reply-form-" + id);
    if (!el) return;
    el.classList.toggle("d-none");
    if (!el.classList.contains("d-none")) {
      const textarea = el.querySelector("textarea");
      if (textarea) textarea.focus();
    }
  };

  window.applyFilters = function () {
    const inp = document.getElementById("searchInput");
    const q = inp ? inp.value.trim().toLowerCase() : "";
    const clearBtn = document.getElementById("rv-clear-btn");
    if (clearBtn) clearBtn.classList.toggle("d-none", !q);
    const nbClear = document.getElementById("nb-search-clear");
    if (nbClear) nbClear.classList.toggle("d-none", !q);

    const cards = Array.from(document.querySelectorAll(".rv-card"));
    let visible = 0;
    cards.forEach((card) => {
      const hay = (card.dataset.search || card.textContent).toLowerCase();
      const show = !q || hay.includes(q);
      card.style.display = show ? "" : "none";
      if (show) visible++;
    });

    const emptyRow = document.getElementById("rv-empty-row");
    if (emptyRow) {
      emptyRow.style.display = q && visible === 0 ? "" : "none";
      const termEl = document.getElementById("rv-empty-term");
      if (termEl) termEl.textContent = q;
    }

    const countEl = document.getElementById("reviews-count");
    if (countEl) countEl.textContent = visible + " review" + (visible !== 1 ? "s" : "");
  };

  window.clearReviewSearch = function () {
    const inp = document.getElementById("searchInput");
    if (inp) {
      inp.value = "";
      window.applyFilters();
      inp.focus();
    }
  };

  window.filterByCard = function (keyword) {
    const inp = document.getElementById("searchInput");
    if (!inp) return;
    const current = inp.value.trim().toLowerCase();
    if (current === keyword || keyword === "all") {
      inp.value = "";
    } else {
      inp.value = keyword;
    }
    window.applyFilters();
    const grid = document.getElementById("reviews-grid");
    if (grid) grid.scrollIntoView({ behavior: "smooth", block: "start" });
  };
}
