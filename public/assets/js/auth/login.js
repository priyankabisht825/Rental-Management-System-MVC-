function togglePassword() {
  const field = document.getElementById("passwordField");
  const icon = document.getElementById("eyeIcon");
  const hide = field.type === "password";
  field.type = hide ? "text" : "password";
  icon.textContent = hide ? "visibility_off" : "visibility";
  if (window.syncMaterialSymbols) {
    window.syncMaterialSymbols(icon);
  }
}

window.togglePassword = togglePassword;
