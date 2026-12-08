<?php
/**
 * Module: Review Grid
 * Every visible heading/copy element comes from ACF; blank fields are hidden.
 */

$tag     = trim((string) get_sub_field('tag'));
$heading = trim((string) get_sub_field('heading'));
$desc    = trim((string) get_sub_field('description'));

$reviews = get_posts([
    'post_type'      => 'review',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'meta_query'     => [
        'relation' => 'OR',
        ['key' => 'linked_product', 'compare' => 'NOT EXISTS'],
        ['key' => 'linked_product', 'value' => '', 'compare' => '='],
    ],
]);

if ($tag === '' && $heading === '' && $desc === '' && !$reviews) {
    return;
}

$total = count($reviews);
$stars = 0;
foreach ($reviews as $r) {
    $stars += (int) get_post_meta($r->ID, 'rating', true) ?: 5;
}
$average = $total ? round($stars / $total, 1) : 0;
?>
<section class="kmg-section bg-white">
    <div class="kmg-container">
        <?php kmg_section_head([
            'eyebrow' => $tag,
            'title'   => $heading,
            'lead'    => $desc,
        ]); ?>

        <?php if ($total > 0) : ?>
            <div class="mb-10 flex items-center justify-center gap-3">
                <?php echo kmg_rating_stars((float) $average, 'h-5 w-5'); ?>
                <span class="font-heading text-2xl font-bold text-ink"><?php echo esc_html(number_format((float) $average, 1)); ?></span>
                <span class="text-sm text-muted-foreground">(<?php echo esc_html((string) $total); ?>)</span>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($reviews as $r) :
                    $post_id    = is_object($r) ? $r->ID : (int) $r;
                    $title      = get_the_title($post_id);
                    $body       = trim(wp_strip_all_tags((string) get_post_field('post_content', $post_id)));
                    $reviewer   = trim((string) get_field('name', $post_id)) ?: $title;
                    $meta       = trim((string) get_field('reviewer_meta', $post_id));
                    $rating_val = (int) (get_field('rating', $post_id) ?: 5);
                    $date       = get_the_date('j F Y', $post_id);
                    ?>
                    <figure class="kmg-card flex flex-col">
                        <div class="flex items-center justify-between gap-3">
                            <?php echo kmg_stars($rating_val); ?>
                            <?php if ($date !== '') : ?>
                                <time datetime="<?php echo esc_attr(get_the_date('c', $post_id)); ?>" class="shrink-0 text-[14px] text-muted-foreground"><?php echo esc_html($date); ?></time>
                            <?php endif; ?>
                        </div>
                        <p class="mt-5 font-heading text-xl font-bold text-ink"><?php echo esc_html($title); ?></p>
                        <?php if ($body !== '') : ?>
                            <blockquote class="mt-3 flex-1 text-[17px] leading-relaxed text-muted-foreground"><?php echo esc_html($body); ?></blockquote>
                        <?php endif; ?>
                        <figcaption class="mt-6 flex items-center gap-3 border-t border-border pt-5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-soft font-heading text-sm font-bold uppercase text-primary"><?php echo esc_html(mb_substr($reviewer, 0, 1)); ?></span>
                            <span>
                                <span class="block text-[15px] font-semibold text-ink"><?php echo esc_html($reviewer); ?></span>
                                <?php if ($meta !== '') : ?><span class="block text-[14px] text-muted-foreground"><?php echo esc_html($meta); ?></span><?php endif; ?>
                            </span>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
