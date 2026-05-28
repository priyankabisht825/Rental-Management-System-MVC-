(function () {
  const iconMap = {
    admin_panel_settings: "\u{1F6E1}",
    arrow_back: "\u2190",
    arrow_forward: "\u2192",
    bug_report: "\u{1F41E}",
    calendar_clock: "\u{1F4C5}",
    calendar_month: "\u{1F4C5}",
    campaign: "\u{1F4E3}",
    cancel: "\u2298",
    check_circle: "\u2713",
    close: "\u00D7",
    dark_mode: "\u263E",
    delete: "\u{1F5D1}",
    delete_forever: "\u{1F5D1}",
    domain: "\u{1F3E2}",
    download: "\u2B07",
    edit: "\u270E",
    error: "!",
    group: "\u{1F465}",
    help_outline: "?",
    home: "\u{1F3E0}",
    image: "\u{1F5BC}",
    info: "\u2139",
    light_mode: "\u2600",
    location_on: "\u{1F4CD}",
    lock: "\u{1F512}",
    lock_open: "\u{1F513}",
    lock_reset: "\u21BA",
    logout: "\u21E6",
    mail: "\u2709",
    notifications: "\u{1F514}",
    notifications_active: "\u{1F514}",
    notifications_off: "\u{1F515}",
    payments: "\u{1F4B3}",
    person: "\u{1F464}",
    person_alert: "\u{1F464}",
    photo_camera: "\u{1F4F7}",
    receipt_long: "\u{1F9FE}",
    reply: "\u21A9",
    save: "\u{1F4BE}",
    search: "\u2315",
    search_off: "\u2205",
    send: "\u27A4",
    settings: "\u2699",
    star: "\u2605",
    travel_explore: "\u{1F9ED}",
    trending_up: "\u2197",
    visibility: "\u{1F441}",
    visibility_off: "\u{1F648}"
  };

  function syncIcon(node) {
    if (!node || !node.classList || !node.classList.contains("material-symbols-outlined")) {
      return;
    }

    const iconName = (node.textContent || "").trim().replace(/\s+/g, "_");
    node.dataset.fallback = iconMap[iconName] || "\u2022";
    node.style.setProperty("--icon-fallback-size", node.style.fontSize || "1rem");

    if (!node.getAttribute("aria-label") && iconName) {
      node.setAttribute("aria-label", iconName.replace(/_/g, " "));
    }
  }

  function syncAll(root) {
    const scope = root || document;

    if (scope instanceof Element && scope.classList.contains("material-symbols-outlined")) {
      syncIcon(scope);
    }

    scope.querySelectorAll?.(".material-symbols-outlined").forEach(syncIcon);
  }

  document.addEventListener("DOMContentLoaded", function () {
    syncAll(document);

    const observer = new MutationObserver(function (mutations) {
      mutations.forEach(function (mutation) {
        if (mutation.type === "characterData" && mutation.target.parentElement) {
          syncIcon(mutation.target.parentElement);
        }

        mutation.addedNodes.forEach(function (node) {
          if (node.nodeType === 1) {
            syncAll(node);
          }
        });
      });
    });

    observer.observe(document.body, {
      childList: true,
      characterData: true,
      subtree: true
    });
  });

  window.syncMaterialSymbols = syncAll;
})();
