<?php
/**
 * Kamagra Mate Branded WooCommerce Email Styles
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$bg           = '#faf8ff';
$body_bg      = '#ffffff';
$primary      = '#6b2bd9';
$primary_dark = '#5420b0';
$primary_soft = '#f3eefe';
$ink          = '#22124f';
$text         = '#2a2340';
$muted        = '#6b6580';
$border       = '#e9e4f3';
?>
body {
    background-color: <?php echo esc_attr($bg); ?>;
    padding: 0;
    margin: 0;
    -webkit-text-size-adjust: none !important;
    width: 100% !important;
}

#wrapper {
    background-color: <?php echo esc_attr($bg); ?>;
    margin: 0;
    padding: 32px 16px;
    width: 100%;
    box-sizing: border-box;
}

#template_container {
    background-color: <?php echo esc_attr($body_bg); ?>;
    border: 1px solid <?php echo esc_attr($border); ?>;
    border-radius: 16px !important;
    overflow: hidden;
    box-shadow: 0 12px 32px -16px rgba(34, 18, 79, 0.14);
}

#template_header {
    background: linear-gradient(135deg, <?php echo esc_attr($ink); ?> 0%, <?php echo esc_attr($primary); ?> 100%);
    background-color: <?php echo esc_attr($ink); ?>;
    color: #ffffff;
    border-bottom: 0;
    font-family: 'Afacad', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
}

#template_header h1,
#template_header h1 a {
    color: #ffffff;
    font-family: 'Afacad', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    font-size: 26px;
    font-weight: 700;
    line-height: 1.25;
    margin: 0;
    text-align: center;
}

#body_content {
    background-color: <?php echo esc_attr($body_bg); ?>;
}

#body_content table td {
    padding: 32px 36px 24px;
}

#body_content table td td {
    padding: 12px;
}

#body_content table td th {
    padding: 12px;
}

#body_content_inner {
    color: <?php echo esc_attr($text); ?>;
    font-family: 'Afacad', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    font-size: 16px;
    line-height: 1.6;
    text-align: left;
}

#body_content p {
    margin: 0 0 16px;
    color: <?php echo esc_attr($text); ?>;
    font-size: 16px;
    line-height: 1.6;
}

h2 {
    color: <?php echo esc_attr($ink); ?>;
    display: block;
    font-family: 'Afacad', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    font-size: 20px;
    font-weight: 700;
    line-height: 1.3;
    margin: 24px 0 12px;
    text-align: left;
}

h3 {
    color: <?php echo esc_attr($ink); ?>;
    display: block;
    font-family: 'Afacad', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.3;
    margin: 18px 0 8px;
    text-align: left;
}

a {
    color: <?php echo esc_attr($primary); ?>;
    font-weight: 600;
    text-decoration: underline;
}

.td {
    color: <?php echo esc_attr($text); ?>;
    border: 1px solid <?php echo esc_attr($border); ?>;
    vertical-align: middle;
}

table.td {
    border-collapse: collapse !important;
    width: 100% !important;
}

table.td thead th {
    background-color: <?php echo esc_attr($primary_soft); ?>;
    color: <?php echo esc_attr($ink); ?>;
    font-weight: 700;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    border: 1px solid <?php echo esc_attr($border); ?>;
}

table.td tfoot th {
    color: <?php echo esc_attr($muted); ?>;
    font-weight: 600;
}

table.td tfoot tr:last-child th,
table.td tfoot tr:last-child td {
    background-color: <?php echo esc_attr($bg); ?>;
    color: <?php echo esc_attr($ink); ?>;
    font-weight: 700;
    font-size: 17px;
}

.address {
    padding: 16px;
    color: <?php echo esc_attr($text); ?>;
    border: 1px solid <?php echo esc_attr($border); ?>;
    border-radius: 12px;
    background-color: <?php echo esc_attr($bg); ?>;
    font-style: normal;
    line-height: 1.65;
    font-size: 15px;
}

.kmg-bank-card {
    background-color: <?php echo esc_attr($bg); ?>;
    border: 1px solid <?php echo esc_attr($border); ?>;
    border-top: 4px solid <?php echo esc_attr($primary); ?>;
    border-radius: 14px;
    margin: 20px 0 26px;
    overflow: hidden;
}

.kmg-bank-warning {
    background-color: #fefce8;
    border: 1px solid #eab308;
    border-radius: 10px;
    color: #854d0e;
    font-size: 14px;
    line-height: 1.5;
    padding: 12px 16px;
}

#template_footer {
    background-color: <?php echo esc_attr($bg); ?>;
    border-top: 1px solid <?php echo esc_attr($border); ?>;
}

#template_footer td {
    padding: 20px 36px;
    text-align: center;
    color: <?php echo esc_attr($muted); ?>;
    font-family: 'Afacad', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    font-size: 13px;
    line-height: 1.55;
}

@media only screen and (max-width: 600px) {
    #wrapper {
        padding: 16px 8px !important;
    }
    #body_content table td {
        padding: 24px 20px 16px !important;
    }
    #template_footer td {
        padding: 18px 20px !important;
    }
}
