<?php
/**
 * Kamagra Mate Branded Email Footer
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

defined('ABSPATH') || exit;

$site_name      = get_bloginfo('name', 'display');
$support_email  = function_exists('get_field') ? sanitize_email((string) (get_field('contact_email', 'option') ?: get_field('support_email', 'option'))) : '';
$shipping_note  = function_exists('kmg_option_text') ? trim(kmg_option_text('email_footer_shipping')) : '';
$rights_raw     = function_exists('kmg_option_text') ? trim(kmg_option_text('email_footer_rights')) : '';
$rights_line    = $rights_raw !== '' ? strtr($rights_raw, [
    '{year}' => wp_date('Y'),
    '{site}' => $site_name,
]) : '';
?>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <?php if ($shipping_note !== '' || $support_email !== '' || $rights_line !== '') : ?>
                    <tr>
                        <td align="center" valign="top">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" id="template_footer" role="presentation" style="background-color:#faf8ff;border-top:1px solid #e9e4f3;">
                                <tr>
                                    <td valign="top" style="padding:22px 36px;text-align:center;color:#6b6580;font-size:13px;line-height:1.6;">
                                        <?php if ($shipping_note !== '') : ?>
                                            <p style="margin:0 0 8px;color:#22124f;font-weight:600;"><?php echo esc_html($shipping_note); ?></p>
                                        <?php endif; ?>
                                        <?php if ($support_email !== '') : ?>
                                            <p style="margin:0 0 8px;color:#6b6580;">
                                                Questions about your order? Contact <a href="mailto:<?php echo esc_attr($support_email); ?>" style="color:#6b2bd9;text-decoration:underline;"><?php echo esc_html($support_email); ?></a>
                                            </p>
                                        <?php endif; ?>
                                        <?php if ($rights_line !== '') : ?>
                                            <p style="margin:0;color:#6b6580;font-size:12px;"><?php echo esc_html($rights_line); ?></p>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <?php endif; ?>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
