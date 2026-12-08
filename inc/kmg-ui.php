<?php
/**
 * Kamagramate UI helpers.
 *
 * Presentation-only building blocks shared by modules and templates. They never
 * contain copy: every string they print is passed in from ACF fields.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Inline UI glyphs (arrows, ticks, chrome). Content icons live in icon-library.php.
 */
function kmg_glyph(string $name, string $class = 'h-5 w-5'): string {
    $paths = [
        'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-left'  => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
        'check'       => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'plus'        => '<path d="M12 5v14M5 12h14"/>',
        'minus'       => '<path d="M5 12h14"/>',
        'close'       => '<path d="M6 6l12 12M18 6 6 18"/>',
        'menu'        => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'search'      => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'phone'       => '<path d="M21 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 2.1 5.2 2 2 0 0 1 4.1 3h3a2 2 0 0 1 2 1.7c.1.9.4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 10.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.8.7a2 2 0 0 1 1.7 2Z"/>',
        'mail'        => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/>',
        'chat'        => '<path d="M21 12a8 8 0 0 1-11.8 7L4 20l1.1-4.6A8 8 0 1 1 21 12Z"/>',
        'send'        => '<path d="m21 3-9.5 9.5M21 3l-6.5 18-3-8.5L3 9.5 21 3Z"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        'chevron-right' => '<path d="m9 6 6 6-6 6"/>',
        'copy'        => '<rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/>',
        'tag'         => '<path d="M20.5 13.5 13.5 20.5a2 2 0 0 1-2.8 0l-7.2-7.2V4.5h8.8l7.2 7.2a2 2 0 0 1 0 2.8Z"/><circle cx="8" cy="8" r="1.3"/>',
        'external'    => '<path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>',
        'quote'       => '<path d="M9 7H5v6h4v4H5M19 7h-4v6h4v4h-4"/>',
    ];

    if (!isset($paths[$name])) {
        return '';
    }

    return sprintf(
        '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>',
        esc_attr($class),
        $paths[$name]
    );
}

/**
 * Filled star row for ratings (1-5).
 */
function kmg_stars(int $rating = 5, string $class = 'h-4 w-4'): string {
    $rating = max(0, min(5, $rating));
    $out = '<span class="kmg-stars" role="img" aria-label="' . esc_attr(sprintf('%d out of 5', $rating)) . '">';
    for ($i = 1; $i <= 5; $i++) {
        $fill = $i <= $rating ? 'currentColor' : 'none';
        $out .= '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="' . $fill . '" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m12 3.5 2.6 5.3 5.9.8-4.3 4.1 1 5.8L12 16.8l-5.2 2.7 1-5.8-4.3-4.1 5.9-.8L12 3.5Z"/></svg>';
    }
    return $out . '</span>';
}

/**
 * Fractional star row (0.0 to 5.0) for product cards, product hero rating links, and review summaries.
 */
function kmg_rating_stars(float $rating = 0.0, string $class = 'h-4 w-4', string $aria_label = ''): string {
    $rating = max(0.0, min(5.0, $rating));
    if ($aria_label === '') {
        $aria_label = $rating > 0
            ? sprintf('%s out of 5 stars', number_format($rating, 1))
            : 'No ratings yet';
    }
    $path = '<path d="m12 3.5 2.6 5.3 5.9.8-4.3 4.1 1 5.8L12 16.8l-5.2 2.7 1-5.8-4.3-4.1 5.9-.8L12 3.5Z"/>';
    $out  = '<span class="inline-flex shrink-0 items-center gap-0.5" role="img" aria-label="' . esc_attr($aria_label) . '">';
    for ($star = 1; $star <= 5; $star++) {
        $fill_pct = (int) round(max(0.0, min(1.0, $rating - $star + 1.0)) * 100);
        $out .= '<span class="relative inline-block ' . esc_attr($class) . '">';
        $out .= '<svg class="' . esc_attr($class) . ' text-input" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' . $path . '</svg>';
        if ($fill_pct > 0) {
            $out .= '<span class="absolute inset-0 overflow-hidden text-accent" style="width:' . esc_attr((string) $fill_pct) . '%">';
            $out .= '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' . $path . '</svg>';
            $out .= '</span>';
        }
        $out .= '</span>';
    }
    return $out . '</span>';
}

/**
 * Section header: eyebrow, heading, lead. Prints nothing when all are empty.
 *
 * @param array $args {
 *   @type string $eyebrow
 *   @type string $title
 *   @type string $lead
 *   @type string $align   'center' (default) or 'left'
 *   @type string $tag     Heading tag, default h2
 *   @type string $size    'h2' (default) or 'display'
 *   @type bool   $dark    Heading on a dark band
 *   @type string $class   Extra wrapper classes
 * }
 */
function kmg_section_head(array $args): void {
    $eyebrow = trim((string) ($args['eyebrow'] ?? ''));
    $title   = trim((string) ($args['title'] ?? ''));
    $lead    = trim((string) ($args['lead'] ?? ''));

    if ($eyebrow === '' && $title === '' && $lead === '') {
        return;
    }

    $align   = ($args['align'] ?? 'center') === 'left' ? '' : ' kmg-head-center';
    $tag     = in_array($args['tag'] ?? 'h2', ['h1', 'h2', 'h3'], true) ? ($args['tag'] ?? 'h2') : 'h2';
    $size    = ($args['size'] ?? 'h2') === 'display' ? 'kmg-display' : 'kmg-h2';
    $dark    = !empty($args['dark']) ? ' text-white' : '';
    $class   = trim((string) ($args['class'] ?? ''));
    ?>
    <header class="kmg-head<?php echo $align; ?><?php echo $class !== '' ? ' ' . esc_attr($class) : ''; ?>">
        <?php if ($eyebrow !== '') : ?>
            <p class="kmg-eyebrow"><?php echo esc_html($eyebrow); ?></p>
        <?php endif; ?>
        <?php if ($title !== '') : ?>
            <<?php echo $tag; ?> class="<?php echo esc_attr($size . $dark); ?>"><?php echo esc_html($title); ?></<?php echo $tag; ?>>
        <?php endif; ?>
        <?php if ($lead !== '') : ?>
            <p class="kmg-lead"><?php echo nl2br(esc_html($lead)); ?></p>
        <?php endif; ?>
    </header>
    <?php
}

/**
 * Pill button. Prints nothing without both label and URL.
 */
function kmg_button(string $label, string $url, string $variant = 'primary', string $extra = '', bool $arrow = true): void {
    $label = trim($label);
    $url   = trim($url);
    if ($label === '' || $url === '') {
        return;
    }
    $external = preg_match('#^https?://#i', $url) && strpos($url, home_url()) !== 0;
    printf(
        '<a href="%s" class="kmg-btn kmg-btn-%s%s"%s>%s%s</a>',
        esc_url($url),
        esc_attr($variant),
        $extra !== '' ? ' ' . esc_attr($extra) : '',
        $external ? ' target="_blank" rel="noopener"' : '',
        esc_html($label),
        $arrow ? ($variant === 'primary'
            ? '<span class="-mr-3 flex h-8 w-8 items-center justify-center rounded-full bg-white text-primary">' . kmg_glyph('arrow-right', 'h-4 w-4') . '</span>'
            : kmg_glyph('arrow-right')) : ''
    );
}

/**
 * Normalise an ACF image value (array, ID or URL) to an attachment ID or URL.
 */
function kmg_image($image, string $size = 'large', array $attr = []): string {
    if (empty($image)) {
        return '';
    }
    $id = is_array($image) ? (int) ($image['ID'] ?? $image['id'] ?? 0) : (is_numeric($image) ? (int) $image : 0);
    if ($id > 0) {
        return wp_get_attachment_image($id, $size, false, $attr);
    }
    $url = is_array($image) ? ($image['url'] ?? '') : (string) $image;
    if ($url === '') {
        return '';
    }
    $attr_html = '';
    foreach ($attr as $key => $value) {
        $attr_html .= sprintf(' %s="%s"', esc_attr($key), esc_attr($value));
    }
    return sprintf('<img src="%s"%s>', esc_url($url), $attr_html);
}

/**
 * Australian phone helpers shared by header, footer and contact modules.
 */
function kmg_phone_display(string $raw): string {
    $digits = preg_replace('/\D+/', '', $raw);
    if (str_starts_with($digits, '61') && strlen($digits) >= 11) {
        $digits = '0' . substr($digits, 2);
    }
    if (strlen($digits) === 10 && str_starts_with($digits, '0')) {
        return substr($digits, 0, 4) . ' ' . substr($digits, 4, 3) . ' ' . substr($digits, 7, 3);
    }
    return trim($raw);
}

function kmg_phone_href(string $raw): string {
    $digits = preg_replace('/\D+/', '', $raw);
    return $digits === '' ? '' : 'tel:' . $digits;
}

/**
 * Build a wa.me / t.me link from a number. Returns '' when no number is set.
 */
function kmg_chat_url(string $raw, string $network = 'whatsapp'): string {
    $raw = trim($raw);
    if ($raw === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $raw)) {
        return $raw;
    }
    $digits = preg_replace('/\D+/', '', $raw);
    if (str_starts_with($digits, '0')) {
        $digits = '61' . substr($digits, 1);
    }
    return $network === 'telegram' ? 'https://t.me/+' . $digits : 'https://wa.me/' . $digits;
}

/**
 * High-contrast, email-client-safe status capsule for WooCommerce order emails.
 */
function kmg_email_capsule(string $label, string $tone = 'primary'): string {
    $tones = [
        'primary' => ['bg' => '#6b2bd9', 'dot' => '#e9d5ff', 'ring' => 'rgba(233,213,255,0.28)', 'shadow' => 'rgba(107,43,217,0.34)'],
        'emerald' => ['bg' => '#15803d', 'dot' => '#86efac', 'ring' => 'rgba(134,239,172,0.30)', 'shadow' => 'rgba(21,128,61,0.34)'],
        'crimson' => ['bg' => '#dc2626', 'dot' => '#fecaca', 'ring' => 'rgba(254,202,202,0.30)', 'shadow' => 'rgba(220,38,38,0.34)'],
        'ink'     => ['bg' => '#22124f', 'dot' => '#c4b5fd', 'ring' => 'rgba(196,181,253,0.28)', 'shadow' => 'rgba(34,18,79,0.32)'],
    ];
    $t = $tones[$tone] ?? $tones['primary'];
    return '<span style="display:inline-block;padding:7px 14px 7px 11px;border-radius:999px;background-color:' . $t['bg'] . ';color:#ffffff;font-family:\'Afacad\',-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Helvetica,Arial,sans-serif;font-size:12px;font-weight:700;line-height:1;letter-spacing:0.08em;text-transform:uppercase;box-shadow:0 6px 14px -6px ' . $t['shadow'] . ';">'
        . '<span style="display:inline-block;width:8px;height:8px;border-radius:999px;background-color:' . $t['dot'] . ';vertical-align:middle;margin-right:8px;margin-top:-1px;box-shadow:0 0 0 3px ' . $t['ring'] . ';">&nbsp;</span>'
        . '<span style="vertical-align:middle;">' . esc_html($label) . '</span>'
        . '</span>';
}

/**
 * Top bar inside WooCommerce status email cards: prominent capsule on left, order reference on right.
 */
function kmg_email_status_header(string $label, string $tone, string $order_num): string {
    return '<table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid #f1ecf9;">'
        . '<tr>'
        . '<td style="padding:0 8px 14px 0;vertical-align:middle;">' . kmg_email_capsule($label, $tone) . '</td>'
        . '<td style="padding:0 0 14px 8px;text-align:right;vertical-align:middle;font-family:\'SFMono-Regular\',Consolas,\'Liberation Mono\',Menlo,monospace;font-size:12px;font-weight:700;letter-spacing:0.04em;color:#6b6580;">ORDER #' . esc_html($order_num) . '</td>'
        . '</tr>'
        . '</table>';
}
