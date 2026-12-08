<?php
/**
 * Template Name: Reviews Page
 * Delegates to ACF Page Modules when present; otherwise renders published general reviews
 * with zero hardcoded copy (blank ACF fields stay hidden).
 */

get_header();

if (have_rows('modules')) {
    echo '<main id="main">';
    while (have_rows('modules')) {
        the_row();
        $layout = get_row_layout();
        if (!kmg_should_render_module($layout)) {
            continue;
        }
        get_template_part('modules/content', $layout);
    }
    echo '</main>';
    get_footer();
    return;
}

$eyebrow = trim((string) get_field('eyebrow'));
$heading = trim((string) get_field('heading'));
$desc    = trim((string) get_field('description'));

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
$review_count = count($reviews);
$stars_total  = 0;
foreach ($reviews as $r) {
    $stars_total += (int) get_post_meta($r->ID, 'rating', true) ?: 5;
}
$average = $review_count ? round($stars_total / $review_count, 1) : 0;
?>
<main id="main">
    <?php if ($eyebrow !== '' || $heading !== '' || $desc !== '' || $review_count > 0) : ?>
        <section class="kmg-section kmg-section-tint" data-testid="section-general-reviews">
            <div class="kmg-container">
                <?php kmg_section_head([
                    'eyebrow' => $eyebrow,
                    'title'   => $heading,
                    'lead'    => $desc,
                    'tag'     => 'h1',
                ]); ?>

                <?php if ($review_count > 0) : ?>
                    <div class="mb-10 flex items-center justify-center gap-3">
                        <?php echo kmg_rating_stars((float) $average, 'h-5 w-5'); ?>
                        <span class="font-heading text-2xl font-bold text-ink"><?php echo esc_html(number_format((float) $average, 1)); ?></span>
                        <span class="text-sm text-muted-foreground">(<?php echo esc_html((string) $review_count); ?>)</span>
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($reviews as $i => $r) :
                            $post_id    = $r->ID;
                            $title      = get_the_title($post_id);
                            $body       = trim(wp_strip_all_tags((string) get_post_field('post_content', $post_id)));
                            $reviewer   = trim((string) get_field('name', $post_id)) ?: $title;
                            $meta       = trim((string) get_field('reviewer_meta', $post_id));
                            $rating_val = (int) (get_field('rating', $post_id) ?: 5);
                            $date       = get_the_date('j F Y', $post_id);
                            ?>
                            <figure class="kmg-card flex flex-col" data-testid="review-<?php echo esc_attr((string) $i); ?>">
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
    <?php endif; ?>
</main>
<?php
get_footer();
