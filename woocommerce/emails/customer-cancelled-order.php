<?php
/**
 * Customer Cancelled Order Email
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

defined('ABSPATH') || exit;

$first_name = trim((string) $order->get_billing_first_name()) ?: 'there';
$order_num  = $order->get_order_number();
$shop_url   = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');

$GLOBALS['kmg_email_banner'] = [
    'title'    => 'Order Cancelled',
    'subtitle' => 'No payment will be taken for this cancelled order.',
    'meta'     => 'Order #' . $order_num,
    'tone'     => 'red',
];

do_action('woocommerce_email_header', $email_heading, $email);

$intro = function_exists('kmg_option_text')
    ? trim(strtr(kmg_option_text('email_cancelled_intro'), [
        '{first_name}' => $first_name,
        '{order}'      => $order_num,
    ]))
    : '';
?>

<?php if ($intro !== '') : ?>
    <p style="margin:0 0 18px;font-size:15px;line-height:1.6;color:#2a2340;"><?php echo esc_html($intro); ?></p>
<?php endif; ?>

<p style="margin:0 0 24px;">
    <a href="<?php echo esc_url($shop_url); ?>" style="display:inline-block;padding:11px 22px;border-radius:8px;background-color:#22124f;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;">Return to Store</a>
</p>

<?php
do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email);

if ($additional_content) {
    echo wp_kses_post(wpautop(wptexturize($additional_content)));
}

do_action('woocommerce_email_footer', $email);
