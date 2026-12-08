<?php
/**
 * Customer Processing Order Email (Payment Confirmed)
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

defined('ABSPATH') || exit;

$first_name = trim((string) $order->get_billing_first_name()) ?: 'there';
$order_num  = $order->get_order_number();

$GLOBALS['kmg_email_banner'] = [
    'title'    => 'Payment Confirmed',
    'subtitle' => 'Your order is now being prepared for express dispatch.',
    'meta'     => 'Order #' . $order_num,
    'tone'     => 'purple',
];

do_action('woocommerce_email_header', $email_heading, $email);

$intro = function_exists('kmg_option_text')
    ? trim(strtr(kmg_option_text('email_processing_intro'), [
        '{first_name}' => $first_name,
        '{order}'      => $order_num,
    ]))
    : '';
?>

<?php if ($intro !== '') : ?>
    <p style="margin:0 0 22px;font-size:15px;line-height:1.6;color:#2a2340;"><?php echo esc_html($intro); ?></p>
<?php endif; ?>

<?php
do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email);

if ($additional_content) {
    echo wp_kses_post(wpautop(wptexturize($additional_content)));
}

do_action('woocommerce_email_footer', $email);
