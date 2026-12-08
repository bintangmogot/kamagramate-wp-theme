<?php
/**
 * Content seed for Theme Settings -> Checkout & Emails (order thank-you page and bank details).
 *
 * This file is the one place where the default texts and the default bank details live.
 * The seeder copies them into WP Admin once per environment and only fills EMPTY fields,
 * so anything the client has written is never overwritten. Bump KMG_CONTENT_SEED_VERSION
 * whenever a default is added or changed, so the seeder runs once more on the next page load.
 */

const KMG_CONTENT_SEED_VERSION = '20261208_parity_emails_v2';

/** Default value of every Checkout & Emails field: field name => [ACF field key, value]. */
function kmg_option_defaults(): array {
    return [
        "bank_transfer_bank_name" => ["field_kmg_co_bank_transfer_bank_name", "Commonwealth Bank"],
        "bank_transfer_account_name" => ["field_kmg_co_bank_transfer_account_name", "Steven Waldberg"],
        "bank_transfer_bsb" => ["field_kmg_co_bank_transfer_bsb", "062 948"],
        "bank_transfer_account_number" => ["field_kmg_co_bank_transfer_account_number", "48880531"],
        "bank_transfer_payid" => ["field_kmg_co_bank_transfer_payid", ""],
        "bank_transfer_country" => ["field_kmg_co_bank_transfer_country", "Australia"],
        "thankyou_status_bacs" => ["field_kmg_co_thankyou_status_bacs", "Order Placed \u{2022} Awaiting Bank Transfer"],
        "thankyou_status_paid" => ["field_kmg_co_thankyou_status_paid", "Order Placed Successfully"],
        "thankyou_title" => ["field_kmg_co_thankyou_title", "Thank You for Your Order!"],
        "thankyou_intro_bacs" => ["field_kmg_co_thankyou_intro_bacs", "Your order has been safely received and reserved. Please complete your direct bank transfer below for **same-day express dispatch**."],
        "thankyou_intro_default" => ["field_kmg_co_thankyou_intro_default", "Your order has been received and is now being prepared for express delivery."],
        "thankyou_label_order" => ["field_kmg_co_thankyou_label_order", "Order Number"],
        "thankyou_label_date" => ["field_kmg_co_thankyou_label_date", "Date"],
        "thankyou_label_total" => ["field_kmg_co_thankyou_label_total", "Total Due"],
        "thankyou_label_payment" => ["field_kmg_co_thankyou_label_payment", "Payment Method"],
        "thankyou_label_sent_to" => ["field_kmg_co_thankyou_label_sent_to", "Confirmation sent to:"],
        "thankyou_label_invoice" => ["field_kmg_co_thankyou_label_invoice", "Tax Invoice Generated"],
        "thankyou_failed_title" => ["field_kmg_co_thankyou_failed_title", "Order Payment Failed"],
        "thankyou_failed_text" => ["field_kmg_co_thankyou_failed_text", "Unfortunately your order payment could not be completed. Please re-attempt your payment or select direct bank transfer."],
        "thankyou_failed_retry" => ["field_kmg_co_thankyou_failed_retry", "Retry Payment"],
        "thankyou_failed_account" => ["field_kmg_co_thankyou_failed_account", "My Account"],
        "bank_card_badge" => ["field_kmg_co_bank_card_badge", "Verified"],
        "bank_card_subtitle" => ["field_kmg_co_bank_card_subtitle", "Official Direct Bank Transfer (EFT / NetBank / PayID)"],
        "bank_card_amount_label" => ["field_kmg_co_bank_card_amount_label", "Amount to Transfer"],
        "bank_label_account_name" => ["field_kmg_co_bank_label_account_name", "Account Name"],
        "bank_label_bank" => ["field_kmg_co_bank_label_bank", "Bank"],
        "bank_label_bsb" => ["field_kmg_co_bank_label_bsb", "BSB Code"],
        "bank_label_account_number" => ["field_kmg_co_bank_label_account_number", "Account Number"],
        "bank_label_payid" => ["field_kmg_co_bank_label_payid", "PayID"],
        "bank_copy_label" => ["field_kmg_co_bank_copy_label", "Copy"],
        "bank_copied_label" => ["field_kmg_co_bank_copied_label", "Copied!"],
        "bank_reference_heading" => ["field_kmg_co_bank_reference_heading", "Transfer Reference / Description:"],
        "bank_reference_prefix" => ["field_kmg_co_bank_reference_prefix", "Please enter only:"],
        "bank_reference_display" => ["field_kmg_co_bank_reference_display", "Order #{order}"],
        "bank_reference_copy_value" => ["field_kmg_co_bank_reference_copy_value", "Order {order}"],
        "bank_reference_note" => ["field_kmg_co_bank_reference_note", "Do NOT reference medicine or website names to prevent bank delays."],
        "bank_reference_copy_label" => ["field_kmg_co_bank_reference_copy_label", "Copy Reference"],
        "thankyou_steps_heading" => ["field_kmg_co_thankyou_steps_heading", "Payment Instructions & Dispatch Steps"],
        "thankyou_step1_title" => ["field_kmg_co_thankyou_step1_title", "Make Transfer"],
        "thankyou_step1_text" => ["field_kmg_co_thankyou_step1_text", "Log in to your banking app and transfer {total} to {bank} above."],
        "thankyou_step2_title" => ["field_kmg_co_thankyou_step2_title", "Send Receipt"],
        "thankyou_step2_text" => ["field_kmg_co_thankyou_step2_text", "Take a screenshot of the completed transfer and email it to {email}."],
        "thankyou_step3_title" => ["field_kmg_co_thankyou_step3_title", "Fast Dispatch"],
        "thankyou_step3_text" => ["field_kmg_co_thankyou_step3_text", "Once verified, your order is dispatched via Australia Post with tracking sent straight to your email."],
        "thankyou_actions_intro" => ["field_kmg_co_thankyou_actions_intro", "Click below to send receipt with pre-filled order details:"],
        "thankyou_email_button" => ["field_kmg_co_thankyou_email_button", "Email Receipt ({email})"],
        "thankyou_whatsapp_button" => ["field_kmg_co_thankyou_whatsapp_button", "WhatsApp / SMS Proof"],
        "thankyou_receipt_subject" => ["field_kmg_co_thankyou_receipt_subject", "Payment Receipt - Order #{order}"],
        "thankyou_receipt_body" => ["field_kmg_co_thankyou_receipt_body", "Hi,\n\nI have completed the bank transfer for Order #{order} ({total}).\n\nPlease find my transaction receipt attached.\n\nThank you,\n{name}"],
        "thankyou_receipt_whatsapp" => ["field_kmg_co_thankyou_receipt_whatsapp", "Hi, here is my payment receipt for Order #{order} ({total})."],
        "thankyou_shipping_heading" => ["field_kmg_co_thankyou_shipping_heading", "Domestic Australia Post Express Dispatch"],
        "thankyou_shipping_text" => ["field_kmg_co_thankyou_shipping_text", "Shipped domestically in discreet plain packaging. No medicine or website names appear on the parcel. Delivery typically within 1-3 business days once payment clears."],
        "thankyou_shipping_badge" => ["field_kmg_co_thankyou_shipping_badge", "AusPost Express"],
        "thankyou_shop_button" => ["field_kmg_co_thankyou_shop_button", "Return to Shop Homepage"],
        "thankyou_shop_url" => ["field_kmg_co_thankyou_shop_url", "/"],
        "email_header_tagline" => ["field_kmg_co_email_header_tagline", "Genuine ED Treatments Delivered Across Australia"],
        "email_on_hold_intro" => ["field_kmg_co_email_on_hold_intro", "Hi {first_name}, thank you for your order #{order}. Your order is reserved and awaiting your direct bank transfer."],
        "email_on_hold_instruction" => ["field_kmg_co_email_on_hold_instruction", "Please transfer {total} using the Australian bank details below, then email your payment receipt to {email} for fast express dispatch."],
        "email_on_hold_warning" => ["field_kmg_co_email_on_hold_warning", "Please use Order #{order} as your transfer reference. Do not mention medicine or website names in the transfer description."],
        "email_processing_intro" => ["field_kmg_co_email_processing_intro", "Hi {first_name}, your payment for order #{order} has been confirmed. Our dispatch team is now preparing your order in plain, unbranded packaging."],
        "email_completed_intro" => ["field_kmg_co_email_completed_intro", "Hi {first_name}, great news. Your order #{order} has been dispatched via Australia Post Express in plain, unbranded packaging."],
        "email_cancelled_intro" => ["field_kmg_co_email_cancelled_intro", "Hi {first_name}, your order #{order} has been cancelled. If this was unexpected or you would like to place a new order, you can return to the store anytime or reply to this email."],
        "email_failed_intro" => ["field_kmg_co_email_failed_intro", "Hi {first_name}, we could not complete payment for order #{order}. Your items have not been dispatched yet. You can retry payment or complete a direct bank transfer using the link below."],
        "email_refunded_intro" => ["field_kmg_co_email_refunded_intro", "Hi {first_name}, your order #{order} has been refunded. Depending on your bank, funds typically appear back in your account within 1-3 business days."],
        "email_note_intro" => ["field_kmg_co_email_note_intro", "Hi {first_name}, a new update has been added to your order #{order}:"],
        "email_footer_shipping" => ["field_kmg_co_email_footer_shipping", "Dispatched in plain, unbranded Australia Post Express satchels with online tracking."],
        "email_footer_rights" => ["field_kmg_co_email_footer_rights", "Copyright {year} {site}. All rights reserved."],
        "product_no_reviews_text" => ["field_waklert_product_no_reviews_text", "Be the first to review"],
        "product_reviews_heading" => ["field_kmg_pdp_rev_h", "Customer reviews for {product}"],
    ];
}

/**
 * Theme Settings text. A saved value (even an empty one) always wins; the default from this file
 * is only a safety net for a site where the seeder has not run yet.
 */
function kmg_option_text(string $name): string {
    $saved = get_option('options_' . $name, null);
    if ($saved !== null) {
        return is_scalar($saved) ? (string) $saved : '';
    }
    $defaults = kmg_option_defaults();
    return isset($defaults[$name]) ? (string) $defaults[$name][1] : '';
}

/** URL of an image field of Theme Settings, or an empty string when no image is chosen. */
function kmg_option_image_url(string $name): string {
    $value = function_exists('get_field') ? get_field($name, 'option') : '';
    if (is_array($value)) {
        $value = $value['url'] ?? '';
    }
    return is_string($value) ? trim($value) : '';
}

/** Bank transfer details (Theme Settings -> Checkout & Emails -> Bank Transfer Details). The one source for the theme. */
function kmg_bank_details(): array {
    return [
        'bank'    => kmg_option_text('bank_transfer_bank_name'),
        'name'    => kmg_option_text('bank_transfer_account_name'),
        'bsb'     => kmg_option_text('bank_transfer_bsb'),
        'number'  => kmg_option_text('bank_transfer_account_number'),
        'payid'   => kmg_option_text('bank_transfer_payid'),
        'country' => kmg_option_text('bank_transfer_country'),
    ];
}

/** A relative link typed in the admin (/shop/) becomes a full link on this site. */
function kmg_resolve_link(string $url): string {
    $url = trim($url);
    if ($url === '' || preg_match('#^(https?:|mailto:|tel:|sms:|\#)#i', $url)) {
        return $url;
    }
    return home_url('/' . ltrim($url, '/'));
}

/**
 * Sync Theme Settings and Product Presentation field groups from acf-json into any existing DB
 * copies so updated options fields appear in WP Admin without a manual ACF sync.
 * Field names are unchanged, so saved values are kept. Never auto-imports group_page_modules
 * (flexible_content loads directly from acf-json). Runs once per version.
 */
add_action('acf/init', function () {
    if (get_option('kmg_theme_settings_json_ver') === KMG_CONTENT_SEED_VERSION || !function_exists('acf_import_field_group')) {
        return;
    }
    $acf_posts = get_posts([
        'post_type'      => 'acf-field-group',
        'posts_per_page' => -1,
        'post_status'    => 'any',
    ]);
    $groups_to_sync = [
        'group_theme_settings',
        'group_waklert_product_presentation_settings',
    ];
    add_filter('acf/settings/save_json', '__return_false', 999);
    try {
        foreach ($groups_to_sync as $group_key) {
            $json_path = get_stylesheet_directory() . '/acf-json/' . $group_key . '.json';
            $json_data = file_exists($json_path) ? json_decode((string) file_get_contents($json_path), true) : null;
            if (!is_array($json_data) || empty($json_data['key'])) {
                continue;
            }
            $first_matched = false;
            foreach ($acf_posts as $p) {
                if ($p->post_name !== $group_key && $p->post_excerpt !== $group_key) {
                    continue;
                }
                if (!$first_matched) {
                    $first_matched = true;
                    $json_data['ID'] = $p->ID;
                    acf_import_field_group($json_data);
                } else {
                    wp_delete_post($p->ID, true);
                }
            }
        }
    } finally {
        remove_filter('acf/settings/save_json', '__return_false', 999);
    }
    update_option('kmg_theme_settings_json_ver', KMG_CONTENT_SEED_VERSION);
}, 22);

/** Fill empty Theme Settings and Homepage module fields once per seed version. Written content is never touched. */
add_action('init', function () {
    if (defined('KMG_SKIP_CONTENT_SEED') && KMG_SKIP_CONTENT_SEED) {
        return;
    }
    if (get_option('kmg_content_seed_version') === KMG_CONTENT_SEED_VERSION) {
        return;
    }
    foreach (kmg_option_defaults() as $name => [$field_key, $value]) {
        if (trim((string) get_option('options_' . $name, '')) === '') {
            update_option('options_' . $name, $value);
            update_option('_options_' . $name, $field_key);
        }
    }

    // Restore empty homepage Hero map image and empty Comparison table column headings.
    $front_id = (int) get_option('page_on_front');
    if ($front_id > 0) {
        $layouts = get_post_meta($front_id, 'modules', true);
        if (is_array($layouts)) {
            foreach ($layouts as $idx => $layout) {
                if ($layout === 'hero_section') {
                    $existing_bg = get_post_meta($front_id, "modules_{$idx}_background_image", true);
                    if (empty($existing_bg)) {
                        $map_posts = get_posts([
                            'post_type'      => 'attachment',
                            'post_status'    => 'inherit',
                            'name'           => 'australia-flag-map-illustration',
                            'posts_per_page' => 1,
                            'fields'         => 'ids',
                        ]);
                        if (!$map_posts) {
                            $map_posts = get_posts([
                                'post_type'      => 'attachment',
                                'post_status'    => 'inherit',
                                's'              => 'australia-flag-map',
                                'posts_per_page' => 1,
                                'fields'         => 'ids',
                            ]);
                        }
                        if (!empty($map_posts[0])) {
                            update_post_meta($front_id, "modules_{$idx}_background_image", (int) $map_posts[0]);
                            update_post_meta($front_id, "_modules_{$idx}_background_image", 'field_hero_bg');
                        }
                    }

                    // Migrate any dash bullet lines ("- Title: Description") from Desc into the editable Hero Highlights repeater.
                    $existing_hl = (int) get_post_meta($front_id, "modules_{$idx}_highlights", true);
                    if ($existing_hl === 0) {
                        $raw_desc = (string) get_post_meta($front_id, "modules_{$idx}_description", true);
                        $intro_lines = [];
                        $parsed_hl   = [];
                        foreach (preg_split('/\r\n|\r|\n/', $raw_desc) as $raw_line) {
                            $line = trim($raw_line);
                            if ($line === '') {
                                continue;
                            }
                            if (preg_match('/^[-*\x{2022}]\s+(.+)$/u', $line, $m)) {
                                $item_text = trim($m[1]);
                                if (strpos($item_text, ':') !== false) {
                                    [$bt, $bd] = explode(':', $item_text, 2);
                                    $parsed_hl[] = ['title' => trim($bt), 'description' => trim($bd)];
                                } else {
                                    $parsed_hl[] = ['title' => '', 'description' => $item_text];
                                }
                            } else {
                                $intro_lines[] = $line;
                            }
                        }
                        if ($parsed_hl) {
                            update_post_meta($front_id, "modules_{$idx}_highlights", count($parsed_hl));
                            update_post_meta($front_id, "_modules_{$idx}_highlights", 'field_kmg_hero_highlights');
                            foreach ($parsed_hl as $r => $hl) {
                                update_post_meta($front_id, "modules_{$idx}_highlights_{$r}_title", $hl['title']);
                                update_post_meta($front_id, "_modules_{$idx}_highlights_{$r}_title", 'field_kmg_hero_hl_title');
                                update_post_meta($front_id, "modules_{$idx}_highlights_{$r}_description", $hl['description']);
                                update_post_meta($front_id, "_modules_{$idx}_highlights_{$r}_description", 'field_kmg_hero_hl_desc');
                            }
                            update_post_meta($front_id, "modules_{$idx}_description", implode("\n\n", $intro_lines));
                        }
                    }
                }

                if ($layout === 'comparison') {
                    $cmp_defaults = [
                        'col_feature_label' => ['field_kmg_cmp_c0', 'Feature'],
                        'col_1_label'       => ['field_kmg_cmp_c1', 'Kamagra Oral Jelly 100mg'],
                        'col_2_label'       => ['field_kmg_cmp_c2', 'Super Kamagra Jelly 160mg'],
                        'col_3_label'       => ['field_kmg_cmp_c3', 'Kamagra Effervescent 100mg'],
                    ];
                    foreach ($cmp_defaults as $sub => [$fkey, $val]) {
                        if (trim((string) get_post_meta($front_id, "modules_{$idx}_{$sub}", true)) === '') {
                            update_post_meta($front_id, "modules_{$idx}_{$sub}", $val);
                            update_post_meta($front_id, "_modules_{$idx}_{$sub}", $fkey);
                        }
                    }
                }
            }
        }
    }

    update_option('kmg_content_seed_version', KMG_CONTENT_SEED_VERSION);
    do_action('litespeed_purge_all');
}, 99);
