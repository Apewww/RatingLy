(function () {
  function initRatingLyIcons(root) {
    if (typeof window.lucide === 'undefined' || !window.lucide.createIcons) {
      return;
    }
    window.lucide.createIcons({
      root: root || document,
      attrs: { 'stroke-width': 1.75 },
    });
  }

  window.initRatingLyIcons = initRatingLyIcons;

  document.addEventListener('DOMContentLoaded', function () {
    initRatingLyIcons(document);
  });

  document.addEventListener('alpine:initialized', function () {
    initRatingLyIcons(document);
  });
})();
