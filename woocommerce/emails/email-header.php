<?php
/**
 * Kamagra Mate Branded Email Header
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$site_name = get_bloginfo('name', 'display');
$logo_url  = function_exists('kmg_option_image_url') ? kmg_option_image_url('site_logo') : '';
if ($logo_url === '' && has_custom_logo()) {
    $custom_logo_id = (int) get_theme_mod('custom_logo');
    $logo_url       = $custom_logo_id ? (string) wp_get_attachment_image_url($custom_logo_id, 'medium') : '';
}
$tagline = function_exists('kmg_option_text') ? trim(kmg_option_text('email_header_tagline')) : '';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo esc_html($site_name); ?></title>
</head>
<body <?php echo is_rtl() ? 'rightmargin' : 'leftmargin'; ?>="0" marginwidth="0" topmargin="0" marginheight="0" offset="0">
    <table width="100%" id="wrapper" cellpadding="0" cellspacing="0" border="0" role="presentation" style="background-color:#faf8ff;margin:0;padding:32px 16px;width:100%;">
        <tr>
            <td align="center" valign="top">
                <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_container" role="presentation" style="max-width:600px;width:100%;background-color:#ffffff;border:1px solid #e9e4f3;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td align="center" valign="top">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" id="template_header" role="presentation" style="background-color:#22124f;background:linear-gradient(135deg,#22124f 0%,#6b2bd9 100%);color:#ffffff;">
                                <tr>
                                    <td style="padding:28px 36px 26px;text-align:center;">
                                        <?php if ($logo_url !== '') : ?>
                                            <div style="margin:0 0 14px;text-align:center;">
                                                <a href="<?php echo esc_url(home_url('/')); ?>" style="display:inline-block;text-decoration:none;">
                                                    <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($site_name); ?>" style="max-height:48px;width:auto;display:inline-block;background:#ffffff;padding:8px 14px;border-radius:10px;" />
                                                </a>
                                            </div>
                                        <?php else : ?>
                                            <p style="margin:0 0 10px;font-size:15px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#e9d5ff;"><?php echo esc_html($site_name); ?></p>
                                        <?php endif; ?>

                                        <?php if (!empty($email_heading)) : ?>
                                            <h1 style="margin:0;font-size:26px;font-weight:700;line-height:1.25;color:#ffffff;text-align:center;"><?php echo esc_html($email_heading); ?></h1>
                                        <?php endif; ?>

                                        <?php if ($tagline !== '') : ?>
                                            <p style="margin:8px 0 0;font-size:14px;line-height:1.45;color:#e9d5ff;text-align:center;"><?php echo esc_html($tagline); ?></p>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" valign="top">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" id="template_body" role="presentation">
                                <tr>
                                    <td valign="top" id="body_content" style="background-color:#ffffff;">
                                        <table border="0" cellpadding="20" cellspacing="0" width="100%" role="presentation">
                                            <tr>
                                                <td valign="top" style="padding:32px 36px 24px;">
                                                    <div id="body_content_inner">
