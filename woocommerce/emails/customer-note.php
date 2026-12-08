<?php
/**
 * Customer Note Email (Tracking Numbers & Order Updates)
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_email_header', $email_heading, $email);

$first_name = trim((string) $order->get_billing_first_name()) ?: 'there';
$order_num  = $order->get_order_number();
$intro      = function_exists('kmg_option_text')
    ? trim(strtr(kmg_option_text('email_note_intro'), [
        '{first_name}' => $first_name,
        '{order}'      => $order_num,
    ]))
    : '';
?>

<table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="background-color:#ffffff;border:1px solid #e9e4f3;border-radius:16px;margin:0 0 24px;">
    <tr>
        <td style="padding:20px 22px;">
            <span style="display:inline-block;padding:4px 10px;border-radius:999px;background-color:#f3eefe;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#6b2bd9;">Order Update</span>
            <?php if ($intro !== '') : ?>
                <p style="margin:12px 0 12px;font-size:15px;line-height:1.6;color:#2a2340;"><?php echo esc_html($intro); ?></p>
            <?php endif; ?>
            <?php if (!empty($customer_note)) : ?>
                <div style="background-color:#faf8ff;border:1px solid #e9e4f3;border-radius:12px;padding:16px 18px;font-size:15px;line-height:1.65;color:#22124f;">
                    <?php echo wp_kses_post(wpautop(wptexturize(make_clickable($customer_note)))); ?>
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
