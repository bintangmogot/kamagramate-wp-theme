<?php
/**
 * Kamagra Mate Order Details Item Row
 *
 * @package WooCommerce\Templates
 * @version 5.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!apply_filters('woocommerce_order_item_visible', true, $item)) {
    return;
}
?>
<tr class="<?php echo esc_attr(apply_filters('woocommerce_order_item_class', 'woocommerce-table__line-item order_item', $item, $order)); ?>">
    <td class="woocommerce-table__product-name product-name py-4 pr-4 align-top">
        <?php
        $is_visible        = $product && $product->is_visible();
        $product_permalink = apply_filters('woocommerce_order_item_permalink', $is_visible ? $product->get_permalink($item) : '', $item, $order);

        echo '<span class="font-semibold text-ink">' . wp_kses_post(apply_filters('woocommerce_order_item_name', $product_permalink ? sprintf('<a href="%s" class="text-ink hover:text-primary transition-colors">%s</a>', esc_url($product_permalink), $item->get_name()) : $item->get_name(), $item, $is_visible)) . '</span>';

        $qty          = $item->get_quantity();
        $refunded_qty = $order->get_qty_refunded_for_item($item_id);
        $qty_display  = $refunded_qty ? '<del>' . esc_html($qty) . '</del> <ins>' . esc_html($qty - ($refunded_qty * -1)) . '</ins>' : esc_html($qty);

        echo wp_kses_post(apply_filters('woocommerce_order_item_quantity_html', ' <strong class="product-quantity inline-block ml-1 rounded-full bg-primary-soft px-2 py-0.5 text-xs font-bold text-primary">&times;&nbsp;' . $qty_display . '</strong>', $item));

        do_action('woocommerce_order_item_meta_start', $item_id, $item, $order, false);
        wc_display_item_meta($item);
        do_action('woocommerce_order_item_meta_end', $item_id, $item, $order, false);
        ?>
    </td>
    <td class="woocommerce-table__product-total product-total py-4 pl-4 text-right align-top font-bold text-ink whitespace-nowrap">
        <?php echo wp_kses_post($order->get_formatted_line_subtotal($item)); ?>
    </td>
</tr>

<?php if ($show_purchase_note && $purchase_note) : ?>
<tr class="woocommerce-table__product-purchase-note product-purchase-note">
    <td colspan="2" class="pb-4 text-sm text-muted-foreground"><?php echo wp_kses_post(wpautop(do_shortcode($purchase_note))); ?></td>
</tr>
<?php endif; ?>
