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
