<?php
/**
 * Module: comparison
 * Fields: tag, heading, description, column labels (col_feature_label,
 * col_1_label, col_1_badge, col_2_label, col_3_label), footnote,
 * rows (feature, modafinil, coffee, energy). Far-left Feature column is highlighted in primary purple.
 */

$rows = [];
if (have_rows('rows')) {
    while (have_rows('rows')) {
        the_row();
        $feature = trim((string) get_sub_field('feature'));
        if ($feature !== '') {
            $rows[] = [$feature, (string) get_sub_field('modafinil'), (string) get_sub_field('coffee'), (string) get_sub_field('energy')];
        }
    }
}
if (!$rows) {
    return;
}

$labels = [
    trim((string) get_sub_field('col_feature_label')),
    trim((string) get_sub_field('col_1_label')),
    trim((string) get_sub_field('col_2_label')),
    trim((string) get_sub_field('col_3_label')),
];
$badge    = trim((string) get_sub_field('col_1_badge'));
$footnote = trim((string) get_sub_field('footnote'));
$has_col  = [
    true,
    $labels[1] !== '' || (bool) array_filter(array_column($rows, 1)),
    $labels[2] !== '' || (bool) array_filter(array_column($rows, 2)),
    $labels[3] !== '' || (bool) array_filter(array_column($rows, 3)),
];
$data_cols = array_values(array_filter([1, 2, 3], static function ($c) use ($has_col) {
    return !empty($has_col[$c]);
}));
$show_thead = $labels[0] !== '' || $badge !== '' || (bool) array_filter(array_map(static function ($c) use ($labels) {
    return $labels[$c] ?? '';
}, $data_cols));
?>
<section class="kmg-section" data-testid="comparison">
    <div class="kmg-container">
        <?php kmg_section_head([
            'eyebrow' => get_sub_field('tag'),
            'title'   => get_sub_field('heading'),
            'lead'    => get_sub_field('description'),
        ]); ?>

        <div class="overflow-hidden rounded-3xl border border-border bg-white shadow-[0_14px_32px_-24px_rgba(34,18,79,0.28)]">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] border-separate border-spacing-0 text-left">
                    <?php if ($show_thead) : ?>
                        <thead>
                            <tr>
                                <th scope="col" class="w-[26%] bg-primary px-6 py-6 text-left align-bottom font-heading text-lg font-bold tracking-wide text-white">
                                    <?php echo esc_html($labels[0]); ?>
                                </th>
                                <?php foreach ($data_cols as $c) : ?>
                                    <th scope="col" class="border-l border-border bg-primary-softer px-6 py-6 text-center align-bottom font-heading text-lg font-bold text-ink">
                                        <?php if ($c === 1 && $badge !== '') : ?>
                                            <span class="mb-2 inline-flex rounded-full bg-primary-soft px-3 py-0.5 text-[12px] font-semibold uppercase tracking-[0.12em] text-primary"><?php echo esc_html($badge); ?></span>
                                        <?php endif; ?>
                                        <span class="block leading-snug text-ink"><?php echo esc_html($labels[$c]); ?></span>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                    <?php endif; ?>
                    <tbody class="text-[16px]">
                        <?php foreach ($rows as $i => $row) : $even = ($i % 2) === 1; ?>
                            <tr class="<?php echo $even ? 'bg-primary-softer/55' : 'bg-white'; ?>">
                                <th scope="row" class="border-t border-white/15 bg-primary px-6 py-5 text-left font-heading text-[17px] font-bold text-white">
                                    <?php echo esc_html($row[0]); ?>
                                </th>
                                <?php foreach ($data_cols as $c) : ?>
                                    <td class="border-l border-t border-border px-6 py-5 text-center leading-relaxed <?php echo $c === 1 ? 'font-semibold text-ink' : 'text-muted-foreground'; ?>">
                                        <?php echo esc_html($row[$c]); ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($footnote !== '') : ?>
            <p class="mx-auto mt-10 max-w-2xl text-center text-[15px] text-muted-foreground"><?php echo esc_html($footnote); ?></p>
        <?php endif; ?>
    </div>
</section>
