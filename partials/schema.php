<?php
/**
 * LocalBusiness yapılandırılmış verisi (JSON-LD).
 *
 * Bu, Lighthouse'un SEO puanına dahil olan bir şey değil (o puan sadece
 * teknik/crawl edilebilirlik kontrolü) — ama Google'ın "Begümce", "Niğde
 * kafe" gibi aramalarda işletmeyi doğru anlamasına ve haritalarda/zengin
 * sonuçlarda görünmesine gerçekten yardımcı olan asıl şey bu.
 *
 * $addr / $phone / $mapsUrl / $ogImage / $ogBaseUrl bu dosyayı require
 * eden sayfada (index.php / menu.php) tanımlı olabilir de olmayabilir de —
 * hepsi güvenli şekilde ele alınıyor.
 */
$schemaAddr    = $addr ?? '';
$schemaPhone   = $phone ?? '';
$schemaMapsUrl = $mapsUrl ?? '';
$schemaImage   = $ogImage ?? '';
$schemaBaseUrl = $ogBaseUrl ?? '';

$schemaData = [
    '@context'      => 'https://schema.org',
    '@type'         => 'CafeOrCoffeeShop',
    'name'          => 'Begümce',
    'image'         => $schemaImage !== '' ? $schemaImage : null,
    'url'           => $schemaBaseUrl !== '' ? $schemaBaseUrl . '/' : null,
    'telephone'     => $schemaPhone !== '' ? $schemaPhone : null,
    'servesCuisine' => 'Kahve, Tatlı, Atıştırmalık',
    'priceRange'    => '₺₺',
    'address'       => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => $schemaAddr !== '' ? $schemaAddr : null,
        'addressLocality' => 'Niğde',
        'addressCountry'  => 'TR',
    ],
];
if ($schemaMapsUrl !== '') { $schemaData['hasMap'] = $schemaMapsUrl; }

$stripNulls = function ($v) { return $v !== null; };
$schemaData['address'] = array_filter($schemaData['address'], $stripNulls);
$schemaData = array_filter($schemaData, $stripNulls);
?>
<script type="application/ld+json"><?= json_encode($schemaData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
