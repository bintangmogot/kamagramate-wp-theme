<?php
/**
 * Per-module Show/Hide toggle and empty-module suppression.
 *
 * - Any module with "Hide this section" enabled in WP Admin is skipped on the frontend
 *   without deleting its saved content.
 * - Pure content modules whose saved text/media fields have all been cleared do not
 *   render empty section shells.
 * - Collapsed Flexible Content layout titles in WP Admin show a subtle [Hidden] indicator.
 */

defined('ABSPATH') || exit;

function kmg_has_content($value): bool {
    if (!is_scalar($value)) {
        return false;
    }
    if (preg_match('/<(?:img|video|audio|iframe)\b[^>]*\bsrc=[\"\']([^\"\']+)[\"\']/i', (string) $value, $media) && trim($media[1]) !== '') {
        return true;
    }
    $text = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/[\s\x{00a0}\x{200b}\x{feff}]+/u', '', $text);
    return $text !== null && $text !== '';
}

function kmg_module_row_has_content($row): bool {
    if (!is_array($row)) {
        return kmg_has_content($row);
    }
    foreach ($row as $name => $value) {
        if (is_bool($value)) {
            continue;
        }
        $field = is_string($name) && str_starts_with($name, 'field_') && function_exists('acf_get_field')
            ? acf_get_field($name)
            : false;
        $field_name = is_array($field) ? ($field['name'] ?? $name) : $name;
        $field_type = is_array($field) ? ($field['type'] ?? '') : '';
        if (in_array($field_type, ['select', 'true_false', 'number', 'tab'], true)
            || preg_match('/(^_|^hide_module$|icon|preset|style|theme|class|checkmark|acf_fc_layout)/i', (string) $field_name)) {
            continue;
        }
        if (is_array($value) ? kmg_module_row_has_content($value) : kmg_has_content($value)) {
            return true;
        }
    }
    return false;
}

/**
 * Layouts that intentionally query live WooCommerce/WordPress data (products, reviews,
 * categories, blog posts, forms, tracking, or built-in fallback media) even when all
 * optional heading fields are left blank. They guard their own output internally.
 */
function kmg_dynamic_module_layouts(): array {
    return [
        'hero_section',
        'featured_products',
        'products_grid',
        'category_grid',
        'catalog_comparison',
        'reviews',
        'reviews_carousel',
        'review_grid',
        'blog_grid',
        'blog_section',
        'posts_grid',
        'sitemap',
        'track_order',
        'contact',
        'contact_callout',
        'support_cta',
        'city_delivery',
        'delivery_cities',
    ];
}

/** True when the current ACF Flexible Content row has been explicitly hidden by the admin. */
function kmg_module_is_hidden(): bool {
    if (!function_exists('get_sub_field')) {
        return false;
    }
    return (bool) get_sub_field('hide_module');
}

/** True when a non-dynamic module has every saved content field cleared. */
function kmg_module_is_empty(?string $layout = null): bool {
    if (!function_exists('get_row') || !function_exists('acf_get_loop') || !acf_get_loop()) {
        return false;
    }
    $layout = $layout !== null ? $layout : (function_exists('get_row_layout') ? (string) get_row_layout() : '');
    if ($layout !== '' && in_array($layout, kmg_dynamic_module_layouts(), true)) {
        return false;
    }
    $row = get_row();
    if (!is_array($row)) {
        return false;
    }
    $content = $row;
    unset($content['acf_fc_layout'], $content['hide_module']);
    return $content !== [] && !kmg_module_row_has_content($content);
}

/** Single check for all template module loops before calling get_template_part(). */
function kmg_should_render_module(?string $layout = null): bool {
    if (kmg_module_is_hidden()) {
        return false;
    }
    if (kmg_module_is_empty($layout)) {
        return false;
    }
    return true;
}

// Show a clear [Hidden] badge on collapsed ACF module bars in WP Admin.
add_filter('acf/fields/flexible_content/layout_title/name=modules', function ($title, $field, $layout, $i) {
    if (function_exists('get_sub_field') && get_sub_field('hide_module')) {
        $title .= ' <span style="display:inline-block;margin-left:8px;padding:1px 8px;border-radius:999px;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;font-size:11px;font-weight:700;vertical-align:middle;">Hidden</span>';
    }
    return $title;
}, 10, 4);
