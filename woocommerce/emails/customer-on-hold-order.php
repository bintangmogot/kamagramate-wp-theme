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

do_action('woocommerce_email_header', $email_heading, $email);

$first_name    = trim((string) $order->get_billing_first_name()) ?: 'there';
$order_num     = $order->get_order_number();
$order_total   = html_entity_decode(wp_strip_all_tags($order->get_formatted_order_total()), ENT_QUOTES, 'UTF-8');
$support_email = function_exists('get_field') ? sanitize_email((string) (get_field('contact_email', 'option') ?: get_field('support_email', 'option'))) : '';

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

$lbl_bank  = $em('bank_label_bank') ?: 'Bank';
$lbl_name  = $em('bank_label_account_name') ?: 'Account Name';
$lbl_bsb   = $em('bank_label_bsb') ?: 'BSB Code';
$lbl_acc   = $em('bank_label_account_number') ?: 'Account Number';
$lbl_payid = $em('bank_label_payid') ?: 'PayID';

$has_bank_data = ($bacs_bank !== '' || $bacs_name !== '' || $bacs_bsb !== '' || $bacs_acc !== '' || $bacs_payid !== '');
$amount_label  = $em('bank_card_amount_label') ?: 'Amount to Transfer';
$ref_display   = $em('bank_reference_display', ['{order}' => $order_num]);
?>

<?php if ($intro !== '') : ?>
    <p style="margin:0 0 14px;font-size:16px;line-height:1.6;color:#2a2340;"><?php echo esc_html($intro); ?></p>
<?php endif; ?>

<?php if ($instruction !== '') : ?>
    <p style="margin:0 0 22px;font-size:15px;line-height:1.6;color:#2a2340;"><?php echo esc_html($instruction); ?></p>
<?php endif; ?>

<?php if ($order->get_payment_method() === 'bacs' && ($has_bank_data || $warning !== '')) : ?>
    <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="kmg-bank-card" style="background-color:#ffffff;border:1px solid #e9e4f3;border-radius:16px;margin:0 0 28px;overflow:hidden;">
        <tr>
            <td style="padding:22px 24px 18px;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation">
                    <tr>
                        <td style="padding:0;vertical-align:top;">
                            <span style="display:inline-block;padding:4px 10px;border-radius:999px;background-color:#f3eefe;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#6b2bd9;">Direct Bank Transfer</span>
                            <?php if ($bacs_bank !== '') : ?>
                                <strong style="display:block;margin-top:8px;font-size:21px;line-height:1.2;color:#22124f;"><?php echo esc_html($bacs_bank); ?></strong>
                            <?php endif; ?>
                            <?php if ($bacs_name !== '') : ?>
                                <span style="display:block;margin-top:3px;font-size:14px;color:#6b6580;"><?php echo esc_html($lbl_name); ?>: <strong style="color:#2a2340;"><?php echo esc_html($bacs_name); ?></strong></span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:0 0 0 12px;text-align:right;vertical-align:top;">
                            <div style="display:inline-block;background-color:#faf8ff;border:1px solid #e9e4f3;border-radius:12px;padding:10px 16px;text-align:right;">
                                <span style="display:block;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:#6b6580;"><?php echo esc_html($amount_label); ?></span>
                                <strong style="display:block;margin-top:2px;font-size:23px;line-height:1.15;color:#22124f;"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></strong>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <?php if ($bacs_bsb !== '' || $bacs_acc !== '' || $bacs_payid !== '') : ?>
        <tr>
            <td style="padding:0 24px 16px;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="background-color:#faf8ff;border:1px solid #ece7f6;border-radius:12px;">
                    <?php if ($bacs_bsb !== '' || $bacs_acc !== '') : ?>
                    <tr>
                        <?php if ($bacs_bsb !== '') : ?>
                        <td style="padding:14px 16px;vertical-align:top;width:<?php echo $bacs_acc !== '' ? '46%' : '100%'; ?>;<?php echo $bacs_acc !== '' ? 'border-right:1px solid #ece7f6;' : ''; ?>">
                            <span style="display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#6b6580;"><?php echo esc_html($lbl_bsb); ?></span>
                            <strong style="display:block;margin-top:4px;font-family:'SFMono-Regular',Consolas,'Liberation Mono',Menlo,monospace;font-size:18px;letter-spacing:0.04em;color:#22124f;"><?php echo esc_html($bacs_bsb); ?></strong>
                        </td>
                        <?php endif; ?>
                        <?php if ($bacs_acc !== '') : ?>
                        <td style="padding:14px 16px;vertical-align:top;width:<?php echo $bacs_bsb !== '' ? '54%' : '100%'; ?>;">
                            <span style="display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#6b6580;"><?php echo esc_html($lbl_acc); ?></span>
                            <strong style="display:block;margin-top:4px;font-family:'SFMono-Regular',Consolas,'Liberation Mono',Menlo,monospace;font-size:18px;letter-spacing:0.04em;color:#22124f;"><?php echo esc_html($bacs_acc); ?></strong>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endif; ?>
                    <?php if ($bacs_payid !== '') : ?>
                    <tr>
                        <td colspan="2" style="padding:12px 16px;<?php echo ($bacs_bsb !== '' || $bacs_acc !== '') ? 'border-top:1px solid #ece7f6;' : ''; ?>">
                            <span style="display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#6b6580;"><?php echo esc_html($lbl_payid); ?></span>
                            <strong style="display:block;margin-top:3px;font-family:'SFMono-Regular',Consolas,'Liberation Mono',Menlo,monospace;font-size:16px;color:#22124f;"><?php echo esc_html($bacs_payid); ?></strong>
                        </td>
                    </tr>
                    <?php endif; ?>
                </table>
            </td>
        </tr>
        <?php endif; ?>

        <?php if ($ref_display !== '') : ?>
        <tr>
            <td style="padding:0 24px <?php echo $warning !== '' ? '14px' : '22px'; ?>;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="background-color:#f3eefe;border:1px dashed #c4b5fd;border-radius:10px;">
                    <tr>
                        <td style="padding:11px 16px;font-size:13px;font-weight:600;color:#5420b0;vertical-align:middle;">Transfer Reference</td>
                        <td style="padding:11px 16px;text-align:right;font-family:'SFMono-Regular',Consolas,'Liberation Mono',Menlo,monospace;font-size:16px;font-weight:700;color:#22124f;vertical-align:middle;"><?php echo esc_html($ref_display); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
        <?php endif; ?>

        <?php if ($warning !== '') : ?>
        <tr>
            <td style="padding:0 24px 22px;">
                <p style="margin:0;font-size:13px;line-height:1.55;color:#6b6580;">
                    <strong style="color:#22124f;">Important:</strong> <?php echo esc_html($warning); ?>
                </p>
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
