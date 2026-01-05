(function () {
  const slider = document.querySelector("[data-reviews-slider]");
  if (!slider) return;

  const track = slider.querySelector("[data-reviews-track]");
  const prev = document.querySelector("[data-reviews-prev]");
  const next = document.querySelector("[data-reviews-next]");

  if (!track) return;

  let index = 0;

  function getVisibleCount() {
    const w = window.innerWidth;
    if (w >= 1024) return 3;
    if (w >= 640) return 2;
    return 1;
  }

  function getItemWidth() {
    const first = track.children[0];
    if (!first) return 0;
    return first.getBoundingClientRect().width;
  }

  function clampIndex(i) {
    const total = track.children.length;
    const visible = getVisibleCount();
    const max = Math.max(0, total - visible);
    return Math.max(0, Math.min(i, max));
  }

  function render() {
    index = clampIndex(index);
    const x = getItemWidth() * index;
    track.style.transform = `translateX(-${x}px)`;
  }

  next?.addEventListener("click", () => {
    index += 1;
    render();
  });

  prev?.addEventListener("click", () => {
    index -= 1;
    render();
  });

  window.addEventListener("resize", render);

  render();
})();
