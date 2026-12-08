<?php
/**
 * Admin New Order Email
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_email_header', $email_heading, $email);

$order_num = $order->get_order_number();
$customer  = trim((string) $order->get_formatted_billing_full_name()) ?: 'Customer';
$method    = method_exists($order, 'get_payment_method_title') ? trim((string) $order->get_payment_method_title()) : '';
?>

<table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="background-color:#ffffff;border:1px solid #e9e4f3;border-radius:16px;margin:0 0 24px;">
    <tr>
        <td style="padding:20px 22px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation">
                <tr>
                    <td style="padding:0;vertical-align:top;">
                        <span style="display:inline-block;padding:4px 10px;border-radius:999px;background-color:#f3eefe;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#6b2bd9;">New Order</span>
                        <strong style="display:block;margin-top:8px;font-size:19px;color:#22124f;"><?php echo esc_html($customer); ?></strong>
                        <?php if ($method !== '') : ?>
                            <span style="display:block;margin-top:3px;font-size:14px;color:#6b6580;">Order #<?php echo esc_html($order_num); ?> &middot; <?php echo esc_html($method); ?></span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:0 0 0 12px;text-align:right;vertical-align:top;">
                        <div style="display:inline-block;background-color:#faf8ff;border:1px solid #e9e4f3;border-radius:12px;padding:10px 16px;text-align:right;">
                            <span style="display:block;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:#6b6580;">Order Total</span>
                            <strong style="display:block;margin-top:2px;font-size:21px;line-height:1.15;color:#22124f;"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></strong>
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<?php
do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email);

if ($additional_content) {
    echo wp_kses_post(wpautop(wptexturize($additional_content)));
}

do_action('woocommerce_email_footer', $email);
