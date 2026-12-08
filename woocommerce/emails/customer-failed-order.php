<?php
/**
 * Customer Failed Order Email
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

defined('ABSPATH') || exit;

$first_name = trim((string) $order->get_billing_first_name()) ?: 'there';
$order_num  = $order->get_order_number();
$pay_url    = method_exists($order, 'get_checkout_payment_url') ? $order->get_checkout_payment_url() : home_url('/checkout/');

$GLOBALS['kmg_email_banner'] = [
    'title'    => 'Payment Failed',
    'subtitle' => 'Your items have not been dispatched yet. Retry payment below.',
    'meta'     => 'Order #' . $order_num,
    'tone'     => 'red',
];

do_action('woocommerce_email_header', $email_heading, $email);

$intro = function_exists('kmg_option_text')
    ? trim(strtr(kmg_option_text('email_failed_intro'), [
        '{first_name}' => $first_name,
        '{order}'      => $order_num,
    ]))
    : '';
?>

<?php if ($intro !== '') : ?>
    <p style="margin:0 0 18px;font-size:15px;line-height:1.6;color:#2a2340;"><?php echo esc_html($intro); ?></p>
<?php endif; ?>

<?php if ($pay_url) : ?>
    <p style="margin:0 0 24px;">
        <a href="<?php echo esc_url($pay_url); ?>" style="display:inline-block;padding:11px 22px;border-radius:8px;background-color:#6b2bd9;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;">Retry Payment</a>
    </p>
<?php endif; ?>

<?php
do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email);

if ($additional_content) {
    echo wp_kses_post(wpautop(wptexturize($additional_content)));
}

do_action('woocommerce_email_footer', $email);
