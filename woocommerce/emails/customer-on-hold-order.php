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

$bank_rows = array_values(array_filter([
    ['label' => $em('bank_label_bank') ?: 'Bank', 'value' => $bacs_bank],
    ['label' => $em('bank_label_account_name') ?: 'Account Name', 'value' => $bacs_name],
    ['label' => $em('bank_label_bsb') ?: 'BSB Code', 'value' => $bacs_bsb],
    ['label' => $em('bank_label_account_number') ?: 'Account Number', 'value' => $bacs_acc],
    ['label' => $em('bank_label_payid') ?: 'PayID', 'value' => $bacs_payid],
], static function (array $row): bool {
    return $row['value'] !== '';
}));

$amount_label = $em('bank_card_amount_label') ?: 'Amount to Transfer';
$ref_display  = $em('bank_reference_display', ['{order}' => $order_num]);
?>

<?php if ($intro !== '') : ?>
    <p style="margin:0 0 14px;font-size:16px;line-height:1.6;color:#2a2340;"><?php echo esc_html($intro); ?></p>
<?php endif; ?>

<?php if ($instruction !== '') : ?>
    <p style="margin:0 0 20px;font-size:15px;line-height:1.6;color:#2a2340;"><?php echo esc_html($instruction); ?></p>
<?php endif; ?>

<?php if ($order->get_payment_method() === 'bacs' && ($bank_rows || $warning !== '')) : ?>
    <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="kmg-bank-card" style="background-color:#faf8ff;border:1px solid #e9e4f3;border-top:4px solid #6b2bd9;border-radius:14px;margin:0 0 26px;overflow:hidden;">
        <tr>
            <td style="padding:20px 22px 16px;border-bottom:1px solid #e9e4f3;background-color:#f3eefe;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation">
                    <tr>
                        <td style="padding:0;vertical-align:middle;">
                            <span style="display:block;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#6b2bd9;">Direct Bank Transfer</span>
                            <?php if ($bacs_bank !== '') : ?>
                                <strong style="display:block;margin-top:2px;font-size:18px;color:#22124f;"><?php echo esc_html($bacs_bank); ?></strong>
                            <?php endif; ?>
                        </td>
                        <td style="padding:0;text-align:right;vertical-align:middle;">
                            <span style="display:block;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:#6b6580;"><?php echo esc_html($amount_label); ?></span>
                            <strong style="display:block;margin-top:2px;font-size:22px;color:#6b2bd9;"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></strong>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <?php if ($bank_rows) : ?>
        <tr>
            <td style="padding:18px 22px 10px;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation">
                    <?php foreach ($bank_rows as $row) : ?>
                    <tr>
                        <td style="padding:7px 0;border-bottom:1px solid #e9e4f3;font-size:14px;color:#6b6580;font-weight:600;width:42%;"><?php echo esc_html($row['label']); ?></td>
                        <td style="padding:7px 0;border-bottom:1px solid #e9e4f3;font-size:15px;color:#22124f;font-weight:700;text-align:right;"><?php echo esc_html($row['value']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if ($ref_display !== '') : ?>
                    <tr>
                        <td style="padding:9px 0 4px;font-size:14px;color:#6b6580;font-weight:600;width:42%;">Transfer Reference</td>
                        <td style="padding:9px 0 4px;font-size:16px;color:#6b2bd9;font-weight:700;text-align:right;"><?php echo esc_html($ref_display); ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </td>
        </tr>
        <?php endif; ?>
        <?php if ($warning !== '') : ?>
        <tr>
            <td style="padding:10px 22px 20px;">
                <div class="kmg-bank-warning" style="background-color:#fefce8;border:1px solid #eab308;border-radius:10px;color:#854d0e;font-size:13px;line-height:1.5;padding:12px 14px;">
                    <strong>Important:</strong> <?php echo esc_html($warning); ?>
                </div>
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
