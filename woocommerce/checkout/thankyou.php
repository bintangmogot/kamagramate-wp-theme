<?php
/**
 * Thankyou page - Waklert Australia Modern Redesign
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.1.0
 *
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

// Contact email from Theme Settings (contact_email, then support_email).
$contact_email = function_exists( 'get_field' ) ? sanitize_email( (string) ( get_field( 'contact_email', 'option' ) ?: get_field( 'support_email', 'option' ) ) ) : '';

// Phone for the WhatsApp receipt button (Theme Settings -> Header & Top Bar).
$phone_display = function_exists( 'get_field' ) ? trim( (string) ( get_field( 'whatsapp_button_text', 'option' ) ?: get_field( 'whatsapp_number', 'option' ) ) ) : '';
$phone_raw     = preg_replace( '/[^0-9]/', '', $phone_display );
$whatsapp_url  = $phone_raw !== '' ? 'https://wa.me/61' . ltrim( $phone_raw, '0' ) : '';

// Bank account details (Theme Settings -> Checkout & Emails -> Bank Transfer Details)
$bank      = kmg_bank_details();
$bacs_bank  = trim( $bank['bank'] );
$bacs_name  = trim( $bank['name'] );
$bacs_bsb   = trim( $bank['bsb'] );
$bacs_acc   = trim( $bank['number'] );
$bacs_payid = trim( $bank['payid'] );

// Every text on this page is edited in WP Admin -> Theme Settings -> Checkout & Emails.
// $ty() returns a text trimmed, with {placeholders} replaced. An empty result hides the element it feeds.
$ty = static function ( $name, array $map = array() ) {
    return trim( strtr( kmg_option_text( $name ), $map ) );
};
// **word** in a text becomes bold.
$bold = static function ( $text ) {
    return preg_replace( '/\*\*(.+?)\*\*/', '<strong class="text-foreground">$1</strong>', esc_html( $text ) );
};
$copy_icon = '<svg class="w-3.5 h-3.5 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>';
?>

<div class="woocommerce-order max-w-3xl mx-auto py-8 sm:py-12 px-4 sm:px-6">

	<?php if ( $order ) : ?>

		<?php do_action( 'woocommerce_before_thankyou', $order->get_id() ); ?>

		<?php if ( $order->has_status( 'failed' ) ) : ?>

            <?php
            $f_title   = $ty( 'thankyou_failed_title' );
            $f_text    = $ty( 'thankyou_failed_text' );
            $f_retry   = $ty( 'thankyou_failed_retry' );
            $f_account = $ty( 'thankyou_failed_account' );
            $f_show_account = $f_account !== '' && is_user_logged_in();
            ?>

            <!-- Order Failed State -->
            <div class="text-center bg-card border border-destructive/20 rounded-3xl p-8 sm:p-12 shadow-sm mb-10">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-destructive/10 text-destructive mb-6 ring-8 ring-destructive/5">
                    <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>
                <?php if ( $f_title !== '' ) : ?>
                <h1 class="font-heading text-3xl sm:text-4xl font-bold text-foreground mb-3"><?php echo esc_html( $f_title ); ?></h1>
                <?php endif; ?>
                <?php if ( $f_text !== '' ) : ?>
                <p class="text-muted-foreground text-base sm:text-lg max-w-xl mx-auto mb-8"><?php echo esc_html( $f_text ); ?></p>
                <?php endif; ?>

                <?php if ( $f_retry !== '' || $f_show_account ) : ?>
                <div class="flex flex-wrap items-center justify-center gap-4">
                    <?php if ( $f_retry !== '' ) : ?>
                        <a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-primary text-white font-bold hover:bg-primary-dark transition-all shadow-md hover:shadow-none"><?php echo esc_html( $f_retry ); ?></a>
                    <?php endif; ?>
                    <?php if ( $f_show_account ) : ?>
                        <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full border border-border text-foreground font-bold hover:bg-muted transition-all"><?php echo esc_html( $f_account ); ?></a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

		<?php else : ?>

            <?php
            $is_bacs = ( $order->get_payment_method() === 'bacs' );
            $order_num = $order->get_order_number();
            $order_total = $order->get_formatted_order_total();
            $total_plain   = wp_strip_all_tags( $order_total );
            $email_subject = rawurlencode( strtr( kmg_option_text( 'thankyou_receipt_subject' ), array( '{order}' => $order_num ) ) );
            $email_body    = rawurlencode( strtr( kmg_option_text( 'thankyou_receipt_body' ), array( '{order}' => $order_num, '{total}' => $total_plain, '{name}' => $order->get_billing_first_name() ) ) );
            $mailto_url    = 'mailto:' . esc_attr( $contact_email ) . '?subject=' . $email_subject . '&body=' . $email_body;
            $wa_text       = rawurlencode( strtr( kmg_option_text( 'thankyou_receipt_whatsapp' ), array( '{order}' => $order_num, '{total}' => $total_plain ) ) );
            $wa_full_url   = $whatsapp_url !== '' ? $whatsapp_url . '?text=' . $wa_text : '';

            // Hero and summary texts
            $status_text   = $ty( $is_bacs ? 'thankyou_status_bacs' : 'thankyou_status_paid' );
            $title_text    = $ty( 'thankyou_title' );
            $intro_raw     = $ty( $is_bacs ? 'thankyou_intro_bacs' : 'thankyou_intro_default' );
            $intro_html    = $intro_raw === '' ? '' : ( $is_bacs ? wp_kses_post( $bold( $intro_raw ) ) : esc_html( $intro_raw ) );
            $lbl_order     = $ty( 'thankyou_label_order' );
            $lbl_date      = $ty( 'thankyou_label_date' );
            $lbl_total     = $ty( 'thankyou_label_total' );
            $lbl_payment   = $ty( 'thankyou_label_payment' );
            $lbl_sent      = $ty( 'thankyou_label_sent_to' );
            $lbl_invoice   = $ty( 'thankyou_label_invoice' );

            // Bank card texts
            $bank_badge    = $ty( 'bank_card_badge' );
            $bank_subtitle = $ty( 'bank_card_subtitle' );
            $bank_amount   = $ty( 'bank_card_amount_label' );
            $lbl_name      = $ty( 'bank_label_account_name' );
            $lbl_bank      = $ty( 'bank_label_bank' );
            $lbl_bsb       = $ty( 'bank_label_bsb' );
            $lbl_acc       = $ty( 'bank_label_account_number' );
            $lbl_payid     = $ty( 'bank_label_payid' );
            $copy_label    = $ty( 'bank_copy_label' );
            $ref_heading   = $ty( 'bank_reference_heading' );
            $ref_prefix    = $ty( 'bank_reference_prefix' );
            $ref_display   = $ty( 'bank_reference_display', array( '{order}' => $order_num ) );
            $ref_note      = $ty( 'bank_reference_note' );
            $ref_copy_val  = $ty( 'bank_reference_copy_value', array( '{order}' => $order_num ) );
            $ref_copy_lbl  = $ty( 'bank_reference_copy_label' );
            $ref_has_text  = ( $ref_heading !== '' || $ref_prefix !== '' || $ref_display !== '' || $ref_note !== '' );
            $ref_has_body  = ( $ref_prefix !== '' || $ref_display !== '' || $ref_note !== '' );
            $ref_has_btn   = ( $ref_copy_lbl !== '' && $ref_copy_val !== '' );
            $show_ref      = ( $ref_has_text || $ref_has_btn );
            $show_grid     = ( $bacs_name !== '' || $bacs_bank !== '' || $bacs_bsb !== '' || $bacs_acc !== '' || $bacs_payid !== '' );
            $show_card     = ( $show_grid || $show_ref );
            $show_head_txt = ( $bacs_bank !== '' || $bank_badge !== '' );

            // Steps box texts
            $steps_heading = $ty( 'thankyou_steps_heading' );
            $s1_title      = $ty( 'thankyou_step1_title' );
            $s1_text       = $ty( 'thankyou_step1_text', array( '{total}' => html_entity_decode( $total_plain, ENT_QUOTES, 'UTF-8' ), '{bank}' => $bacs_bank ) );
            $s2_title      = $ty( 'thankyou_step2_title' );
            $s2_html       = trim( strtr( esc_html( kmg_option_text( 'thankyou_step2_text' ) ), array( '{email}' => '<strong class="text-foreground">' . esc_html( $contact_email ) . '</strong>' ) ) );
            $s2_plain      = trim( wp_strip_all_tags( $s2_html ) );
            $s3_title      = $ty( 'thankyou_step3_title' );
            $s3_text       = $ty( 'thankyou_step3_text' );
            $show_s1       = ( $s1_title !== '' || $s1_text !== '' );
            $show_s2       = ( $s2_title !== '' || $s2_plain !== '' );
            $show_s3       = ( $s3_title !== '' || $s3_text !== '' );
            $actions_intro = $ty( 'thankyou_actions_intro' );
            $email_btn     = $ty( 'thankyou_email_button', array( '{email}' => $contact_email ) );
            $wa_btn        = $ty( 'thankyou_whatsapp_button' );
            $show_wa       = ( $wa_btn !== '' && $wa_full_url !== '' );
            $show_btns     = ( $email_btn !== '' || $show_wa );
            $show_actions  = ( $actions_intro !== '' || $show_btns );
            $show_steps    = ( $steps_heading !== '' || $show_s1 || $show_s2 || $show_s3 || $show_actions );

            // Delivery card texts
            $ship_heading  = $ty( 'thankyou_shipping_heading' );
            $ship_text     = $ty( 'thankyou_shipping_text' );
            $ship_badge    = $ty( 'thankyou_shipping_badge' );
            $show_ship     = ( $ship_heading !== '' || $ship_text !== '' || $ship_badge !== '' );
            ?>

            <?php if ( $status_text !== '' || $title_text !== '' || $intro_html !== '' ) : ?>
            <!-- Hero Header Card -->
            <div class="text-center mb-8">
                <?php if ( $status_text !== '' ) : ?>
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-success-soft border border-border text-success text-xs sm:text-sm font-semibold mb-4 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-success animate-pulse"></span>
                    <?php echo esc_html( $status_text ); ?>
                </div>
                <?php endif; ?>

                <?php if ( $title_text !== '' ) : ?>
                <h1 class="font-heading text-3xl sm:text-4xl md:text-5xl font-bold text-foreground tracking-normal mb-3">
                    <?php echo esc_html( $title_text ); ?>
                </h1>
                <?php endif; ?>

                <?php if ( $intro_html !== '' ) : ?>
                <p class="text-muted-foreground text-base sm:text-lg max-w-xl mx-auto leading-relaxed">
                    <?php echo $intro_html; ?>
                </p>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Order Key Summary Grid -->
            <div class="bg-card border border-border/80 rounded-2xl sm:rounded-3xl p-5 sm:p-7 shadow-xs mb-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 divide-y md:divide-y-0 md:divide-x divide-border/60">
                    <div class="flex flex-col pt-2 md:pt-0">
                        <?php if ( $lbl_order !== '' ) : ?><span class="text-xs uppercase tracking-wider font-semibold text-muted-foreground mb-1"><?php echo esc_html( $lbl_order ); ?></span><?php endif; ?>
                        <strong class="text-foreground text-lg sm:text-xl font-bold font-mono">#<?php echo esc_html( $order_num ); ?></strong>
                    </div>

                    <div class="flex flex-col pt-3 md:pt-0 md:pl-6">
                        <?php if ( $lbl_date !== '' ) : ?><span class="text-xs uppercase tracking-wider font-semibold text-muted-foreground mb-1"><?php echo esc_html( $lbl_date ); ?></span><?php endif; ?>
                        <strong class="text-foreground text-base sm:text-lg font-bold"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></strong>
                    </div>

                    <div class="flex flex-col pt-3 md:pt-0 md:pl-6">
                        <?php if ( $lbl_total !== '' ) : ?><span class="text-xs uppercase tracking-wider font-semibold text-muted-foreground mb-1"><?php echo esc_html( $lbl_total ); ?></span><?php endif; ?>
                        <strong class="text-primary text-xl sm:text-2xl font-bold"><?php echo wp_kses_post( $order_total ); ?></strong>
                    </div>

                    <div class="flex flex-col pt-3 md:pt-0 md:pl-6">
                        <?php if ( $lbl_payment !== '' ) : ?><span class="text-xs uppercase tracking-wider font-semibold text-muted-foreground mb-1"><?php echo esc_html( $lbl_payment ); ?></span><?php endif; ?>
                        <strong class="text-foreground text-sm sm:text-base font-bold leading-tight"><?php echo wp_kses_post( $order->get_payment_method_title() ); ?></strong>
                    </div>
                </div>

                <?php if ( $order->get_billing_email() ) : ?>
                    <div class="mt-5 pt-4 border-t border-border/60 flex flex-wrap items-center justify-between text-xs sm:text-sm text-muted-foreground gap-2">
                        <div>
                            <?php if ( $lbl_sent !== '' ) : ?><span><?php echo esc_html( $lbl_sent ); ?> </span><?php endif; ?>
                            <strong class="text-foreground"><?php echo esc_html( $order->get_billing_email() ); ?></strong>
                        </div>
                        <?php if ( $lbl_invoice !== '' ) : ?>
                        <span class="inline-flex items-center gap-1.5 text-success font-medium">
                            <svg class="w-4 h-4 text-success" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <?php echo esc_html( $lbl_invoice ); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ( $is_bacs ) : ?>
                <?php if ( $show_card ) : ?>
                <!-- Bank Transfer Card -->
                <div class="bg-gradient-to-b from-[#FAF5E8]/60 to-[#FFFDF9] border border-[#EAB308]/40 rounded-3xl p-6 sm:p-8 shadow-sm mb-8 relative overflow-hidden">
                    <!-- Brand Top Bar -->
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-5 mb-6 border-b border-[#EAB308]/30">
                        <div class="flex items-center gap-3">
                            <!-- Bank logo badge (image from Theme Settings, bundled diamond as fallback) -->
                            <div class="w-11 h-11 rounded-xl bg-[#FFCC00] flex items-center justify-center shadow-xs border border-border">
                                <?php $bank_logo_url = kmg_option_image_url( 'thankyou_bank_logo' ); ?>
                                <?php if ( $bank_logo_url !== '' ) : ?>
                                    <img src="<?php echo esc_url( $bank_logo_url ); ?>" alt="<?php echo esc_attr( $bacs_bank ); ?>" class="w-6 h-6 object-contain" />
                                <?php else : ?>
                                    <svg class="w-6 h-6 text-[#1A1A1A]" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2L2 12l10 10 10-10L12 2zm0 4.2L17.8 12 12 17.8 6.2 12 12 6.2z"/>
                                    </svg>
                                <?php endif; ?>
                            </div>
                            <?php if ( $show_head_txt || $bank_subtitle !== '' ) : ?>
                            <div>
                                <?php if ( $show_head_txt ) : ?>
                                <div class="flex items-center gap-2">
                                    <?php if ( $bacs_bank !== '' ) : ?>
                                        <h2 class="font-heading text-lg sm:text-xl font-bold text-[#1A1A1A] leading-tight"><?php echo esc_html( $bacs_bank ); ?></h2>
                                    <?php endif; ?>
                                    <?php if ( $bank_badge !== '' ) : ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#FFCC00]/40 text-[#854D0E] border border-[#EAB308]/40"><?php echo esc_html( $bank_badge ); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                                <?php if ( $bank_subtitle !== '' ) : ?>
                                    <p class="text-xs text-muted-foreground"><?php echo esc_html( $bank_subtitle ); ?></p>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="text-right">
                            <?php if ( $bank_amount !== '' ) : ?><span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block"><?php echo esc_html( $bank_amount ); ?></span><?php endif; ?>
                            <span class="text-2xl sm:text-3xl font-bold text-foreground font-heading"><?php echo wp_kses_post( $order_total ); ?></span>
                        </div>
                    </div>

                    <?php if ( $show_grid ) : ?>
                    <!-- Interactive Banking Fields Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 <?php echo $show_ref ? 'mb-6' : ''; ?>">

                        <?php if ( $bacs_name !== '' ) : ?>
                        <!-- Account Name -->
                        <div class="bg-white/90 border border-border/80 rounded-2xl p-4 flex items-center justify-between gap-3 shadow-xs hover:border-primary/50 transition-colors">
                            <div>
                                <?php if ( $lbl_name !== '' ) : ?><span class="text-[11px] uppercase tracking-wider font-bold text-muted-foreground block mb-0.5"><?php echo esc_html( $lbl_name ); ?></span><?php endif; ?>
                                <span class="text-base sm:text-lg font-bold text-foreground select-all"><?php echo esc_html( $bacs_name ); ?></span>
                            </div>
                            <?php if ( $copy_label !== '' ) : ?>
                            <button type="button" onclick="copyValue('<?php echo esc_js( $bacs_name ); ?>', this)" class="copy-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-border text-xs font-bold text-foreground bg-muted/40 hover:bg-muted transition-all active:scale-95 cursor-pointer">
                                <?php echo $copy_icon; ?>
                                <span><?php echo esc_html( $copy_label ); ?></span>
                            </button>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <?php if ( $bacs_bank !== '' ) : ?>
                        <!-- Bank Name -->
                        <div class="bg-white/90 border border-border/80 rounded-2xl p-4 flex items-center justify-between gap-3 shadow-xs">
                            <div>
                                <?php if ( $lbl_bank !== '' ) : ?><span class="text-[11px] uppercase tracking-wider font-bold text-muted-foreground block mb-0.5"><?php echo esc_html( $lbl_bank ); ?></span><?php endif; ?>
                                <span class="text-base sm:text-lg font-bold text-foreground"><?php echo esc_html( $bacs_bank ); ?></span>
                            </div>
                            <?php if ( trim( $bank['country'] ) !== '' ) : ?>
                                <span class="text-xs font-semibold text-muted-foreground px-2.5 py-1 bg-muted/40 rounded-lg"><?php echo esc_html( trim( $bank['country'] ) ); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <?php if ( $bacs_bsb !== '' ) : ?>
                        <!-- BSB -->
                        <div class="bg-white/90 border border-border/80 rounded-2xl p-4 flex items-center justify-between gap-3 shadow-xs hover:border-primary/50 transition-colors">
                            <div>
                                <?php if ( $lbl_bsb !== '' ) : ?><span class="text-[11px] uppercase tracking-wider font-bold text-muted-foreground block mb-0.5"><?php echo esc_html( $lbl_bsb ); ?></span><?php endif; ?>
                                <span class="text-xl sm:text-2xl font-mono font-bold text-foreground tracking-wider select-all"><?php echo esc_html( $bacs_bsb ); ?></span>
                            </div>
                            <?php if ( $copy_label !== '' ) : ?>
                            <button type="button" onclick="copyValue('<?php echo esc_js( str_replace(' ', '', $bacs_bsb) ); ?>', this)" class="copy-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-border text-xs font-bold text-foreground bg-muted/40 hover:bg-muted transition-all active:scale-95 cursor-pointer">
                                <?php echo $copy_icon; ?>
                                <span><?php echo esc_html( $copy_label ); ?></span>
                            </button>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <?php if ( $bacs_acc !== '' ) : ?>
                        <!-- Account Number -->
                        <div class="bg-white/90 border border-border/80 rounded-2xl p-4 flex items-center justify-between gap-3 shadow-xs hover:border-primary/50 transition-colors">
                            <div>
                                <?php if ( $lbl_acc !== '' ) : ?><span class="text-[11px] uppercase tracking-wider font-bold text-muted-foreground block mb-0.5"><?php echo esc_html( $lbl_acc ); ?></span><?php endif; ?>
                                <span class="text-xl sm:text-2xl font-mono font-bold text-foreground tracking-wider select-all"><?php echo esc_html( $bacs_acc ); ?></span>
                            </div>
                            <?php if ( $copy_label !== '' ) : ?>
                            <button type="button" onclick="copyValue('<?php echo esc_js( $bacs_acc ); ?>', this)" class="copy-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-border text-xs font-bold text-foreground bg-muted/40 hover:bg-muted transition-all active:scale-95 cursor-pointer">
                                <?php echo $copy_icon; ?>
                                <span><?php echo esc_html( $copy_label ); ?></span>
                            </button>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <?php if ( $bacs_payid !== '' ) : ?>
                        <!-- PayID -->
                        <div class="bg-white/90 border border-border/80 rounded-2xl p-4 flex items-center justify-between gap-3 shadow-xs hover:border-primary/50 transition-colors sm:col-span-2">
                            <div>
                                <?php if ( $lbl_payid !== '' ) : ?><span class="text-[11px] uppercase tracking-wider font-bold block mb-0.5 text-[#D97706]" style="color: #d97706;"><?php echo esc_html( $lbl_payid ); ?></span><?php endif; ?>
                                <span class="text-base sm:text-lg font-mono font-bold text-foreground select-all"><?php echo esc_html( $bacs_payid ); ?></span>
                            </div>
                            <?php if ( $copy_label !== '' ) : ?>
                            <button type="button" onclick="copyValue('<?php echo esc_js( $bacs_payid ); ?>', this)" class="copy-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-border text-xs font-bold text-foreground bg-muted/40 hover:bg-muted transition-all active:scale-95 cursor-pointer">
                                <?php echo $copy_icon; ?>
                                <span><?php echo esc_html( $copy_label ); ?></span>
                            </button>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                    </div>
                    <?php endif; ?>

                    <?php if ( $show_ref ) : ?>
                    <!-- Transfer Reference Warning Box -->
                    <div class="bg-white/95 border border-[#EAB308]/60 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <?php if ( $ref_has_text ) : ?>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary-soft text-primary flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <div>
                                <?php if ( $ref_heading !== '' ) : ?><span class="text-xs uppercase tracking-wider font-bold text-foreground block"><?php echo esc_html( $ref_heading ); ?></span><?php endif; ?>
                                <?php if ( $ref_has_body ) : ?>
                                <p class="text-sm text-foreground mb-0">
                                    <?php if ( $ref_prefix !== '' ) : ?><?php echo esc_html( $ref_prefix ); ?> <?php endif; ?><?php if ( $ref_display !== '' ) : ?><strong class="text-primary font-mono text-base font-bold"><?php echo esc_html( $ref_display ); ?></strong><?php endif; ?>
                                    <?php if ( $ref_note !== '' ) : ?><span class="block text-xs text-muted-foreground mt-0.5"><?php echo esc_html( $ref_note ); ?></span><?php endif; ?>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if ( $ref_has_btn ) : ?>
                        <button type="button" onclick="copyValue('<?php echo esc_js( $ref_copy_val ); ?>', this)" class="copy-btn inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl border border-primary/30 text-xs font-bold text-primary bg-primary-softer hover:bg-primary-soft transition-all active:scale-95 shrink-0 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            <span><?php echo esc_html( $ref_copy_lbl ); ?></span>
                        </button>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <?php if ( $show_steps ) : ?>
                <!-- 3-Step Next Steps Guide & Instant Send CTAs -->
                <div class="bg-[#F0F7FF] border border-[#BDE0FF] rounded-3xl p-6 sm:p-8 shadow-xs mb-8">
                    <?php if ( $steps_heading !== '' ) : ?>
                    <h3 class="font-heading text-lg sm:text-xl font-bold text-foreground mb-4 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-primary text-white text-xs flex items-center justify-center font-bold">!</span>
                        <?php echo esc_html( $steps_heading ); ?>
                    </h3>
                    <?php endif; ?>

                    <?php if ( $show_s1 || $show_s2 || $show_s3 ) : ?>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <?php if ( $show_s1 ) : ?>
                        <div class="bg-white/80 border border-blue-100 rounded-2xl p-4">
                            <div class="w-7 h-7 rounded-full bg-primary/10 text-primary font-bold text-xs flex items-center justify-center mb-2">1</div>
                            <?php if ( $s1_title !== '' ) : ?><h4 class="font-bold text-sm text-foreground mb-1"><?php echo esc_html( $s1_title ); ?></h4><?php endif; ?>
                            <?php if ( $s1_text !== '' ) : ?><p class="text-xs text-muted-foreground mb-0"><?php echo esc_html( $s1_text ); ?></p><?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <?php if ( $show_s2 ) : ?>
                        <div class="bg-white/80 border border-blue-100 rounded-2xl p-4">
                            <div class="w-7 h-7 rounded-full bg-primary/10 text-primary font-bold text-xs flex items-center justify-center mb-2">2</div>
                            <?php if ( $s2_title !== '' ) : ?><h4 class="font-bold text-sm text-foreground mb-1"><?php echo esc_html( $s2_title ); ?></h4><?php endif; ?>
                            <?php if ( $s2_plain !== '' ) : ?><p class="text-xs text-muted-foreground mb-0"><?php echo wp_kses_post( $s2_html ); ?></p><?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <?php if ( $show_s3 ) : ?>
                        <div class="bg-white/80 border border-blue-100 rounded-2xl p-4">
                            <div class="w-7 h-7 rounded-full bg-success-soft text-success font-bold text-xs flex items-center justify-center mb-2">3</div>
                            <?php if ( $s3_title !== '' ) : ?><h4 class="font-bold text-sm text-foreground mb-1"><?php echo esc_html( $s3_title ); ?></h4><?php endif; ?>
                            <?php if ( $s3_text !== '' ) : ?><p class="text-xs text-muted-foreground mb-0"><?php echo esc_html( $s3_text ); ?></p><?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <?php if ( $show_actions ) : ?>
                    <!-- Quick Action Buttons -->
                    <div class="pt-2 border-t border-blue-200/60 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <?php if ( $actions_intro !== '' ) : ?><p class="text-xs text-foreground/80 mb-0"><?php echo esc_html( $actions_intro ); ?></p><?php endif; ?>
                        <?php if ( $show_btns ) : ?>
                        <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
                            <?php if ( $email_btn !== '' ) : ?>
                            <a href="<?php echo esc_url( $mailto_url ); ?>" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-primary text-white text-xs sm:text-sm font-bold hover:bg-primary-dark transition-all shadow-xs hover:shadow-sm w-full sm:w-auto">
                                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <span><?php echo esc_html( $email_btn ); ?></span>
                            </a>
                            <?php endif; ?>
                            <?php if ( $show_wa ) : ?>
                            <a href="<?php echo esc_url( $wa_full_url ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full bg-[#25D366] text-white text-xs sm:text-sm font-bold hover:bg-[#1EBE5D] transition-all shadow-xs hover:shadow-sm w-full sm:w-auto">
                                <svg class="h-5 w-5 shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.67-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                <span><?php echo esc_html( $wa_btn ); ?></span>
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <?php if ( $show_ship ) : ?>
                <!-- Delivery Reassurance Card -->
                <div class="bg-card border border-border/80 rounded-2xl p-5 mb-8 flex flex-col sm:flex-row items-center gap-4 sm:gap-6 shadow-xs">
                    <div class="w-12 h-12 rounded-2xl bg-[#DC2626]/10 text-[#DC2626] flex items-center justify-center shrink-0">
                        <?php $shipping_icon_url = kmg_option_image_url( 'thankyou_shipping_icon' ); ?>
                        <?php if ( $shipping_icon_url !== '' ) : ?>
                            <img src="<?php echo esc_url( $shipping_icon_url ); ?>" alt="" class="w-7 h-7 object-contain" />
                        <?php else : ?>
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        <?php endif; ?>
                    </div>
                    <?php if ( $ship_heading !== '' || $ship_text !== '' ) : ?>
                    <div class="flex-1 text-center sm:text-left">
                        <?php if ( $ship_heading !== '' ) : ?><h4 class="font-heading font-bold text-foreground text-sm sm:text-base mb-1"><?php echo esc_html( $ship_heading ); ?></h4><?php endif; ?>
                        <?php if ( $ship_text !== '' ) : ?><p class="text-xs sm:text-sm text-muted-foreground mb-0"><?php echo esc_html( $ship_text ); ?></p><?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <?php if ( $ship_badge !== '' ) : ?>
                    <div class="shrink-0 text-center sm:text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-muted text-foreground"><?php echo esc_html( $ship_badge ); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            <?php endif; ?>

            <!-- WooCommerce Hook Outputs (Styled cleanly) -->
            <div class="thank-you-hooks-wrapper">
                <style>
                    /* Hide redundant duplicate plain BACS and old note */
                    .custom-bacs-details,
                    .woocommerce-bacs-bank-details,
                    .shipping-notice-thankyou { 
                        display: none !important; 
                    }
                    /* Modern order items table styling */
                    .woocommerce-order-details {
                        background: #FFFFFF;
                        border: 1px solid #E2E8F0;
                        border-radius: 1.5rem;
                        padding: 1.5rem;
                        margin-bottom: 2rem;
                        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
                    }
                    @media (min-width: 640px) {
                        .woocommerce-order-details { padding: 2rem; }
                    }
                    .woocommerce-order-details h2.woocommerce-order-details__title {
                        font-family: var(--font-heading, inherit);
                        font-size: 1.25rem !important;
                        font-weight: 800 !important;
                        color: #0F172A !important;
                        margin-top: 0 !important;
                        margin-bottom: 1.25rem !important;
                        padding-bottom: 1rem !important;
                        border-bottom: 1px solid #E2E8F0 !important;
                    }
                    .woocommerce-table--order-details {
                        width: 100% !important;
                        border-collapse: collapse !important;
                    }
                    .woocommerce-table--order-details th,
                    .woocommerce-table--order-details td {
                        padding: 0.875rem 0.5rem !important;
                        border-bottom: 1px solid #F1F5F9 !important;
                        font-size: 0.875rem !important;
                    }
                    .woocommerce-table--order-details tfoot th {
                        font-weight: 600 !important;
                        color: #64748B !important;
                        text-align: left !important;
                    }
                    .woocommerce-table--order-details tfoot td {
                        text-align: right !important;
                        font-weight: 700 !important;
                        color: #0F172A !important;
                    }
                    .woocommerce-customer-details {
                        width: 100% !important;
                        margin-top: 2rem !important;
                        margin-bottom: 2rem !important;
                    }
                    /* Customer addresses layout: Force 1 column on mobile, 2 columns on desktop */
                    .woocommerce .woocommerce-customer-details .col2-set,
                    .woocommerce-page .woocommerce-customer-details .col2-set,
                    .woocommerce-customer-details .col2-set,
                    .woocommerce-customer-details .woocommerce-columns--addresses,
                    section.woocommerce-columns--addresses {
                        display: flex !important;
                        flex-direction: column !important;
                        gap: 1.5rem !important;
                        width: 100% !important;
                    }
                    .woocommerce .woocommerce-customer-details .col-1,
                    .woocommerce .woocommerce-customer-details .col-2,
                    .woocommerce-page .woocommerce-customer-details .col-1,
                    .woocommerce-page .woocommerce-customer-details .col-2,
                    .woocommerce .col2-set .col-1,
                    .woocommerce .col2-set .col-2,
                    .woocommerce-page .col2-set .col-1,
                    .woocommerce-page .col2-set .col-2,
                    .woocommerce-customer-details .col-1,
                    .woocommerce-customer-details .col-2,
                    .woocommerce-customer-details .woocommerce-column,
                    div.woocommerce-column--billing-address,
                    div.woocommerce-column--shipping-address {
                        float: none !important;
                        width: 100% !important;
                        max-width: 100% !important;
                        flex: 1 1 100% !important;
                        box-sizing: border-box !important;
                        clear: both !important;
                    }
                    @media (max-width: 767px) {
                        .woocommerce-customer-details .col2-set,
                        .woocommerce-customer-details .woocommerce-columns--addresses,
                        section.woocommerce-columns--addresses {
                            display: flex !important;
                            flex-direction: column !important;
                            gap: 1.5rem !important;
                        }
                        .woocommerce-customer-details .col-1,
                        .woocommerce-customer-details .col-2,
                        div.woocommerce-column--billing-address,
                        div.woocommerce-column--shipping-address {
                            float: none !important;
                            width: 100% !important;
                            clear: both !important;
                            display: block !important;
                            margin-bottom: 1.5rem !important;
                        }
                    }
                    @media (min-width: 768px) {
                        .woocommerce .woocommerce-customer-details .col2-set,
                        .woocommerce-page .woocommerce-customer-details .col2-set,
                        .woocommerce-customer-details .col2-set,
                        .woocommerce-customer-details .woocommerce-columns--addresses,
                        section.woocommerce-columns--addresses {
                            display: grid !important;
                            grid-template-columns: 1fr 1fr !important;
                            gap: 1.5rem !important;
                        }
                        .woocommerce-customer-details .col-1,
                        .woocommerce-customer-details .col-2,
                        div.woocommerce-column--billing-address,
                        div.woocommerce-column--shipping-address {
                            margin-bottom: 0 !important;
                        }
                    }
                    .woocommerce-customer-details address {
                        display: block !important;
                        background: #FFFFFF !important;
                        border: 1px solid #E2E8F0 !important;
                        border-radius: 1.25rem !important;
                        padding: 1.5rem !important;
                        font-style: normal !important;
                        font-size: 0.9375rem !important;
                        line-height: 1.65 !important;
                        color: #334155 !important;
                        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04) !important;
                        width: 100% !important;
                        box-sizing: border-box !important;
                    }
                    .woocommerce-customer-details address p {
                        display: flex !important;
                        align-items: center !important;
                        gap: 0.5rem !important;
                        margin-top: 0.75rem !important;
                        margin-bottom: 0 !important;
                        color: #475569 !important;
                        font-size: 0.875rem !important;
                        word-break: break-all !important;
                    }
                    .woocommerce-customer-details h2.woocommerce-column__title {
                        font-family: var(--font-heading, inherit);
                        font-size: 1.125rem !important;
                        font-weight: 800 !important;
                        color: #0F172A !important;
                        margin-top: 0 !important;
                        margin-bottom: 0.75rem !important;
                        padding-bottom: 0.5rem !important;
                        border-bottom: 2px solid #E2E8F0 !important;
                    }
                </style>
                <?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
                <?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>
            </div>

            <!-- Return to Home CTA -->
            <?php
            $shop_label = $ty( 'thankyou_shop_button' );
            $shop_link  = kmg_resolve_link( $ty( 'thankyou_shop_url' ) );
            ?>
            <?php if ( $shop_label !== '' && $shop_link !== '' ) : ?>
            <div class="text-center mt-10 pt-6 border-t border-border/60">
                <a href="<?php echo esc_url( $shop_link ); ?>" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full border border-border text-foreground font-bold hover:bg-muted transition-all shadow-xs hover:shadow-sm text-sm">
                    <svg class="w-4 h-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span><?php echo esc_html( $shop_label ); ?></span>
                </a>
            </div>
            <?php endif; ?>

		<?php endif; ?>

	<?php else : ?>

		<?php wc_get_template( 'checkout/order-received.php', array( 'order' => false ) ); ?>

	<?php endif; ?>

</div>

<!-- Copy to Clipboard Interactive Script -->
<script>
function copyValue(text, btn) {
    if (!navigator.clipboard) {
        var textarea = document.createElement("textarea");
        textarea.value = text;
        document.body.appendChild(textarea);
        textarea.select();
        try {
            document.execCommand("copy");
            showCopied(btn);
        } catch (err) {}
        document.body.removeChild(textarea);
        return;
    }
    navigator.clipboard.writeText(text).then(function() {
        showCopied(btn);
    });
}

var copiedLabel = <?php echo wp_json_encode( trim( kmg_option_text( 'bank_copied_label' ) ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>;

function showCopied(btn) {
    var originalHTML = btn.innerHTML;
    btn.innerHTML = '<svg class="w-3.5 h-3.5 text-success inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>';
    if (copiedLabel) {
        var label = document.createElement('span');
        label.className = 'text-success font-bold';
        label.textContent = copiedLabel;
        btn.appendChild(label);
    }
    btn.classList.add('border-border', 'bg-success-soft');
    setTimeout(function() {
        btn.innerHTML = originalHTML;
        btn.classList.remove('border-border', 'bg-success-soft');
    }, 2000);
}
</script>
