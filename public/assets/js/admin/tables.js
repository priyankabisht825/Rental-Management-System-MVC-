/**
 * Small shared table enhancements.
 * Future filters, exports, pagination, and AJAX loading can grow here.
 */
export function initAdminTables() {
  document.querySelectorAll("table").forEach((table) => {
    table.classList.add("align-middle");
  });
}
