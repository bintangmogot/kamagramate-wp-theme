<?php
/**
 * Kamagra Mate Order Details Template (Thank-You & My Account Order View)
 *
 * @package WooCommerce\Templates
 * @version 9.8.0
 */

defined('ABSPATH') || exit;

$order = wc_get_order($order_id);
if (!$order) {
    return;
}

$order_items           = $order->get_items(apply_filters('woocommerce_purchase_order_item_types', 'line_item'));
$show_purchase_note    = $order->has_status(apply_filters('woocommerce_purchase_note_order_statuses', ['completed', 'processing']));
$show_customer_details = is_user_logged_in() && $order->get_user_id() === get_current_user_id();
$downloads             = $order->get_downloadable_items();
$show_downloads        = $order->has_downloadable_item() && $order->is_download_permitted();

if ($show_downloads) {
    wc_get_template('order/order-downloads.php', ['downloads' => $downloads, 'show_title' => true]);
}
?>
<section class="woocommerce-order-details rounded-3xl border border-border bg-white p-6 shadow-xs sm:p-8">
    <?php do_action('woocommerce_order_details_before_order_table', $order); ?>

    <h2 class="woocommerce-order-details__title font-heading text-xl font-bold text-ink pb-4 mb-4 border-b border-border">
        <?php esc_html_e('Order details', 'woocommerce'); ?>
    </h2>

    <table class="woocommerce-table woocommerce-table--order-details shop_table order_details w-full border-collapse">
        <thead>
            <tr class="border-b border-border text-left text-xs font-bold uppercase tracking-wider text-muted-foreground">
                <th class="woocommerce-table__product-name product-name pb-3"><?php esc_html_e('Product', 'woocommerce'); ?></th>
                <th class="woocommerce-table__product-table product-total pb-3 text-right"><?php esc_html_e('Total', 'woocommerce'); ?></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border/70">
            <?php
            do_action('woocommerce_order_details_before_order_table_items', $order);

            foreach ($order_items as $item_id => $item) {
                $product = $item->get_product();
                wc_get_template('order/order-details-item.php', [
                    'order'              => $order,
                    'item_id'            => $item_id,
                    'item'               => $item,
                    'show_purchase_note' => $show_purchase_note,
                    'purchase_note'      => $product ? $product->get_purchase_note() : '',
                    'product'            => $product,
                ]);
            }

            do_action('woocommerce_order_details_after_order_table_items', $order);
            ?>
        </tbody>
        <tfoot class="border-t border-border">
            <?php foreach ($order->get_order_item_totals() as $key => $total) :
                $is_total_row = ($key === 'order_total');
                ?>
                <tr class="<?php echo $is_total_row ? 'bg-primary-softer' : ''; ?>">
                    <th scope="row" class="py-3 pr-4 text-left text-sm <?php echo $is_total_row ? 'font-bold text-ink pl-3 rounded-l-xl' : 'font-semibold text-muted-foreground'; ?>">
                        <?php echo esc_html($total['label']); ?>
                    </th>
                    <td class="py-3 pl-4 text-right text-sm <?php echo $is_total_row ? 'font-bold text-primary text-base pr-3 rounded-r-xl' : 'font-semibold text-ink'; ?>">
                        <?php echo wp_kses_post($total['value']); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($order->get_customer_note()) : ?>
                <tr>
                    <th class="py-3 pr-4 text-left text-sm font-semibold text-muted-foreground"><?php esc_html_e('Note:', 'woocommerce'); ?></th>
                    <td class="py-3 pl-4 text-right text-sm text-ink"><?php echo wp_kses(nl2br(wptexturize($order->get_customer_note())), ['br' => []]); ?></td>
                </tr>
            <?php endif; ?>
        </tfoot>
    </table>

    <?php do_action('woocommerce_order_details_after_order_table', $order); ?>
</section>

<?php
do_action('woocommerce_after_order_details', $order);

if ($show_customer_details) {
    wc_get_template('order/order-details-customer.php', ['order' => $order]);
}
