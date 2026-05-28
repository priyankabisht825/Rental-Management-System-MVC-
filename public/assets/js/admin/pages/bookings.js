export function initBookingsPage() {
  let editModal = null;
  let activeFilter = document.querySelector(".filter-btn.btn-primary")?.dataset.filter || "all";

  window.openEditModal = function (data) {
    document.getElementById("edit_booking_id").value = data.booking_id;
    document.getElementById("edit_check_in").value = data.check_in ? data.check_in.substring(0, 10) : "";
    document.getElementById("edit_check_out").value = data.check_out ? data.check_out.substring(0, 10) : "";
    document.getElementById("edit_amount").value = data.total_amount;
    document.getElementById("edit_status").value = data.status;
    document.getElementById("modal_subtitle").textContent = data.guest_name + "  ·  " + data.property_title;
    if (!editModal) editModal = new bootstrap.Modal(document.getElementById("editModal"));
    editModal.show();
  };

  window.closeEditModal = function () {
    if (editModal) editModal.hide();
  };

  window.setFilter = function (val) {
    activeFilter = val;
    document.querySelectorAll(".filter-btn").forEach((btn) => {
      const active = btn.dataset.filter === val;
      btn.className = "btn btn-sm filter-btn " + (active ? "btn-primary" : "btn-outline-secondary");
    });
    window.applyFilters();
  };

  window.applyFilters = function () {
    const search = document.getElementById("searchInput").value.toLowerCase();
    const rows = document.querySelectorAll(".booking-row");
    let visible = 0;
    rows.forEach((row) => {
      const ok = (activeFilter === "all" || row.dataset.status === activeFilter) && (!search || row.dataset.search.includes(search));
      row.style.display = ok ? "" : "none";
      if (ok) visible++;
    });
    const el = document.getElementById("visibleCount");
    if (el) el.textContent = visible;
  };
}
