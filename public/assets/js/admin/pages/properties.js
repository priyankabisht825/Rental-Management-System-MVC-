export function initPropertiesPage() {
  let editModal = null;

  window.openEditModal = function (data) {
    document.getElementById("edit_property_id").value = data.property_id;
    document.getElementById("edit_title").value = data.title;
    document.getElementById("edit_price").value = data.price_per_night;
    document.getElementById("edit_location").textContent = [data.city, data.state, data.country].filter(Boolean).join(", ") || "N/A";
    const toggle = document.getElementById("edit_is_active");
    toggle.checked = parseInt(data.is_active, 10) === 1;
    window.updateToggleLabel(toggle.checked);
    if (!editModal) editModal = new bootstrap.Modal(document.getElementById("editModal"));
    editModal.show();
  };

  window.closeEditModal = function () {
    if (editModal) editModal.hide();
  };

  window.updateToggleLabel = function (checked) {
    document.getElementById("toggleLabel").textContent = checked ? "Published" : "Inactive";
  };
}
