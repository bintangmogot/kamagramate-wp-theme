<?php
/**
 * Admin Cancelled Order Email
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

defined('ABSPATH') || exit;

$order_num = $order->get_order_number();
$customer  = trim((string) $order->get_formatted_billing_full_name()) ?: 'Customer';

$GLOBALS['kmg_email_banner'] = [
    'title'    => 'Order Cancelled',
    'subtitle' => 'Customer: ' . $customer,
    'meta'     => 'Order #' . $order_num,
    'tone'     => 'red',
];

do_action('woocommerce_email_header', $email_heading, $email);
?>

<p style="margin:0 0 22px;font-size:15px;line-height:1.6;color:#2a2340;">
    Notification to let you know that order <strong>#<?php echo esc_html($order_num); ?></strong> belonging to <strong><?php echo esc_html($customer); ?></strong> has been cancelled.
</p>

<?php
do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email);

if ($additional_content) {
    echo wp_kses_post(wpautop(wptexturize($additional_content)));
}

do_action('woocommerce_email_footer', $email);
