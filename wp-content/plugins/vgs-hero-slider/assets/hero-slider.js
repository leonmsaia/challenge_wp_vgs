(function () {
  function initSlider(root) {
    const slides = Array.from(root.querySelectorAll("[data-slide]"));
    const prevBtn = root.querySelector("[data-prev]");
    const nextBtn = root.querySelector("[data-next]");
    const dotsWrap = root.querySelector("[data-dots]");
    const dots = dotsWrap ? Array.from(dotsWrap.querySelectorAll("[data-dot]")) : [];

    if (!slides.length) return;

    let index = slides.findIndex((s) => s.getAttribute("aria-hidden") === "false");
    if (index < 0) index = 0;

    function setActive(nextIndex) {
      index = (nextIndex + slides.length) % slides.length;

      slides.forEach((slide, i) => {
        const active = i === index;
        slide.style.opacity = active ? "1" : "0";
        slide.setAttribute("aria-hidden", active ? "false" : "true");
      });

      dots.forEach((dot, i) => {
        const active = i === index;
        dot.setAttribute("aria-current", active ? "true" : "false");
        dot.classList.toggle("bg-white/80", active);
        dot.classList.toggle("bg-white/30", !active);
      });
    }

    prevBtn && prevBtn.addEventListener("click", () => setActive(index - 1));
    nextBtn && nextBtn.addEventListener("click", () => setActive(index + 1));

    dots.forEach((dot, i) => dot.addEventListener("click", () => setActive(i)));

    // Optional auto-rotate
    const interval = root.getAttribute("data-interval");
    const ms = interval ? parseInt(interval, 10) : 0;
    if (ms && ms > 0) {
      setInterval(() => setActive(index + 1), ms);
    }
  }

  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-hero-slider]").forEach(initSlider);
  });
})();
