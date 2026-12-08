<?php
/**
 * Dedicated per-product reviews summary, review cards grid, and submission form.
 * Modelled on Kamagra Jelly AU's per-product reviews pattern, styled in Kamagra Mate's palette.
 *
 * @var array $args Values passed by get_template_part().
 */

$args         = isset($args) && is_array($args) ? $args : [];
$product_id   = absint($args['product_id'] ?? get_the_ID());
$product_name = (string) ($args['product_name'] ?? get_the_title($product_id));

$reviews = get_posts([
    'post_type'      => 'review',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'meta_query'     => [[
        'key'     => 'linked_product',
        'value'   => $product_id,
        'compare' => '=',
    ]],
]);

$review_count   = count($reviews);
$rating_count   = 0;
$rating_total   = 0.0;
$review_ratings = [];
$rating_counts  = array_fill_keys([5, 4, 3, 2, 1], 0);

foreach ($reviews as $review) {
    $rating_value = function_exists('get_field')
        ? get_field('rating', $review->ID)
        : get_post_meta($review->ID, 'rating', true);
    $review_ratings[$review->ID] = $rating_value;

    if (is_numeric($rating_value) && (float) $rating_value >= 1 && (float) $rating_value <= 5) {
        $rating_counts[(int) round((float) $rating_value)]++;
        $rating_count++;
        $rating_total += (float) $rating_value;
    }
}

$average_rating     = $rating_count > 0 ? round($rating_total / $rating_count, 1) : null;
$rating_percentages = [];
foreach ($rating_counts as $star => $count) {
    $rating_percentages[$star] = $rating_count > 0 ? (int) round(($count / $rating_count) * 100) : 0;
}

$rating_label = 'Customer rating';
if ($average_rating !== null) {
    if ((float) $average_rating >= 4.5) {
        $rating_label = 'Excellent';
    } elseif ((float) $average_rating >= 4.0) {
        $rating_label = 'Great';
    } elseif ((float) $average_rating >= 3.0) {
        $rating_label = 'Average';
    } else {
        $rating_label = 'Poor';
    }
}

$heading_tpl = function_exists('waklert_get_product_presentation_option')
    ? waklert_get_product_presentation_option('product_reviews_heading')
    : '';
$section_heading = $heading_tpl !== '' ? str_replace('{product}', $product_name, $heading_tpl) : '';
?>

<section id="product-reviews" class="kmg-section scroll-mt-24 border-t border-border bg-primary-softer" data-testid="section-reviews">
    <div class="kmg-container">
        <?php if ($section_heading !== '') : ?>
            <header class="kmg-head kmg-head-center">
                <h2 class="kmg-h2"><?php echo esc_html($section_heading); ?></h2>
            </header>
        <?php endif; ?>

        <?php if ($review_count > 0 && $rating_count > 0 && $average_rating !== null) : ?>
            <div class="kmg-card mb-10 flex flex-col gap-8 md:flex-row md:items-center md:gap-14">
                <div class="flex shrink-0 flex-col justify-center">
                    <p class="text-[15px] font-semibold text-muted-foreground"><?php esc_html_e('Customer Rating', 'kamagramate'); ?></p>
                    <p class="mt-2 font-heading text-[3.5rem] font-bold leading-none text-ink"><?php echo esc_html(number_format((float) $average_rating, 1)); ?></p>
                    <div class="mt-3">
                        <?php echo kmg_rating_stars((float) $average_rating, 'h-5 w-5'); ?>
                    </div>
                    <p class="mt-2 font-heading text-lg font-bold text-ink"><?php echo esc_html($rating_label); ?></p>
                    <p class="mt-0.5 text-[15px] text-muted-foreground">
                        <?php echo esc_html(sprintf(_n('Based on %s customer review', 'Based on %s customer reviews', $review_count, 'kamagramate'), number_format_i18n($review_count))); ?>
                    </p>
                </div>

                <div class="flex w-full max-w-xl flex-1 flex-col justify-center gap-3">
                    <?php foreach ([5, 4, 3, 2, 1] as $star) : ?>
                        <div class="flex items-center gap-4 text-[15px] font-semibold text-muted-foreground">
                            <span class="w-14 whitespace-nowrap text-ink"><?php echo esc_html($star); ?> star</span>
                            <span class="h-3 flex-1 overflow-hidden rounded-full bg-primary-soft">
                                <span class="block h-full rounded-full bg-primary" style="width: <?php echo esc_attr((string) $rating_percentages[$star]); ?>%"></span>
                            </span>
                            <span class="w-11 text-right"><?php echo esc_html((string) $rating_percentages[$star]); ?>%</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($reviews) : ?>
            <div class="mb-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3" aria-label="<?php esc_attr_e('Customer reviews', 'kamagramate'); ?>">
                <?php foreach ($reviews as $index => $review) :
                    $post_id       = $review->ID;
                    $title         = get_the_title($post_id);
                    $body          = trim(wp_strip_all_tags((string) get_post_field('post_content', $post_id)));
                    $reviewer      = function_exists('get_field') ? trim((string) get_field('name', $post_id)) : '';
                    $reviewer      = $reviewer !== '' ? $reviewer : 'Verified Customer';
                    $reviewer_meta = function_exists('get_field') ? trim((string) get_field('reviewer_meta', $post_id)) : '';
                    $rating_value  = $review_ratings[$post_id] ?? 5;
                    $clean_name    = preg_split('/\s*(?:\x{2014}|\x{2013}|-|,|\|)\s*/u', $reviewer) ?: [$reviewer];
                    $name_parts    = preg_split('/\s+/', trim((string) ($clean_name[0] ?? $reviewer))) ?: [];
                    $first_initial = !empty($name_parts[0])
                        ? (function_exists('mb_substr') ? mb_substr($name_parts[0], 0, 1) : substr($name_parts[0], 0, 1))
                        : 'C';
                    $last_name     = count($name_parts) > 1 ? end($name_parts) : '';
                    $last_initial  = $last_name !== ''
                        ? (function_exists('mb_substr') ? mb_substr($last_name, 0, 1) : substr($last_name, 0, 1))
                        : '';
                    $initials      = strtoupper($first_initial . $last_initial);
                    $badge_label   = $reviewer_meta !== '' ? $reviewer_meta : 'Verified Buyer';
                    $review_date   = get_the_date('j F Y', $post_id);
                    $review_iso    = get_the_date('c', $post_id);
                    ?>
                    <article class="kmg-card flex flex-col" data-testid="review-<?php echo esc_attr((string) $index); ?>">
                        <div class="flex items-center justify-between gap-3">
                            <?php echo kmg_rating_stars(is_numeric($rating_value) ? (float) $rating_value : 5.0, 'h-4 w-4'); ?>
                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-success-soft px-2.5 py-1 text-[13px] font-semibold text-success">
                                <?php echo kmg_glyph('check', 'h-3.5 w-3.5'); ?>
                                <?php echo esc_html($badge_label); ?>
                            </span>
                        </div>

                        <h3 class="mt-5 font-heading text-xl font-bold leading-snug text-ink"><?php echo esc_html($title); ?></h3>
                        <?php if ($body !== '') : ?>
                            <blockquote class="mt-3 flex-1 text-[17px] leading-relaxed text-muted-foreground"><?php echo esc_html($body); ?></blockquote>
                        <?php endif; ?>

                        <div class="mt-6 flex items-center gap-3 border-t border-border pt-5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-soft font-heading text-[14px] font-bold uppercase text-primary" aria-hidden="true"><?php echo esc_html($initials); ?></span>
                            <span class="min-w-0">
                                <span class="block truncate text-[15px] font-semibold text-ink"><?php echo esc_html($reviewer); ?></span>
                                <?php if ($review_date !== '') : ?>
                                    <time datetime="<?php echo esc_attr($review_iso); ?>" class="block text-[14px] text-muted-foreground"><?php echo esc_html($review_date); ?></time>
                                <?php endif; ?>
                            </span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="kmg-card mx-auto mb-10 max-w-3xl text-center">
                <p class="text-[18px] text-muted-foreground">
                    <?php echo esc_html(sprintf('No reviews yet for %s. Be the first to share your experience below.', $product_name)); ?>
                </p>
            </div>
        <?php endif; ?>

        <div class="kmg-card mx-auto max-w-3xl">
            <div class="mb-6 flex items-center gap-3 border-b border-border pb-5">
                <span class="kmg-icon !h-11 !w-11 !rounded-xl" aria-hidden="true">
                    <?php echo kmg_glyph('chat', 'h-5 w-5'); ?>
                </span>
                <h3 class="font-heading text-2xl font-bold text-ink">
                    <?php echo esc_html(sprintf('Write a Review for %s', $product_name)); ?>
                </h3>
            </div>

            <form id="waklert-product-review-form" class="space-y-5" data-endpoint="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
                <input type="hidden" name="action" value="waklert_submit_product_review">
                <input type="hidden" name="product_id" value="<?php echo esc_attr((string) $product_id); ?>">
                <input type="hidden" name="rating" value="0" required>
                <?php wp_nonce_field('waklert_submit_product_review', 'review_nonce'); ?>

                <div>
                    <span class="mb-2 block text-[14px] font-semibold text-ink"><?php esc_html_e('Your Rating', 'kamagramate'); ?></span>
                    <div class="flex items-center gap-1" role="group" aria-label="<?php esc_attr_e('Choose a rating', 'kamagramate'); ?>">
                        <?php for ($star = 1; $star <= 5; $star++) : ?>
                            <button type="button" class="waklert-review-star text-input transition-colors hover:text-accent" data-rating="<?php echo esc_attr((string) $star); ?>" aria-label="<?php echo esc_attr($star . ($star === 1 ? ' star' : ' stars')); ?>" aria-pressed="false">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 3.5 2.6 5.3 5.9.8-4.3 4.1 1 5.8L12 16.8l-5.2 2.7 1-5.8-4.3-4.1 5.9-.8L12 3.5Z"/></svg>
                            </button>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <label class="block text-[14px] font-semibold text-ink">
                        <?php esc_html_e('Name', 'kamagramate'); ?>
                        <input type="text" name="reviewer_name" required autocomplete="name" placeholder="Your name" class="mt-1.5 w-full rounded-xl border border-input bg-white px-4 py-3 text-[16px] font-normal text-ink placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </label>
                    <label class="block text-[14px] font-semibold text-ink">
                        <?php esc_html_e('Email', 'kamagramate'); ?>
                        <input type="email" name="reviewer_email" required autocomplete="email" placeholder="you@example.com" class="mt-1.5 w-full rounded-xl border border-input bg-white px-4 py-3 text-[16px] font-normal text-ink placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </label>
                    <label class="block text-[14px] font-semibold text-ink">
                        <?php esc_html_e('Review Title', 'kamagramate'); ?>
                        <input type="text" name="review_title" required placeholder="Summarize your review" class="mt-1.5 w-full rounded-xl border border-input bg-white px-4 py-3 text-[16px] font-normal text-ink placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </label>
                </div>

                <label class="block text-[14px] font-semibold text-ink">
                    <?php esc_html_e('Your Review', 'kamagramate'); ?>
                    <textarea name="review_content" required rows="4" placeholder="Share your experience with this product..." class="mt-1.5 w-full resize-y rounded-xl border border-input bg-white px-4 py-3 text-[16px] font-normal text-ink placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"></textarea>
                </label>

                <div class="flex flex-col items-start justify-between gap-4 pt-2 sm:flex-row sm:items-center">
                    <p class="text-[14px] text-muted-foreground"><?php esc_html_e('All fields are required. Reviews are moderated before publishing.', 'kamagramate'); ?></p>
                    <button type="submit" class="kmg-btn kmg-btn-primary w-full shrink-0 sm:w-auto">
                        <?php echo kmg_glyph('send', 'h-4 w-4'); ?>
                        <?php esc_html_e('Submit Review', 'kamagramate'); ?>
                    </button>
                </div>

                <div id="waklert-review-form-message" class="hidden rounded-xl p-4 text-[15px] font-semibold" role="status" aria-live="polite"></div>
            </form>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const section = document.getElementById('product-reviews');
    if (!section) return;

    function scrollToReviews(updateHash) {
        const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        section.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
        if (updateHash && history.replaceState) {
            history.replaceState(null, '', window.location.pathname + window.location.search + '#product-reviews');
        }
    }

    document.addEventListener('click', function (event) {
        const link = event.target.closest ? event.target.closest('a[href="#product-reviews"]') : null;
        if (!link) return;
        event.preventDefault();
        scrollToReviews(true);
    });

    if (window.location.hash === '#product-reviews') {
        setTimeout(function () { scrollToReviews(false); }, 180);
    }

    const form = section.querySelector('#waklert-product-review-form');
    if (!form) return;

    const ratingInput = form.querySelector('[name="rating"]');
    const stars = Array.from(form.querySelectorAll('.waklert-review-star'));
    const message = form.querySelector('#waklert-review-form-message');

    function setRating(value) {
        ratingInput.value = value;
        stars.forEach(function (star) {
            const isActive = Number(star.dataset.rating) <= Number(value);
            star.classList.toggle('text-accent', isActive);
            star.classList.toggle('text-input', !isActive);
            star.setAttribute('aria-pressed', isActive && Number(star.dataset.rating) === Number(value) ? 'true' : 'false');
        });
    }

    stars.forEach(function (star) {
        star.addEventListener('click', function () {
            setRating(star.dataset.rating);
        });
        star.addEventListener('mouseenter', function () {
            stars.forEach(function (item) {
                item.classList.toggle('text-accent', Number(item.dataset.rating) <= Number(star.dataset.rating));
            });
        });
        star.addEventListener('mouseleave', function () {
            setRating(ratingInput.value);
        });
    });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        message.classList.add('hidden');

        if (!Number(ratingInput.value)) {
            message.textContent = 'Please select a star rating.';
            message.className = 'rounded-xl bg-destructive-soft p-4 text-[15px] font-semibold text-destructive';
            return;
        }

        const submitButton = form.querySelector('button[type="submit"]');
        const originalButton = submitButton.innerHTML;
        submitButton.disabled = true;
        submitButton.textContent = 'Submitting...';

        try {
            const response = await fetch(form.dataset.endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                body: new FormData(form),
            });
            const result = await response.json();
            const success = Boolean(result.success);
            message.textContent = success
                ? result.data.message
                : (result.data?.message || 'Your review could not be submitted. Please try again.');
            message.className = success
                ? 'rounded-xl bg-success-soft p-4 text-[15px] font-semibold text-success'
                : 'rounded-xl bg-destructive-soft p-4 text-[15px] font-semibold text-destructive';

            if (success) {
                form.reset();
                setRating(0);
            }
        } catch (error) {
            message.textContent = 'A network error occurred. Please try again.';
            message.className = 'rounded-xl bg-destructive-soft p-4 text-[15px] font-semibold text-destructive';
        } finally {
            submitButton.innerHTML = originalButton;
            submitButton.disabled = false;
        }
    });
});
</script>
