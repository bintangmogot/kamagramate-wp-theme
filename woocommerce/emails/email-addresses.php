<?php
/**
 * Kamagra Mate Branded Email Addresses
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$text_align = is_rtl() ? 'right' : 'left';
$address    = $order->get_formatted_billing_address();
$shipping   = $order->get_formatted_shipping_address();
$show_ship  = !wc_ship_to_billing_address_only() && $order->needs_shipping_address() && $shipping;
?>
<table id="addresses" cellspacing="0" cellpadding="0" style="width:100%;vertical-align:top;margin-top:24px;margin-bottom:24px;padding:0;" border="0" role="presentation">
    <tr>
        <td style="text-align:<?php echo esc_attr($text_align); ?>;border:0;padding:0 <?php echo $show_ship ? '10px 0 0' : '0'; ?>;" valign="top" width="<?php echo $show_ship ? '50%' : '100%'; ?>">
            <h2 style="color:#22124f;font-size:16px;font-weight:700;margin:0 0 10px;text-transform:uppercase;letter-spacing:0.04em;"><?php esc_html_e('Billing address', 'woocommerce'); ?></h2>
            <address class="address" style="padding:14px 16px;color:#2a2340;border:1px solid #e9e4f3;border-radius:12px;background-color:#faf8ff;font-style:normal;line-height:1.6;font-size:14px;">
                <?php echo wp_kses_post($address ? $address : esc_html__('N/A', 'woocommerce')); ?>
                <?php if ($order->get_billing_phone()) : ?>
                    <br /><?php echo wc_make_phone_clickable($order->get_billing_phone()); ?>
                <?php endif; ?>
                <?php if ($order->get_billing_email()) : ?>
                    <br /><?php echo esc_html($order->get_billing_email()); ?>
                <?php endif; ?>
            </address>
        </td>
        <?php if ($show_ship) : ?>
            <td style="text-align:<?php echo esc_attr($text_align); ?>;border:0;padding:0 0 0 10px;" valign="top" width="50%">
                <h2 style="color:#22124f;font-size:16px;font-weight:700;margin:0 0 10px;text-transform:uppercase;letter-spacing:0.04em;"><?php esc_html_e('Shipping address', 'woocommerce'); ?></h2>
                <address class="address" style="padding:14px 16px;color:#2a2340;border:1px solid #e9e4f3;border-radius:12px;background-color:#faf8ff;font-style:normal;line-height:1.6;font-size:14px;">
                    <?php echo wp_kses_post($shipping); ?>
                    <?php if ($order->get_shipping_phone()) : ?>
                        <br /><?php echo wc_make_phone_clickable($order->get_shipping_phone()); ?>
                    <?php endif; ?>
                </address>
            </td>
        <?php endif; ?>
    </tr>
</table>
