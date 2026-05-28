export function initSearchPage() {
  const root = document.getElementById("global-search-results");
  const query = root?.dataset.query || "";
  if (!query) return;

  const inp = document.getElementById("navbar-search-input");
  if (inp) inp.value = query;
  const clearBtn = document.getElementById("nb-search-clear");
  if (clearBtn) clearBtn.classList.remove("d-none");
}
