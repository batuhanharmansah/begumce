<?php
/**
 * Bölümler arasında kullanılan küçük altın süsleme (flourish).
 * Herhangi bir arka plan rengiyle uyumlu çalışsın diye kendi arka planı
 * yok — sadece altın çizgi/şekil, .ornament CSS'i partials/style.php'de.
 */
?>
<div class="ornament" aria-hidden="true">
  <svg viewBox="0 0 200 20" preserveAspectRatio="xMidYMid meet">
    <line x1="0" y1="10" x2="82" y2="10" stroke="#C9A227" stroke-width="1" stroke-opacity=".6"></line>
    <line x1="118" y1="10" x2="200" y2="10" stroke="#C9A227" stroke-width="1" stroke-opacity=".6"></line>
    <circle cx="88" cy="10" r="2.4" fill="#C9A227"></circle>
    <rect x="95" y="5" width="10" height="10" fill="#C9A227" transform="rotate(45 100 10)"></rect>
    <circle cx="112" cy="10" r="2.4" fill="#C9A227"></circle>
  </svg>
</div>
