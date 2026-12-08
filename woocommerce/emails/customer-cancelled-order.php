<?php
/**
 * Customer Cancelled Order Email
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_email_header', $email_heading, $email);

$first_name = trim((string) $order->get_billing_first_name()) ?: 'there';
$order_num  = $order->get_order_number();
$intro      = function_exists('kmg_option_text')
    ? trim(strtr(kmg_option_text('email_cancelled_intro'), [
        '{first_name}' => $first_name,
        '{order}'      => $order_num,
    ]))
    : '';
$shop_url   = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
?>

<table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="background-color:#ffffff;border:1px solid #e9e4f3;border-radius:16px;margin:0 0 24px;">
    <tr>
        <td style="padding:20px 22px;">
            <span style="display:inline-block;padding:4px 10px;border-radius:999px;background-color:#fef2f2;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#b91c1c;">Order Cancelled</span>
            <?php if ($intro !== '') : ?>
                <p style="margin:12px 0 0;font-size:15px;line-height:1.6;color:#2a2340;"><?php echo esc_html($intro); ?></p>
            <?php endif; ?>
            <div style="margin-top:16px;">
                <a href="<?php echo esc_url($shop_url); ?>" style="display:inline-block;padding:10px 18px;border-radius:10px;background-color:#22124f;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;">Return to Store</a>
            </div>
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
