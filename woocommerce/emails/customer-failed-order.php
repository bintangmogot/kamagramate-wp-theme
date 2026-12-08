<?php
/**
 * Customer Failed Order Email
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_email_header', $email_heading, $email);

$first_name = trim((string) $order->get_billing_first_name()) ?: 'there';
$order_num  = $order->get_order_number();
$intro      = function_exists('kmg_option_text')
    ? trim(strtr(kmg_option_text('email_failed_intro'), [
        '{first_name}' => $first_name,
        '{order}'      => $order_num,
    ]))
    : '';
$pay_url    = method_exists($order, 'get_checkout_payment_url') ? $order->get_checkout_payment_url() : home_url('/checkout/');
?>

<table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="background-color:#ffffff;border:1px solid #e9e4f3;border-radius:16px;margin:0 0 24px;">
    <tr>
        <td style="padding:22px 24px;">
            <?php echo function_exists('kmg_email_status_header') ? kmg_email_status_header('Payment Failed', 'crimson', (string) $order_num) : ''; ?>
            <?php if ($intro !== '') : ?>
                <p style="margin:0;font-size:15px;line-height:1.6;color:#2a2340;"><?php echo esc_html($intro); ?></p>
            <?php endif; ?>
            <?php if ($pay_url) : ?>
                <div style="margin-top:16px;">
                    <a href="<?php echo esc_url($pay_url); ?>" style="display:inline-block;padding:10px 18px;border-radius:10px;background-color:#6b2bd9;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;">Retry Payment</a>
                </div>
            <?php endif; ?>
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
