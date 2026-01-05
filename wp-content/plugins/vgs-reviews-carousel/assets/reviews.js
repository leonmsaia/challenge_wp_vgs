(function () {
  const starSvg = () => `
    <svg viewBox="0 0 20 20" class="h-4 w-4 fill-[#F5B301]" aria-hidden="true">
      <path d="M10 1.5l2.6 5.5 6 .9-4.3 4.2 1 6-5.3-2.9-5.3 2.9 1-6L1.4 7.9l6-.9L10 1.5z"/>
    </svg>
  `;

  const clamp = (n, min, max) => Math.max(min, Math.min(max, n));

  document.querySelectorAll("[data-reviews-carousel]").forEach(async (root) => {
    const track = root.querySelector("[data-reviews-track]");
    const prevBtn = document.querySelector("[data-reviews-prev]");
    const nextBtn = document.querySelector("[data-reviews-next]");
    const src = root.dataset.source;

    let reviews = [];
    try {
      const res = await fetch(src, { cache: "no-store" });
      reviews = await res.json();
    } catch (e) {
      // silent fail
      return;
    }

    // Build cards (exact layout like screenshot)
    reviews.forEach((r) => {
      const rating = clamp(parseInt(r.rating || 0, 10), 0, 5);

      const card = document.createElement("article");
      card.className =
        "vgs-review-card shrink-0 bg-white shadow-sm ring-1 ring-slate-200";

      card.innerHTML = `
        <div class="p-6">
          <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-4">
              <img
                src="${r.avatar || ""}"
                alt=""
                class="h-12 w-12 rounded-full object-cover"
                loading="lazy"
              />
              <span class="h-10 w-[2px] bg-lime-600"></span>
              <div class="text-sm font-extrabold text-indigo-700">${r.name || ""}</div>
            </div>

            <div class="text-right">
              <div class="flex items-center justify-end gap-1">
                ${Array.from({ length: rating }).map(starSvg).join("")}
              </div>
              <div class="mt-1 text-xs text-slate-400">${r.date || ""}</div>
            </div>
          </div>

          <p class="mt-6 text-sm leading-6 text-slate-500">
            ${escapeHtml(r.comment || "")}
          </p>
        </div>
      `;

      track.appendChild(card);
    });

    // Responsive visible cards like screenshot
    // Desktop: 3, Tablet: 2, Mobile: 1
    let index = 0;
    let perPage = 3;
    let cardWidth = 0;
    const gap = 32; // gap-8 => 32px

    const calc = () => {
      const w = root.clientWidth;
      perPage = w < 640 ? 1 : w < 1024 ? 2 : 3;

      // set fixed card width to match design
      // 3 cards + 2 gaps inside viewport
      const totalGaps = (perPage - 1) * gap;
      cardWidth = Math.floor((w - totalGaps) / perPage);

      track.querySelectorAll(".vgs-review-card").forEach((el) => {
        el.style.width = `${cardWidth}px`;
        el.style.borderRadius = "0px"; // screenshot looks sharp; change to 0
      });

      // clamp index to last page
      const maxIndex = Math.max(0, reviews.length - perPage);
      index = clamp(index, 0, maxIndex);
      move();
    };

    const move = () => {
      const x = index * (cardWidth + gap);
      track.style.transform = `translateX(-${x}px)`;
    };

    const next = () => {
      const maxIndex = Math.max(0, reviews.length - perPage);
      index = index >= maxIndex ? 0 : index + perPage;
      index = clamp(index, 0, maxIndex);
      move();
    };

    const prev = () => {
      const maxIndex = Math.max(0, reviews.length - perPage);
      index = index <= 0 ? maxIndex : index - perPage;
      index = clamp(index, 0, maxIndex);
      move();
    };

    if (nextBtn) nextBtn.addEventListener("click", next);
    if (prevBtn) prevBtn.addEventListener("click", prev);

    window.addEventListener("resize", calc, { passive: true });
    calc();
  });

  function escapeHtml(str) {
    return String(str)
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;");
  }
})();
