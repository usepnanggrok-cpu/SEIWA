<?php

/**
 * File: generate_vbelt_placeholders.php
 * Fungsi: Skrip generator gambar vektor SVG V-Belt
 * Deskripsi: Menghasilkan placeholder SVG penampang V-Belt beresolusi tajam untuk master part katalog.
 */

/**
 * Generate minimal SVG placeholder images for V-Belt types.
 * Run with: php generate_vbelt_placeholders.php
 */
$vbelts = [
    'V-BELT-A45' => ['label' => 'V-BELT A-45', 'color' => '#1e3a5f', 'accent' => '#2563EB', 'spec' => 'High Power'],
    'V-BELT-A70' => ['label' => 'V-BELT A-70', 'color' => '#1e3a5f', 'accent' => '#0ea5e9', 'spec' => 'Industrial'],
    'V-BELT-B80' => ['label' => 'V-BELT B-80', 'color' => '#1a1a2e', 'accent' => '#7c3aed', 'spec' => 'Heavy Duty'],
    'V-BELT-C100' => ['label' => 'V-BELT C-100', 'color' => '#1a1a2e', 'accent' => '#dc2626', 'spec' => 'Raw Edge Cogged'],
    'V-BELT-D120' => ['label' => 'V-BELT D-120', 'color' => '#1a1a2e', 'accent' => '#d97706', 'spec' => 'Agricultural'],
];

$dir = __DIR__.'/public/images/vbelts/';
if (! is_dir($dir)) {
    mkdir($dir, 0755, true);
}

foreach ($vbelts as $partNo => $belt) {
    $slug = strtolower(str_replace(['V-BELT-', ' '], ['vbelt_', '_'], $partNo));
    $filename = $dir.$slug.'.svg';
    $label = $belt['label'];
    $spec = $belt['spec'];
    $color = $belt['color'];
    $accent = $belt['accent'];

    // Create SVG representing a V-Belt cross-section side view
    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300" width="400" height="300">
  <!-- Background -->
  <rect width="400" height="300" fill="#F8FAFC" rx="8"/>
  
  <!-- Belt body - top flat view representation -->
  <rect x="40" y="90" width="320" height="80" rx="4" fill="{$color}"/>
  
  <!-- V-Shape cross-section trapezoid -->
  <polygon points="40,90 360,90 355,170 45,170" fill="{$color}" opacity="0.95"/>
  
  <!-- Belt ribs/texture lines -->
  <line x1="80" y1="90" x2="80" y2="170" stroke="#ffffff" stroke-width="1" opacity="0.15"/>
  <line x1="120" y1="90" x2="120" y2="170" stroke="#ffffff" stroke-width="1" opacity="0.15"/>
  <line x1="160" y1="90" x2="160" y2="170" stroke="#ffffff" stroke-width="1" opacity="0.15"/>
  <line x1="200" y1="90" x2="200" y2="170" stroke="#ffffff" stroke-width="1" opacity="0.15"/>
  <line x1="240" y1="90" x2="240" y2="170" stroke="#ffffff" stroke-width="1" opacity="0.15"/>
  <line x1="280" y1="90" x2="280" y2="170" stroke="#ffffff" stroke-width="1" opacity="0.15"/>
  <line x1="320" y1="90" x2="320" y2="170" stroke="#ffffff" stroke-width="1" opacity="0.15"/>
  
  <!-- Belt sheen highlight -->
  <rect x="40" y="90" width="320" height="15" rx="4" fill="#ffffff" opacity="0.12"/>
  
  <!-- Accent color stripe top -->
  <rect x="40" y="88" width="320" height="6" rx="2" fill="{$accent}" opacity="0.9"/>
  
  <!-- Accent color stripe bottom -->
  <rect x="45" y="166" width="310" height="6" rx="2" fill="{$accent}" opacity="0.9"/>
  
  <!-- Belt cross-section indicator (right side) -->
  <polygon points="360,88 375,90 375,170 360,172" fill="{$color}" opacity="0.6"/>
  <line x1="367" y1="88" x2="367" y2="172" stroke="{$accent}" stroke-width="2"/>
  
  <!-- Part Number Label -->
  <rect x="100" y="195" width="200" height="40" rx="8" fill="{$accent}" opacity="0.15"/>
  <text x="200" y="220" font-family="'Courier New', monospace" font-size="17" font-weight="bold" text-anchor="middle" fill="{$color}">{$label}</text>
  
  <!-- Spec label -->
  <text x="200" y="250" font-family="Arial, sans-serif" font-size="11" text-anchor="middle" fill="#64748B">{$spec} | JIS K 6323 Standard</text>
  
  <!-- QC Badge -->
  <circle cx="55" cy="55" r="24" fill="{$accent}" opacity="0.12"/>
  <text x="55" y="50" font-family="Arial, sans-serif" font-size="9" font-weight="bold" text-anchor="middle" fill="{$accent}">SEIWA</text>
  <text x="55" y="63" font-family="Arial, sans-serif" font-size="7" text-anchor="middle" fill="{$accent}">QC</text>

  <!-- Dimension annotations -->
  <line x1="40" y1="75" x2="360" y2="75" stroke="{$accent}" stroke-width="0.5" stroke-dasharray="3,3" opacity="0.5"/>
  <text x="200" y="72" font-family="Arial, sans-serif" font-size="9" text-anchor="middle" fill="#94a3b8">Belt Width</text>
  
  <!-- Height annotation -->
  <line x1="30" y1="88" x2="30" y2="172" stroke="{$accent}" stroke-width="0.5" stroke-dasharray="3,3" opacity="0.5"/>
  <text x="16" y="135" font-family="Arial, sans-serif" font-size="8" text-anchor="middle" fill="#94a3b8" transform="rotate(-90,16,135)">Height</text>
</svg>
SVG;
    file_put_contents($filename, $svg);
    echo "Generated: {$filename}\n";
}
echo "Done!\n";
