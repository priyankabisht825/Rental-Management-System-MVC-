export function initSettingsPage() {
  window.selectTheme = function (theme) {
    document.getElementById("selected-theme").value = theme;
    document.documentElement.setAttribute("data-bs-theme", theme);
    ["light", "dark"].forEach((t) => {
      const btn = document.getElementById("theme-" + t);
      btn.className = "btn w-100 d-flex flex-column align-items-center gap-1 py-3 " + (t === theme ? "btn-primary" : "btn-outline-secondary");
    });
  };

  window.uploadAvatarAjax = function (input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    const reader = new FileReader();

    reader.onload = function (e) {
      document.getElementById("avatar-preview").src = e.target.result;
    };
    reader.readAsDataURL(file);

    const formData = new FormData();
    formData.append("settings_action", "avatar");
    formData.append("avatar", file);
    formData.append("ajax", "1");

    const btn = document.querySelector('button[onclick*="avatar-upload"]');
    if (btn) {
      btn.disabled = true;
      btn.textContent = "Uploading...";
    }

    fetch("settings", { method: "POST", body: formData })
      .then((r) => r.text())
      .then((text) => {
        try {
          const data = JSON.parse(text);
          if (data.success) {
            const avatar = document.getElementById("avatar-preview");
            avatar.src = data.avatar_url;
            avatar.dataset.original = data.avatar_url;
            window.showAvatarToast("Profile picture updated!", "success");
          } else {
            document.getElementById("avatar-preview").src = document.getElementById("avatar-preview").dataset.original || "";
            window.showAvatarToast(data.error || "Upload failed", "danger");
          }
        } catch (e) {
          console.error("Avatar upload - server response:", text);
          window.showAvatarToast("Upload failed. Please try again.", "danger");
        }
      })
      .catch((e) => {
        console.error("Fetch error:", e);
        window.showAvatarToast("Upload failed. Please try again.", "danger");
      })
      .finally(() => {
        if (btn) {
          btn.disabled = false;
          btn.textContent = "Change Avatar";
        }
        input.value = "";
      });
  };

  window.removeAvatarAjax = function () {
    if (!confirm("Remove profile picture?")) return;
    const formData = new FormData();
    formData.append("settings_action", "remove_avatar");
    formData.append("ajax", "1");

    fetch("settings", { method: "POST", body: formData })
      .then((r) => r.json())
      .then((data) => {
        if (data.success) {
          const name = document.querySelector("h5.fw-bold") ? document.querySelector("h5.fw-bold").textContent.trim() : "Admin";
          const avatar = document.getElementById("avatar-preview");
          document.getElementById("avatar-preview").src =
            avatar.dataset.defaultAvatar || avatar.dataset.original || "";
          window.showAvatarToast("Profile picture removed", "success");
        } else {
          window.showAvatarToast(data.error || "Failed to remove photo", "danger");
        }
      })
      .catch(() => {
        window.showAvatarToast("Something went wrong. Please try again.", "danger");
      });
  };

  window.showAvatarToast = function (msg, type) {
    const existing = document.getElementById("avatar-toast");
    if (existing) existing.remove();
    const toast = document.createElement("div");
    toast.id = "avatar-toast";
    toast.className = "rs-toast alert alert-" + type + " d-flex align-items-center gap-2 shadow";
    toast.innerHTML = '<span class="material-symbols-outlined">' + (type === "success" ? "check_circle" : "error") + "</span>" + msg;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
  };

  window.toggleTwoFactor = function (checked) {
    document.getElementById("tfa-hidden").value = checked ? "1" : "0";
    setTimeout(() => {
      document.getElementById("tfa-form").submit();
    }, 300);
  };
}
