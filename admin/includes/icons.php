<?php
/**
 * Kafe / menü için seçilebilir emoji ikonları.
 */

function category_icons(): array
{
    return [
        // İçecek
        '☕', '🍵', '🫖', '🧋', '🥤', '🧃', '🥛', '🍼',
        '🍺', '🍻', '🥂', '🍷', '🍸', '🍹', '🧉', '🧊',
        // Tatlı / fırın
        '🍰', '🧁', '🎂', '🍮', '🍩', '🍪', '🍫', '🍬',
        '🍭', '🍦', '🍨', '🍧', '🥧', '🧇', '🥞', '🥐',
        '🥖', '🍞', '🥯', '🥨', '🧀',
        // Yemek / atıştırmalık
        '🥗', '🥪', '🌮', '🌯', '🥙', '🍕', '🍔', '🍟',
        '🌭', '🍿', '🥚', '🍳', '🥓', '🥩', '🍗', '🍖',
        '🍝', '🍜', '🍲', '🍛', '🍣', '🍱', '🥟', '🍤',
        '🥑', '🌽', '🥕', '🥦', '🍅', '🥒', '🧅', '🧄',
        // Meyve
        '🍎', '🍏', '🍐', '🍊', '🍋', '🍌', '🍉', '🍇',
        '🍓', '🫐', '🍒', '🍑', '🥭', '🍍', '🥝', '🍈',
        // Kuruyemiş / baharat
        '🌰', '🥜', '🍯', '🧂',
        // Atmosfer / genel
        '⭐', '✨', '🔥', '💛', '❤️', '💚', '🌸', '🌺',
        '🌻', '🍃', '🌿', '🪴', '🏡', '☀️', '🌙', '❄️',
        '🎀', '🎁', '🛒', '📋', '🏷️', '💎', '👑', '🐆',
    ];
}

/**
 * Ürün glyph'i boş veya kategori ikonuyla aynıysa NULL (kategori fallback).
 */
function normalize_product_glyph(?string $glyph, string $categoryIcon): ?string
{
    $glyph = trim((string) $glyph);
    $categoryIcon = trim($categoryIcon) !== '' ? trim($categoryIcon) : '☕';
    if ($glyph === '' || $glyph === $categoryIcon) {
        return null;
    }
    return $glyph;
}

/**
 * Menü / admin önizleme — glyph yoksa kategori ikonu.
 */
function display_product_glyph(?string $glyph, string $categoryIcon): string
{
    $glyph = trim((string) $glyph);
    if ($glyph !== '') {
        return $glyph;
    }
    $categoryIcon = trim($categoryIcon);
    return $categoryIcon !== '' ? $categoryIcon : '☕';
}

/**
 * Gizli input + tıklanabilir emoji ızgarası basar.
 * Compact ve full modda da ızgara varsayılan kapalıdır; toggle ile açılır.
 *
 * @param string $inputName form alanı adı (icon / glyph)
 * @param string $selected  seçili emoji
 * @param string $formId    varsa form="..." (tablo satırları için)
 * @param string $compact   'full' | 'compact'
 */
function render_icon_picker(string $inputName, string $selected = '☕', string $formId = '', string $compact = 'full'): void
{
    $icons = category_icons();
    if ($selected === '') {
        $selected = '☕';
    }
    if (!in_array($selected, $icons, true)) {
        array_unshift($icons, $selected);
    }

    $formAttr = $formId !== '' ? ' form="' . htmlspecialchars($formId, ENT_QUOTES, 'UTF-8') . '"' : '';
    $uid = 'ip_' . bin2hex(random_bytes(4));
    $wrapClass = $compact === 'compact' ? 'icon-picker-wrap compact' : 'icon-picker-wrap full';
    ?>
    <div class="<?= htmlspecialchars($wrapClass, ENT_QUOTES, 'UTF-8') ?>" data-picker="<?= htmlspecialchars($uid, ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden"
             name="<?= htmlspecialchars($inputName, ENT_QUOTES, 'UTF-8') ?>"
             value="<?= htmlspecialchars($selected, ENT_QUOTES, 'UTF-8') ?>"
             <?= $formAttr ?>
             class="icon-picker-value"
             id="<?= htmlspecialchars($uid, ENT_QUOTES, 'UTF-8') ?>_val">
      <button type="button" class="icon-picker-toggle" aria-expanded="false" title="İkon seç">
        <span class="icon-picker-current"><?= $selected ?></span>
        <span class="icon-picker-caret">▼</span>
      </button>
      <div class="icon-picker" role="listbox" aria-label="İkon listesi">
        <?php foreach ($icons as $icon): ?>
          <button type="button"
                  class="icon-opt<?= $icon === $selected ? ' selected' : '' ?>"
                  data-icon="<?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>"
                  aria-label="İkon seç"><?= $icon ?></button>
        <?php endforeach; ?>
      </div>
    </div>
    <?php
}

/**
 * Ürün ekle/düzenle formu — glyph boşsa menüde kategori ikonu kullanılır.
 *
 * @param string $glyph        Kayıtlı ürün emojisi (boş olabilir)
 * @param string $categoryIcon Seçili kategorinin ikonu (önizleme / fallback)
 */
function render_product_glyph_picker(string $glyph, string $categoryIcon): void
{
    $icons = category_icons();
    $glyph = trim($glyph);
    $display = $glyph !== '' ? $glyph : $categoryIcon;
    ?>
    <div class="glyph-picker-field" id="glyphPicker">
      <div class="glyph-picker-row">
        <div class="icon-picker">
          <button type="button" class="icon-picker-btn" id="glyphPickerBtn" aria-expanded="false" aria-haspopup="listbox" title="Emoji seç"><?= $display ?></button>
          <input type="hidden" name="glyph" id="glyphInput" value="<?= htmlspecialchars($glyph, ENT_QUOTES, 'UTF-8') ?>">
          <div class="icon-picker-panel glyph-picker-panel" role="listbox" aria-label="Emoji listesi" hidden>
            <button type="button" class="icon-opt icon-opt-reset" data-reset="1" title="Kategori ikonunu kullan">↺ Kategori ikonu</button>
            <?php foreach ($icons as $icon): ?>
              <button type="button" class="icon-opt<?= $glyph === $icon ? ' selected' : '' ?>"><?= $icon ?></button>
            <?php endforeach; ?>
          </div>
        </div>
        <span class="glyph-picker-label">İkon seç ▼</span>
      </div>
      <p class="muted" id="glyphHint" style="margin-top:6px; font-size:12px;">
        <?= $glyph !== '' ? 'Ürüne özel emoji seçildi.' : 'Seçilmezse kategori emojisi kullanılır: ' . htmlspecialchars($categoryIcon) ?>
      </p>
    </div>
    <?php
}
