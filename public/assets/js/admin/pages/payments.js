export function initPaymentsPage() {
  window.applyFilters = function () {
    const q = (document.getElementById("searchInput")?.value || "").trim().toLowerCase();
    const rows = Array.from(document.querySelectorAll("#paymentsTable tbody tr")).filter((row) => row.id !== "pay-empty-row");
    let visible = 0;
    rows.forEach((row) => {
      const hay = (row.dataset.search || row.textContent).toLowerCase();
      const show = !q || hay.includes(q);
      row.style.display = show ? "" : "none";
      if (show) visible++;
    });
    const emptyRow = document.getElementById("pay-empty-row");
    if (emptyRow) {
      emptyRow.style.display = q && visible === 0 ? "" : "none";
      const termEl = document.getElementById("pay-empty-term");
      if (termEl) termEl.textContent = q;
    }
  };
}
