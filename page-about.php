<?php
/**
 * Template Name: About Us
 * Renders editable ACF Page Modules only; blank fields/modules stay hidden.
 */

get_header();
?>
<main id="main">
    <?php
    if (have_rows('modules')) {
        while (have_rows('modules')) {
            the_row();
            $layout = get_row_layout();
            if (!kmg_should_render_module($layout)) {
                continue;
            }
            get_template_part('modules/content', $layout);
        }
    } elseif (trim(wp_strip_all_tags((string) get_the_content())) !== '') {
        ?>
        <section class="kmg-section">
            <div class="kmg-container-narrow prose max-w-none">
                <?php the_content(); ?>
            </div>
        </section>
        <?php
    }
    ?>
</main>
<?php
get_footer();
