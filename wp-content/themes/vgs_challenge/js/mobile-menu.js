(function () {
  const btn = document.querySelector("[data-mobile-menu-toggle]");
  const panel = document.querySelector("[data-mobile-menu]");
  if (!btn || !panel) return;

  btn.addEventListener("click", () => {
    const isOpen = !panel.classList.contains("hidden");
    panel.classList.toggle("hidden");
    btn.setAttribute("aria-expanded", String(!isOpen));
  });
})();
