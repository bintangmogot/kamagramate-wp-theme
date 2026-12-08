<?php
/**
 * Module: City Header (SEO Pages)
 * Every visible text element comes from ACF; blank fields are hidden.
 */

$eyebrow = trim((string) get_sub_field('eyebrow'));
$heading = trim((string) get_sub_field('heading'));
$desc    = trim((string) get_sub_field('description'));

if ($eyebrow === '' && $heading === '' && $desc === '') {
    return;
}
?>
<section class="border-b border-border bg-background py-8 text-center md:py-10">
    <div class="container-site max-w-4xl">
        <?php if ($eyebrow !== '') : ?>
            <span class="inline-block rounded-full bg-primary-softer px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-primary">
                <?php echo esc_html($eyebrow); ?>
            </span>
        <?php endif; ?>
        <?php if ($heading !== '') : ?>
            <h1 class="mt-4 font-heading text-4xl font-bold tracking-normal text-ink md:text-5xl">
                <?php echo esc_html($heading); ?>
            </h1>
        <?php endif; ?>
        <?php if ($desc !== '') : ?>
            <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed text-muted-foreground">
                <?php echo esc_html($desc); ?>
            </p>
        <?php endif; ?>
    </div>
</section>
