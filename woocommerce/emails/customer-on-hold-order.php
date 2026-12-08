<?php
/**
 * Customer On-Hold Order Email (Direct Bank Transfer)
 *
 * All bank details and editable copy come from WP Admin -> Theme Settings -> Checkout & Emails.
 * Any text field cleared in WP Admin stays hidden automatically.
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

defined('ABSPATH') || exit;

$first_name    = trim((string) $order->get_billing_first_name()) ?: 'there';
$order_num     = $order->get_order_number();
$order_total   = html_entity_decode(wp_strip_all_tags($order->get_formatted_order_total()), ENT_QUOTES, 'UTF-8');
$support_email = function_exists('get_field') ? sanitize_email((string) (get_field('contact_email', 'option') ?: get_field('support_email', 'option'))) : '';

$GLOBALS['kmg_email_banner'] = [
    'title'    => 'Awaiting Bank Transfer',
    'subtitle' => 'Your order is reserved. Complete your transfer below for express dispatch.',
    'meta'     => 'Order #' . $order_num,
    'tone'     => 'purple',
];

do_action('woocommerce_email_header', $email_heading, $email);

$em = static function (string $name, array $map = []): string {
    return function_exists('kmg_option_text') ? trim(strtr(kmg_option_text($name), $map)) : '';
};

$intro       = $em('email_on_hold_intro', ['{first_name}' => $first_name, '{order}' => $order_num]);
$instruction = $em('email_on_hold_instruction', ['{total}' => $order_total, '{email}' => $support_email]);
$warning     = $em('email_on_hold_warning', ['{order}' => $order_num]);

$bank       = function_exists('kmg_bank_details') ? kmg_bank_details() : [];
$bacs_bank  = trim((string) ($bank['bank'] ?? ''));
$bacs_name  = trim((string) ($bank['name'] ?? ''));
$bacs_bsb   = trim((string) ($bank['bsb'] ?? ''));
$bacs_acc   = trim((string) ($bank['number'] ?? ''));
$bacs_payid = trim((string) ($bank['payid'] ?? ''));

$lbl_name  = $em('bank_label_account_name') ?: 'Account Name';
$lbl_bsb   = $em('bank_label_bsb') ?: 'BSB Code';
$lbl_acc   = $em('bank_label_account_number') ?: 'Account Number';
$lbl_payid = $em('bank_label_payid') ?: 'PayID';

$has_bank_data = ($bacs_bank !== '' || $bacs_name !== '' || $bacs_bsb !== '' || $bacs_acc !== '' || $bacs_payid !== '');
$amount_label  = $em('bank_card_amount_label') ?: 'Amount Due';
$ref_display   = $em('bank_reference_display', ['{order}' => $order_num]);
?>

<?php if ($intro !== '') : ?>
    <p style="margin:0 0 12px;font-size:15px;line-height:1.6;color:#2a2340;"><?php echo esc_html($intro); ?></p>
<?php endif; ?>

<?php if ($instruction !== '') : ?>
    <p style="margin:0 0 22px;font-size:15px;line-height:1.6;color:#2a2340;"><?php echo esc_html($instruction); ?></p>
<?php endif; ?>

<?php if ($order->get_payment_method() === 'bacs' && ($has_bank_data || $warning !== '')) : ?>
    <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="kmg-bank-card" style="background-color:#ffffff;border:1px solid #e9e4f3;border-radius:12px;margin:0 0 26px;overflow:hidden;">
        <tr>
            <td style="padding:18px 20px 14px;border-bottom:1px solid #f1ecf9;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation">
                    <tr>
                        <td style="padding:0;vertical-align:middle;">
                            <?php if ($bacs_bank !== '') : ?>
                                <strong style="display:block;font-size:18px;line-height:1.25;color:#22124f;"><?php echo esc_html($bacs_bank); ?></strong>
                            <?php endif; ?>
                            <?php if ($bacs_name !== '') : ?>
                                <span style="display:block;margin-top:2px;font-size:13px;color:#6b6580;"><?php echo esc_html($lbl_name); ?>: <strong style="color:#2a2340;"><?php echo esc_html($bacs_name); ?></strong></span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:0 0 0 12px;text-align:right;vertical-align:middle;">
                            <span style="display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#6b6580;"><?php echo esc_html($amount_label); ?></span>
                            <strong style="display:block;margin-top:2px;font-size:22px;line-height:1.15;color:#22124f;"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></strong>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <?php if ($bacs_bsb !== '' || $bacs_acc !== '' || $bacs_payid !== '' || $ref_display !== '' || $warning !== '') : ?>
        <tr>
            <td style="padding:16px 20px 18px;">
                <?php if ($bacs_bsb !== '' || $bacs_acc !== '' || $bacs_payid !== '') : ?>
                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="background-color:#faf8ff;border:1px solid #ece7f6;border-radius:10px;">
                    <?php if ($bacs_bsb !== '' || $bacs_acc !== '') : ?>
                    <tr>
                        <?php if ($bacs_bsb !== '') : ?>
                        <td style="padding:12px 14px;vertical-align:top;width:<?php echo $bacs_acc !== '' ? '46%' : '100%'; ?>;<?php echo $bacs_acc !== '' ? 'border-right:1px solid #ece7f6;' : ''; ?>">
                            <span style="display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#6b6580;"><?php echo esc_html($lbl_bsb); ?></span>
                            <strong style="display:block;margin-top:3px;font-family:'SFMono-Regular',Consolas,'Liberation Mono',Menlo,monospace;font-size:17px;letter-spacing:0.04em;color:#22124f;"><?php echo esc_html($bacs_bsb); ?></strong>
                        </td>
                        <?php endif; ?>
                        <?php if ($bacs_acc !== '') : ?>
                        <td style="padding:12px 14px;vertical-align:top;width:<?php echo $bacs_bsb !== '' ? '54%' : '100%'; ?>;">
                            <span style="display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#6b6580;"><?php echo esc_html($lbl_acc); ?></span>
                            <strong style="display:block;margin-top:3px;font-family:'SFMono-Regular',Consolas,'Liberation Mono',Menlo,monospace;font-size:17px;letter-spacing:0.04em;color:#22124f;"><?php echo esc_html($bacs_acc); ?></strong>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endif; ?>
                    <?php if ($bacs_payid !== '') : ?>
                    <tr>
                        <td colspan="2" style="padding:11px 14px;<?php echo ($bacs_bsb !== '' || $bacs_acc !== '') ? 'border-top:1px solid #ece7f6;' : ''; ?>">
                            <span style="display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#6b6580;"><?php echo esc_html($lbl_payid); ?></span>
                            <strong style="display:block;margin-top:3px;font-family:'SFMono-Regular',Consolas,'Liberation Mono',Menlo,monospace;font-size:16px;color:#22124f;"><?php echo esc_html($bacs_payid); ?></strong>
                        </td>
                    </tr>
                    <?php endif; ?>
                </table>
                <?php endif; ?>

                <?php if ($ref_display !== '') : ?>
                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="margin-top:12px;background-color:#f3eefe;border:1px dashed #c4b5fd;border-radius:8px;">
                    <tr>
                        <td style="padding:10px 14px;font-size:13px;font-weight:600;color:#5420b0;vertical-align:middle;">Transfer Reference</td>
                        <td style="padding:10px 14px;text-align:right;font-family:'SFMono-Regular',Consolas,'Liberation Mono',Menlo,monospace;font-size:15px;font-weight:700;color:#22124f;vertical-align:middle;"><?php echo esc_html($ref_display); ?></td>
                    </tr>
                </table>
                <?php endif; ?>

                <?php if ($warning !== '') : ?>
                <p style="margin:12px 0 0;font-size:13px;line-height:1.5;color:#6b6580;">
                    <strong style="color:#22124f;">Important:</strong> <?php echo esc_html($warning); ?>
                </p>
                <?php endif; ?>
            </td>
        </tr>
        <?php endif; ?>
    </table>
<?php endif; ?>

<?php
do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email);
do_action('woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email);

if ($additional_content) {
    echo wp_kses_post(wpautop(wptexturize($additional_content)));
}

do_action('woocommerce_email_footer', $email);
