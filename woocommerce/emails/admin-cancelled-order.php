<?php
/**
 * Admin Cancelled Order Email
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_email_header', $email_heading, $email);

$order_num = $order->get_order_number();
$customer  = trim((string) $order->get_formatted_billing_full_name()) ?: 'Customer';
?>

<table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="background-color:#ffffff;border:1px solid #e9e4f3;border-radius:16px;margin:0 0 24px;">
    <tr>
        <td style="padding:22px 24px;">
            <?php echo function_exists('kmg_email_status_header') ? kmg_email_status_header('Order Cancelled', 'crimson', (string) $order_num) : ''; ?>
            <p style="margin:0;font-size:15px;line-height:1.6;color:#2a2340;">
                Notification to let you know that order <strong>#<?php echo esc_html($order_num); ?></strong> belonging to <strong><?php echo esc_html($customer); ?></strong> has been cancelled.
            </p>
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
