<?php
/**
 * Admin New Order Email
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

defined('ABSPATH') || exit;

$order_num = $order->get_order_number();
$customer  = trim((string) $order->get_formatted_billing_full_name()) ?: 'Customer';
$method    = method_exists($order, 'get_payment_method_title') ? trim((string) $order->get_payment_method_title()) : '';

$GLOBALS['kmg_email_banner'] = [
    'title'    => 'New Order Received',
    'subtitle' => $method !== '' ? ($customer . ' | ' . $method) : $customer,
    'meta'     => 'Order #' . $order_num,
    'tone'     => 'purple',
];

do_action('woocommerce_email_header', $email_heading, $email);
?>

<p style="margin:0 0 22px;font-size:15px;line-height:1.6;color:#2a2340;">
    You have received a new order from <strong><?php echo esc_html($customer); ?></strong> for <strong><?php echo wp_kses_post($order->get_formatted_order_total()); ?></strong>. Full details are below.
</p>

<?php
do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email);

if ($additional_content) {
    echo wp_kses_post(wpautop(wptexturize($additional_content)));
}

do_action('woocommerce_email_footer', $email);
