<?php
/**
 * Site konseptleri (Yılbaşı, ... ) — kayıt defteri + yükleyici.
 *
 * Yeni konsept eklemek için:
 *  1) partials/<ad>.php dosyasını yaz (stil + dekor + JS; pasifken hiçbir şey basmaz zaten çünkü
 *     sadece aktifken include edilir),
 *  2) aşağıdaki concepts_registry() listesine bir satır ekle.
 * Admin "Konseptler" sayfası listeyi otomatik gösterir. Aynı anda tek konsept aktif olur.
 * Aktif konsept settings.concept_active anahtarında tutulur ('' = hiçbiri).
 */
if (!function_exists('concepts_registry')) {
    function concepts_registry(): array {
        return [
            'newyear' => [
                'label' => 'Yılbaşı',
                'icon'  => '✨',
                'desc'  => 'Klasik yılbaşı: logoda Noel şapkası, çam ağaçları, hediyeler, Noel Baba, sarkan toplar, ışık kordonu, kar ve konfeti, yeni yıl geri sayımı. 31 Aralık–1 Ocak\'ta havai fişek.',
                'file'  => __DIR__ . '/newyear.php',
            ],
            // 'sevgililer' => ['label' => 'Sevgililer Günü', 'icon' => '💝', 'desc' => '...', 'file' => __DIR__ . '/sevgililer.php'],
        ];
    }

    /** Aktif konseptin id'si (yoksa null). Eski 'newyear=1' ayarını da tanır. */
    function active_concept(array $settings): ?string {
        $reg = concepts_registry();
        if (array_key_exists('concept_active', $settings)) {
            $id = (string) $settings['concept_active'];
            return isset($reg[$id]) ? $id : null;
        }
        if (($settings['newyear'] ?? '0') === '1') return 'newyear';
        return null;
    }

    /** Sayfanın </body> öncesinde çağrılır. */
    function render_active_concept(array $settings): void {
        $id = active_concept($settings);
        if ($id === null) return;
        $file = concepts_registry()[$id]['file'];
        if (is_file($file)) {
            require $file;   // dosya $settings'i kullanabilir
        }
    }
}
