<?php
/**
 * Module: Delivery Cities
 * Every visible text element comes from ACF; blank fields are hidden.
 */

$tag          = trim((string) get_sub_field('tag'));
$heading      = trim((string) get_sub_field('title'));
$desc         = trim((string) get_sub_field('description'));
$cities_field = get_sub_field('cities');

$featured_list = [];
if (!empty($cities_field) && is_array($cities_field)) {
    foreach ($cities_field as $c) {
        $pid = is_object($c) ? (int) $c->ID : (int) $c;
        if ($pid > 0) {
            $featured_list[] = $pid;
        }
    }
}

if (count($featured_list) < 6) {
    $additional = get_posts([
        'post_type'      => 'city',
        'posts_per_page' => 6 - count($featured_list),
        'post__not_in'   => $featured_list,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);
    foreach ($additional as $add_p) {
        $featured_list[] = $add_p->ID;
    }
}

$all_cities = get_posts([
    'post_type'      => 'city',
    'posts_per_page' => 18,
    'post__not_in'   => $featured_list,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
]);

if ($tag === '' && $heading === '' && $desc === '' && !$featured_list && !$all_cities) {
    return;
}
?>
<section class="kmg-section kmg-section-tint border-t border-border" data-testid="city-spotlight">
    <div class="kmg-container">
        <?php kmg_section_head([
            'eyebrow' => $tag,
            'title'   => $heading,
            'lead'    => $desc,
        ]); ?>

        <?php if ($featured_list) : ?>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($featured_list as $city_id) :
                    $city_post = get_post($city_id);
                    if (!$city_post) {
                        continue;
                    }
                    $days      = trim((string) get_post_meta($city_id, 'delivery_days', true));
                    $region    = trim((string) get_post_meta($city_id, 'region', true));
                    $city_name = trim((string) get_post_meta($city_id, 'city_name', true)) ?: $city_post->post_title;
                    $permalink = get_permalink($city_id);
                    ?>
                    <a href="<?php echo esc_url($permalink); ?>" class="group flex items-center justify-between gap-4 rounded-2xl border border-border bg-white p-5 transition-all duration-200 hover:-translate-y-1 hover:border-primary">
                        <div class="flex min-w-0 items-center gap-3.5">
                            <span class="kmg-icon !h-12 !w-12 !rounded-xl" aria-hidden="true">
                                <?php echo waklert_render_card_icon(['icon_preset' => 'australia_delivery', 'size_class' => 'h-6 w-6']); ?>
                            </span>
                            <div class="min-w-0">
                                <h3 class="truncate font-heading text-lg font-bold text-ink"><?php echo esc_html($city_name); ?></h3>
                                <?php if ($region !== '' || $days !== '') : ?>
                                    <p class="mt-0.5 flex flex-wrap items-center gap-1.5 text-xs text-muted-foreground">
                                        <?php if ($region !== '') : ?><span class="font-semibold"><?php echo esc_html($region); ?></span><?php endif; ?>
                                        <?php if ($region !== '' && $days !== '') : ?><span aria-hidden="true">&middot;</span><?php endif; ?>
                                        <?php if ($days !== '') : ?>
                                            <span class="inline-flex items-center gap-1 rounded-full bg-success-soft px-2 py-0.5 text-[11px] font-bold text-success">
                                                <span class="h-1.5 w-1.5 rounded-full bg-success" aria-hidden="true"></span>
                                                <?php echo esc_html($days); ?>
                                            </span>
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-soft text-primary transition-colors group-hover:bg-primary group-hover:text-white" aria-hidden="true">
                            <?php echo kmg_glyph('chevron-right', 'h-4 w-4'); ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($all_cities) : ?>
            <div class="mt-10 flex max-w-4xl flex-wrap justify-center gap-2 mx-auto">
                <?php foreach ($all_cities as $c) :
                    $city_name = trim((string) get_post_meta($c->ID, 'city_name', true)) ?: $c->post_title;
                    ?>
                    <a href="<?php echo esc_url(get_permalink($c->ID)); ?>" class="kmg-chip kmg-chip-outline">
                        <?php echo esc_html($city_name); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
