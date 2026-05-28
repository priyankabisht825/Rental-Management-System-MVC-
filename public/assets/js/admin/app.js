import { initAdminNavigation } from "./navigation.js";
import { initAdminTables } from "./tables.js";
import { initBookingsPage } from "./pages/bookings.js";
import { initPaymentsPage } from "./pages/payments.js";
import { initPropertiesPage } from "./pages/properties.js";
import { initReviewsPage } from "./pages/reviews.js";
import { initSearchPage } from "./pages/search.js";
import { initSettingsPage } from "./pages/settings.js";

document.addEventListener("DOMContentLoaded", () => {
  initAdminNavigation();
  initAdminTables();
  initPageScripts();
  setTimeout(() => document.querySelector(".rs-toast")?.remove(), 3500);
});

function initPageScripts() {
  const page = document.body.dataset.page || "";
  const pages = {
    bookings: initBookingsPage,
    payments: initPaymentsPage,
    properties: initPropertiesPage,
    reviews: initReviewsPage,
    search: initSearchPage,
    settings: initSettingsPage,
  };

  if (typeof pages[page] === "function") {
    pages[page]();
  }
}
