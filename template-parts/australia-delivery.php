<?php
/**
 * Shared, field-driven Australia Delivery page template.
 * Every text field comes from ACF/post meta; blank fields and empty sections stay hidden.
 */
defined('ABSPATH') || exit;

$read = static function ($name) use ($args) {
    return isset($args['fields']) ? ($args['fields'][$name] ?? '') : get_field($name);
};

$city                  = trim((string) $read('city_name')) ?: get_the_title();
$region                = trim((string) $read('region'));
$days                  = trim((string) $read('delivery_days'));
$demographic           = trim((string) $read('demographic'));
$industry              = trim((string) $read('industry'));
$population            = trim((string) $read('population'));
$facts_date            = trim((string) $read('facts_date'));
$facts_source          = trim((string) $read('facts_source'));
$hero_heading          = trim((string) $read('hero_heading'));
$hero_desc             = trim((string) $read('hero_desc'));
$shop_btn_label        = trim((string) $read('shop_button_label'));
$products_btn_label    = trim((string) $read('products_button_label'));
$carrier               = trim((string) $read('carrier'));
$summary_heading       = trim((string) $read('summary_heading'));
$delivery_link_label   = trim((string) $read('delivery_link_label'));
$about_label           = trim((string) $read('about_label'));
$about_heading         = trim((string) $read('about_heading'));
$desc                  = trim((string) $read('desc'));
$features_heading      = trim((string) $read('features_heading'));
$reasons_heading       = trim((string) $read('reasons_heading'));
$products_label        = trim((string) $read('products_label'));
$products_heading      = trim((string) $read('products_heading'));
$products_desc         = trim((string) $read('products_desc'));
$all_products_label    = trim((string) $read('all_products_label'));
$faq_label             = trim((string) $read('faq_label'));
$faq_heading           = trim((string) $read('faq_heading'));
$faq_link_label        = trim(str_replace(['→', '->', '&rarr;'], '', (string) $read('faq_link_label')));
$cta_heading           = trim((string) $read('cta_heading'));
$cta_desc              = trim((string) $read('cta_desc'));
$cta_button_label      = trim((string) $read('cta_button_label'));

$shop           = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$contact        = home_url('/contact/');
$product_anchor = wp_unique_id('delivery-products-');

$summary = array_filter([
    'Delivery' => [
        'val'   => $days !== '' ? $days : trim((string) $read('delivery_note')),
        'badge' => 'bg-success-soft text-success border-border',
    ],
    'Shipping' => [
        'val'   => trim((string) $read('shipping_note')),
        'badge' => 'bg-primary-soft text-primary border-border',
    ],
    'Packaging' => [
        'val'   => trim((string) $read('packaging_note')),
        'badge' => 'bg-primary-soft text-ink border-border',
    ],
    'Tracking' => [
        'val'   => trim((string) $read('tracking_note')),
        'badge' => 'bg-primary-softer text-ink border-border',
    ],
], static function ($item) {
    return $item['val'] !== '';
});

$features = array_values(array_filter((array) $read('features'), static function ($row) {
    return trim((string) ($row['feat'] ?? '')) !== '';
}));

$reasons = array_values(array_filter((array) $read('reasons'), static function ($row) {
    return trim((string) ($row['title'] ?? '')) !== '' || trim((string) ($row['text'] ?? '')) !== '';
}));

$faqs = array_values(array_filter((array) $read('faqs'), static function ($row) {
    return trim((string) ($row['question'] ?? '')) !== '' && trim((string) ($row['answer'] ?? '')) !== '';
}));

$reviews = array_values(array_filter((array) $read('reviews'), static function ($row) {
    return trim((string) ($row['text'] ?? '')) !== '';
}));

$whatsapp_raw = trim((string) (get_field('whatsapp_button_url', 'option') ?: get_field('whatsapp_number', 'option')));
$whatsapp     = $whatsapp_raw !== '' && function_exists('kmg_chat_url') ? kmg_chat_url($whatsapp_raw) : '';
?>

<?php if ($hero_heading !== '' || $hero_desc !== '' || $summary) : ?>
<section class="relative isolate overflow-hidden border-b border-border bg-ink text-white">
    <div class="kmg-container grid items-center gap-10 py-14 md:py-20 <?php echo ($summary || $summary_heading !== '') ? 'lg:grid-cols-[1.15fr_.85fr] lg:gap-14' : ''; ?>">
        <div>
            <?php if ($region !== '') : ?>
                <p class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-white">
                    <span class="h-2 w-2 rounded-full bg-primary-light" aria-hidden="true"></span>
                    <?php echo esc_html($region); ?>
                </p>
            <?php endif; ?>

            <?php if ($hero_heading !== '') : ?>
                <h1 class="kmg-display !text-white"><?php echo esc_html($hero_heading); ?></h1>
            <?php endif; ?>

            <?php if ($hero_desc !== '') : ?>
                <p class="kmg-lead mt-5 max-w-xl !text-white/80"><?php echo esc_html($hero_desc); ?></p>
            <?php endif; ?>

            <?php if ($shop_btn_label !== '' || $products_btn_label !== '') : ?>
                <div class="mt-8 flex flex-wrap gap-3">
                    <?php if ($shop_btn_label !== '') : ?>
                        <?php kmg_button($shop_btn_label, $shop, 'light'); ?>
                    <?php endif; ?>
                    <?php if ($products_btn_label !== '') : ?>
                        <?php kmg_button($products_btn_label, '#' . $product_anchor, 'ghost-light', '', false); ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($summary || $summary_heading !== '' || $carrier !== '') : ?>
            <aside aria-label="Delivery summary" class="rounded-3xl border border-border bg-white p-6 text-ink md:p-8">
                <?php if ($carrier !== '' || $summary_heading !== '') : ?>
                    <div class="border-b border-border pb-5">
                        <?php if ($carrier !== '') : ?>
                            <p class="text-xs font-bold uppercase tracking-widest text-primary"><?php echo esc_html($carrier); ?></p>
                        <?php endif; ?>
                        <?php if ($summary_heading !== '') : ?>
                            <h2 class="mt-1 font-heading text-xl font-bold text-ink"><?php echo esc_html($summary_heading); ?></h2>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($summary) : ?>
                    <div class="divide-y divide-border py-1">
                        <?php foreach ($summary as $label => $item) : ?>
                            <div class="flex items-center justify-between gap-4 py-3.5">
                                <span class="text-sm font-bold text-ink"><?php echo esc_html($label); ?></span>
                                <span class="inline-block rounded-lg border px-3 py-1 text-xs font-bold <?php echo esc_attr($item['badge']); ?>">
                                    <?php echo esc_html($item['val']); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($delivery_link_label !== '') : ?>
                    <div class="mt-4 border-t border-border pt-4">
                        <a class="kmg-btn kmg-btn-primary kmg-btn-sm w-full" href="<?php echo esc_url($contact); ?>">
                            <?php echo esc_html($delivery_link_label); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </aside>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($about_label !== '' || $about_heading !== '' || $desc !== '' || $population !== '' || $demographic !== '' || $industry !== '' || $features) : ?>
<section class="kmg-section kmg-section-tint border-b border-border">
    <div class="kmg-container grid items-start gap-10 <?php echo $features ? 'lg:grid-cols-[1.15fr_.85fr] lg:gap-14' : ''; ?>">
        <div>
            <?php if ($about_label !== '') : ?>
                <p class="kmg-eyebrow"><?php echo esc_html($about_label); ?></p>
            <?php endif; ?>
            <?php if ($about_heading !== '') : ?>
                <h2 class="kmg-h2 mt-3"><?php echo esc_html($about_heading); ?></h2>
            <?php endif; ?>
            <?php if ($desc !== '') : ?>
                <div class="prose mt-5 max-w-none text-muted-foreground"><?php echo wp_kses_post(wpautop($desc)); ?></div>
            <?php endif; ?>

            <?php if ($population !== '' || $demographic !== '' || $industry !== '') : ?>
                <div class="kmg-card mt-6 !p-6">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <?php if ($population !== '') : ?>
                            <div class="rounded-xl bg-primary-softer p-4">
                                <span class="block text-xs font-semibold text-muted-foreground">Population</span>
                                <strong class="mt-1 block font-heading text-lg font-bold text-ink"><?php echo esc_html($population); ?></strong>
                            </div>
                        <?php endif; ?>
                        <?php if ($industry !== '') : ?>
                            <div class="rounded-xl bg-primary-softer p-4">
                                <span class="block text-xs font-semibold text-muted-foreground">Industries</span>
                                <strong class="mt-1 block font-heading text-base font-bold text-ink"><?php echo esc_html($industry); ?></strong>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if ($demographic !== '') : ?>
                        <p class="mt-4 text-sm leading-relaxed text-muted-foreground"><?php echo esc_html($demographic); ?></p>
                    <?php endif; ?>
                    <?php if ($facts_source !== '') : ?>
                        <p class="mt-3 border-t border-border pt-3 text-xs text-muted-foreground">
                            <?php if ($facts_date !== '') : ?><?php echo esc_html($facts_date); ?>: <?php endif; ?>
                            <a href="<?php echo esc_url($facts_source); ?>" target="_blank" rel="noopener noreferrer" class="underline hover:text-primary"><?php echo esc_html($facts_source); ?></a>
                        </p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($features) : ?>
            <aside class="kmg-card">
                <?php if ($features_heading !== '') : ?>
                    <h3 class="border-b border-border pb-4 font-heading text-xl font-bold text-ink"><?php echo esc_html($features_heading); ?></h3>
                <?php endif; ?>
                <ul class="mt-5 space-y-3">
                    <?php foreach ($features as $feature) : ?>
                        <li class="flex items-start gap-3 rounded-xl bg-primary-softer p-3.5">
                            <span aria-hidden="true" class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-primary text-white"><?php echo kmg_glyph('check', 'h-3 w-3'); ?></span>
                            <span class="text-sm font-semibold text-ink"><?php echo esc_html($feature['feat']); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </aside>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($reasons) : ?>
<section class="kmg-section border-b border-border bg-white">
    <div class="kmg-container">
        <?php kmg_section_head(['title' => $reasons_heading]); ?>
        <div class="grid gap-6 md:grid-cols-3">
            <?php foreach ($reasons as $index => $reason) : ?>
                <article class="kmg-card flex flex-col">
                    <span class="kmg-num text-2xl"><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span>
                    <?php if (!empty($reason['title'])) : ?>
                        <h3 class="kmg-h3 mt-4"><?php echo esc_html($reason['title']); ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($reason['text'])) : ?>
                        <p class="mt-3 text-[17px] leading-relaxed text-muted-foreground"><?php echo esc_html($reason['text']); ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
$ids        = array_filter(array_map('absint', (array) $read('selected_products')));
$query_args = ['post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 4, 'orderby' => 'menu_order', 'order' => 'ASC'];
if ($ids) {
    $query_args['post__in'] = $ids;
    $query_args['orderby']  = 'post__in';
}
if (function_exists('wc_get_product_visibility_term_ids')) {
    $visibility              = wc_get_product_visibility_term_ids();
    $query_args['tax_query'] = [['taxonomy' => 'product_visibility', 'field' => 'term_taxonomy_id', 'terms' => [$visibility['exclude-from-catalog']], 'operator' => 'NOT IN']];
}
$products = function_exists('wc_get_product') ? new WP_Query($query_args) : null;
if ($products && $products->have_posts()) : ?>
<section id="<?php echo esc_attr($product_anchor); ?>" class="kmg-section kmg-section-tint scroll-mt-24 border-b border-border">
    <div class="kmg-container">
        <?php kmg_section_head([
            'eyebrow' => $products_label,
            'title'   => $products_heading,
            'lead'    => $products_desc,
        ]); ?>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <?php
            $previous_product = $GLOBALS['product'] ?? null;
            while ($products->have_posts()) :
                $products->the_post();
                $GLOBALS['product'] = wc_get_product(get_the_ID());
                wc_get_template_part('content', 'product');
            endwhile;
            wp_reset_postdata();
            $GLOBALS['product'] = $previous_product;
            ?>
        </div>

        <?php if ($all_products_label !== '') : ?>
            <div class="mt-10 text-center">
                <?php kmg_button($all_products_label, $shop, 'outline'); ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($reviews) : ?>
<section class="kmg-section border-b border-border bg-white">
    <div class="kmg-container">
        <div class="grid gap-6 md:grid-cols-2">
            <?php foreach ($reviews as $review) :
                $rating = max(0, min(5, (int) ($review['rating'] ?? 0)));
                $author = trim((string) ($review['author'] ?? ''));
                $date   = trim((string) ($review['date'] ?? ''));
                ?>
                <figure class="kmg-card flex flex-col">
                    <?php if ($rating > 0) : ?>
                        <div class="mb-4"><?php echo kmg_stars($rating); ?></div>
                    <?php endif; ?>
                    <blockquote class="flex-1 text-[17px] leading-relaxed text-muted-foreground"><?php echo esc_html($review['text']); ?></blockquote>
                    <?php if ($author !== '' || $date !== '') : ?>
                        <figcaption class="mt-6 flex items-center gap-3 border-t border-border pt-4 text-sm">
                            <?php if ($author !== '') : ?>
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-soft font-heading font-bold uppercase text-primary"><?php echo esc_html(mb_substr($author, 0, 1)); ?></span>
                                <span class="font-semibold text-ink"><?php echo esc_html($author); ?></span>
                            <?php endif; ?>
                            <?php if ($date !== '') : ?>
                                <span class="text-muted-foreground"><?php echo esc_html($date); ?></span>
                            <?php endif; ?>
                        </figcaption>
                    <?php endif; ?>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($faqs) : ?>
<section class="kmg-section kmg-section-tint border-b border-border">
    <div class="kmg-container-narrow">
        <?php kmg_section_head([
            'eyebrow' => $faq_label,
            'title'   => $faq_heading,
        ]); ?>

        <div class="space-y-3.5">
            <?php foreach ($faqs as $faq) : ?>
                <details class="kmg-accordion group rounded-2xl border border-border bg-white px-6 py-4">
                    <summary class="flex items-center justify-between gap-4 font-heading text-lg font-bold text-ink">
                        <span><?php echo esc_html($faq['question']); ?></span>
                        <span class="kmg-accordion-icon flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-soft text-primary"><?php echo kmg_glyph('plus', 'h-4 w-4'); ?></span>
                    </summary>
                    <div class="prose mt-3 border-t border-border pt-3 text-muted-foreground">
                        <?php echo wp_kses_post(wpautop($faq['answer'])); ?>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>

        <?php if ($faq_link_label !== '') : ?>
            <p class="mt-8 text-center">
                <a class="kmg-link" href="<?php echo esc_url(home_url('/faq/')); ?>">
                    <?php echo esc_html($faq_link_label); ?>
                    <?php echo kmg_glyph('arrow-right'); ?>
                </a>
            </p>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($cta_heading !== '' || $cta_desc !== '' || $cta_button_label !== '') : ?>
<section class="kmg-section-sm bg-white">
    <div class="kmg-container">
        <div class="rounded-[2.5rem] bg-ink px-8 py-14 text-center text-white md:px-16 md:py-20">
            <?php if ($cta_heading !== '') : ?>
                <h2 class="kmg-h2 mx-auto max-w-2xl !text-white"><?php echo esc_html($cta_heading); ?></h2>
            <?php endif; ?>
            <?php if ($cta_desc !== '') : ?>
                <p class="kmg-lead mx-auto mt-5 max-w-xl !text-white/75"><?php echo esc_html($cta_desc); ?></p>
            <?php endif; ?>
            <?php if ($cta_button_label !== '') : ?>
                <div class="mt-8 flex justify-center">
                    <?php kmg_button($cta_button_label, $shop, 'light'); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>
