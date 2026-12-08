<?php
/**
 * Handles moderated product review submissions from the product page.
 */

function waklert_submit_product_review_ajax() {
    $nonce = isset($_POST['review_nonce']) ? sanitize_text_field(wp_unslash($_POST['review_nonce'])) : '';
    if (!$nonce || !wp_verify_nonce($nonce, 'waklert_submit_product_review')) {
        wp_send_json_error(['message' => 'Your session expired. Refresh the page and try again.'], 403);
    }

    $product_id = isset($_POST['product_id']) ? absint(wp_unslash($_POST['product_id'])) : 0;
    if (!$product_id || get_post_type($product_id) !== 'product' || get_post_status($product_id) !== 'publish') {
        wp_send_json_error(['message' => 'This product is not available for reviews.'], 400);
    }

    $rating = isset($_POST['rating']) ? absint(wp_unslash($_POST['rating'])) : 0;
    $name = isset($_POST['reviewer_name']) ? sanitize_text_field(wp_unslash($_POST['reviewer_name'])) : '';
    $email = isset($_POST['reviewer_email']) ? sanitize_email(wp_unslash($_POST['reviewer_email'])) : '';
    $title = isset($_POST['review_title']) ? sanitize_text_field(wp_unslash($_POST['review_title'])) : '';
    $content = isset($_POST['review_content']) ? sanitize_textarea_field(wp_unslash($_POST['review_content'])) : '';

    if ($rating < 1 || $rating > 5 || !$name || !$title || !$content || !is_email($email)) {
        wp_send_json_error(['message' => 'Please complete each field and choose a valid rating.'], 400);
    }

    $review_id = wp_insert_post([
        'post_type' => 'review',
        'post_status' => 'draft',
        'post_title' => $title,
        'post_content' => $content,
    ], true);

    if (is_wp_error($review_id)) {
        wp_send_json_error(['message' => 'Your review could not be saved. Please try again.'], 500);
    }

    $review_fields = [
        'rating' => $rating,
        'name' => $name,
        'email' => $email,
        'reviewer_meta' => 'Customer review',
        'linked_product' => $product_id,
    ];

    foreach ($review_fields as $field_name => $field_value) {
        if (function_exists('update_field')) {
            update_field($field_name, $field_value, $review_id);
        } else {
            update_post_meta($review_id, $field_name, $field_value);
        }
    }
    update_post_meta($review_id, '_reviewer_email', $email);

    wp_send_json_success(['message' => 'Thank you. Your review has been submitted and is pending moderation.']);
}

add_action('wp_ajax_waklert_submit_product_review', 'waklert_submit_product_review_ajax');
add_action('wp_ajax_nopriv_waklert_submit_product_review', 'waklert_submit_product_review_ajax');

/**
 * Purge LiteSpeed and page caches automatically whenever a Review post is
 * published, updated (including ACF fields), unpublished, or deleted so
 * product star averages and review lists refresh immediately.
 */
function kmg_purge_cache_for_review($post_id) {
    if (!$post_id || wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
        return;
    }
    if (get_post_type($post_id) !== 'review') {
        return;
    }
    do_action('litespeed_purge_all');
}

add_action('acf/save_post', 'kmg_purge_cache_for_review', 30);
add_action('before_delete_post', 'kmg_purge_cache_for_review', 10);
add_action('transition_post_status', function ($new_status, $old_status, $post) {
    if (!$post instanceof WP_Post || $post->post_type !== 'review') {
        return;
    }
    if ($new_status === 'publish' || $old_status === 'publish') {
        do_action('litespeed_purge_all');
    }
}, 10, 3);
