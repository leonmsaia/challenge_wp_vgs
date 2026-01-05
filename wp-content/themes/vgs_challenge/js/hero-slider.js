(function () {
  const root = document.querySelector("[data-hero-slider]");
  if (!root) return;

  const slides = Array.from(root.querySelectorAll("[data-slide]"));
  const dots = Array.from(root.querySelectorAll("[data-dot]"));
  const prevBtn = root.querySelector("[data-prev]");
  const nextBtn = root.querySelector("[data-next]");

  if (!slides.length) return;

  let index = 0;
  let timer = null;
  const AUTOPLAY_MS = 6000;

  function setActive(nextIndex) {
    index = (nextIndex + slides.length) % slides.length;

    slides.forEach((slide, i) => {
      const isActive = i === index;
      slide.style.opacity = isActive ? "1" : "0";
      slide.setAttribute("aria-hidden", isActive ? "false" : "true");
    });

    dots.forEach((dot, i) => {
      const isActive = i === index;
      dot.style.backgroundColor = isActive ? "rgba(255,255,255,0.8)" : "rgba(255,255,255,0.3)";
      dot.setAttribute("aria-current", isActive ? "true" : "false");
    });
  }

  function next() { setActive(index + 1); }
  function prev() { setActive(index - 1); }

  function start() {
    stop();
    timer = window.setInterval(next, AUTOPLAY_MS);
  }

  function stop() {
    if (timer) window.clearInterval(timer);
    timer = null;
  }

  nextBtn?.addEventListener("click", () => { stop(); next(); start(); });
  prevBtn?.addEventListener("click", () => { stop(); prev(); start(); });

  dots.forEach((dot, i) => {
    dot.addEventListener("click", () => { stop(); setActive(i); start(); });
  });

  // Pause on hover/focus
  root.addEventListener("mouseenter", stop);
  root.addEventListener("mouseleave", start);
  root.addEventListener("focusin", stop);
  root.addEventListener("focusout", start);

  // Init
  setActive(0);
  start();
})();
