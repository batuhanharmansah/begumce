<?php
/**
 * Sağ alt köşede her zaman sabit duran hızlı erişim butonları:
 * Konum (harita), Telefon (ara), WhatsApp (mesaj).
 *
 * $phone ve $mapsUrl değişkenleri bu dosyayı require eden sayfada
 * (index.php / menu.php) zaten tanımlı — burada tekrar hesaplamaya
 * gerek yok, sadece link formatlarını hazırlıyoruz.
 */
$fabPhoneDigits = preg_replace('/\D+/', '', $phone ?? '');
$fabWaNumber = '';
if ($fabPhoneDigits !== '') {
    // Yerel format (0xxx...) -> WhatsApp uluslararası format (90xxx...)
    $fabWaNumber = (substr($fabPhoneDigits, 0, 1) === '0')
        ? '90' . substr($fabPhoneDigits, 1)
        : $fabPhoneDigits;
}
$fabWaUrl   = $fabWaNumber !== '' ? 'https://wa.me/' . $fabWaNumber : null;
$fabTelUrl  = $fabPhoneDigits !== '' ? 'tel:' . $fabPhoneDigits : null;
$fabMapsUrl = $mapsUrl ?? 'https://maps.google.com';
?>
<div class="fab-stack">
  <a class="fab fab-maps" href="<?= htmlspecialchars($fabMapsUrl) ?>" target="_blank" rel="noopener" aria-label="Haritada aç">📍</a>
  <?php if ($fabTelUrl): ?>
  <a class="fab fab-phone" href="<?= htmlspecialchars($fabTelUrl) ?>" aria-label="Ara">☎</a>
  <?php endif; ?>
  <?php if ($fabWaUrl): ?>
  <a class="fab fab-whatsapp" href="<?= htmlspecialchars($fabWaUrl) ?>" target="_blank" rel="noopener" aria-label="WhatsApp'tan yaz">
    <svg viewBox="0 0 32 32" width="23" height="23" fill="currentColor" aria-hidden="true"><path d="M16.02 3C9.4 3 4 8.36 4 15c0 2.34.66 4.52 1.8 6.38L4 29l7.82-1.74A11.9 11.9 0 0 0 16.02 27C22.64 27 28 21.64 28 15S22.64 3 16.02 3Zm0 21.6c-1.97 0-3.86-.55-5.48-1.58l-.39-.24-4.64 1.03 1.03-4.53-.26-.4A9.55 9.55 0 0 1 5.4 15c0-5.86 4.77-10.6 10.62-10.6S26.6 9.14 26.6 15 21.87 24.6 16.02 24.6Zm5.85-7.94c-.32-.16-1.9-.94-2.2-1.05-.3-.11-.51-.16-.73.16-.21.32-.84 1.05-1.03 1.26-.19.21-.38.24-.7.08-.32-.16-1.36-.5-2.6-1.61-.96-.86-1.61-1.92-1.8-2.24-.19-.32-.02-.49.14-.65.14-.14.32-.38.48-.56.16-.19.21-.32.32-.54.11-.21.05-.4-.03-.56-.08-.16-.73-1.76-1-2.41-.26-.63-.53-.55-.73-.56h-.62c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66s1.15 3.08 1.31 3.29c.16.21 2.26 3.45 5.48 4.84.77.33 1.37.53 1.83.68.77.24 1.47.21 2.02.13.62-.09 1.9-.78 2.17-1.53.27-.75.27-1.4.19-1.53-.08-.13-.29-.21-.61-.37Z"/></svg>
  </a>
  <?php endif; ?>
</div>
