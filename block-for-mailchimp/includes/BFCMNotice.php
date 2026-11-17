<?php
/**
 * BFCM 2026 Banner & Admin Notice for Block for Mailchimp
 *
 * Handles the Black Friday / Cyber Monday 2026 promotion banner and notice.
 * Expiry: December 5, 2026.
 *
 * @package BlockForMailchimp
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'BPBFM_BFCM_Notice' ) ) {
    class BPBFM_BFCM_Notice {

        private static $instance = null;

        /**
         * End date for BFCM 2026 promotion (December 5, 2026 23:59:59 UTC).
         */
        const EXPIRY_TIMESTAMP = 1796515199;

        public static function get_instance() {
            if ( null === self::$instance ) {
                self::$instance = new self();
            }
            return self::$instance;
        }

        public function __construct() {
            add_action( 'all_admin_notices', [ $this, 'render_all_mailchimp_blocks_banner' ] );
            add_action( 'wp_ajax_bpbfm_dismiss_bfcm_notice', [ $this, 'ajax_dismiss' ] );
        }

        /**
         * Check if promotion is currently active and not dismissed.
         */
        public function is_active() {
            if ( time() > self::EXPIRY_TIMESTAMP ) {
                return false;
            }

            if ( get_user_meta( get_current_user_id(), 'bpbfm_bfcm_2026_dismissed', true ) ) {
                return false;
            }

            if ( function_exists( 'bpbfm_fs' ) && bpbfm_fs()->can_use_premium_code() ) {
                return false;
            }

            return true;
        }

        /**
         * AJAX handler to persist dismissal for the user.
         */
        public function ajax_dismiss() {
            check_ajax_referer( 'bpbfm_bfcm_dismiss_nonce', 'nonce' );

            if ( ! current_user_can( 'read' ) ) {
                wp_send_json_error( [ 'message' => 'Unauthorized' ] );
            }

            update_user_meta( get_current_user_id(), 'bpbfm_bfcm_2026_dismissed', 1 );
            wp_send_json_success();
        }

        /**
         * Render the BFCM banner on the All Mailchimp Blocks list page (edit.php?post_type=block-for-mailchimp).
         */
        public function render_all_mailchimp_blocks_banner() {
            global $pagenow;

            if ( 'edit.php' !== $pagenow || ! isset( $_GET['post_type'] ) || 'block-for-mailchimp' !== $_GET['post_type'] || isset( $_GET['page'] ) ) {
                return;
            }

            $screen = get_current_screen();
            if ( $screen && 'edit-block-for-mailchimp' !== $screen->id ) {
                return;
            }

            if ( ! $this->is_active() ) {
                return;
            }

            $nonce       = wp_create_nonce( 'bpbfm_bfcm_dismiss_nonce' );
            $pricing_url = 'https://bplugins.com/products/mailchimp-block/pricing/?utm_source=all_mailchimp_blocks&utm_medium=bfcm_banner&utm_campaign=bfcm2026';
            ?>
            <div id="mcbBfcmBannerWrap" style="display:none;">
                <style>
                    /* ===== BFCM Banner: Full-width with 20px right gap ===== */
                    #mcbBfcmBannerWrap {
                        display: none;
                        width: 100%;
                        box-sizing: border-box;
                        padding-right: 20px;
                        margin: 0;
                        clear: both;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmBanner {
                        display: flex;
                        align-items: stretch;
                        background: #ffffff;
                        border: 1px solid #d1e1fb;
                        border-left: none;
                        border-radius: 0;
                        box-shadow: 0 2px 12px rgba(20, 110, 245, 0.08);
                        margin: 0;
                        width: 100%;
                        overflow: hidden;
                        position: relative;
                        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
                        box-sizing: border-box;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmBanner * {
                        box-sizing: border-box;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmRibbon {
                        background: linear-gradient(135deg, #EEF4FF 0%, #E3EDFE 50%, #D7E5FD 100%);
                        border-right: 1px solid #d1e1fb;
                        padding: 12px 18px;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                        min-width: 140px;
                        flex-shrink: 0;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmRibbonIconWrap {
                        width: 44px;
                        height: 44px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmRibbonIcon,
                    #mcbBfcmBannerWrap .mcbBfcmRibbonIconWrap svg {
                        width: 100%;
                        height: 100%;
                        display: block;
                        object-fit: contain;
                        filter: drop-shadow(0 4px 10px rgba(20, 110, 245, 0.25));
                    }
                    #mcbBfcmBannerWrap .mcbBfcmRibbonTitle {
                        color: #001737;
                        font-size: 10px;
                        font-weight: 800;
                        letter-spacing: 0.8px;
                        margin-top: 6px;
                        text-transform: uppercase;
                        text-align: center;
                        line-height: 1.2;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmContent {
                        flex: 1;
                        padding: 12px 20px;
                        display: flex;
                        flex-direction: column;
                        justify-content: center;
                        gap: 6px;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmHeaderRow {
                        display: flex;
                        align-items: center;
                        gap: 10px;
                        flex-wrap: wrap;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmTitle {
                        margin: 0;
                        font-size: 15px;
                        font-weight: 700;
                        color: #070127;
                        line-height: 1.3;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmDesc {
                        margin: 3px 0 8px 0;
                        font-size: 12px;
                        line-height: 1.5;
                        color: #4b5563;
                        max-width: 950px;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmFeaturesRow {
                        display: flex;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 16px;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmFeatureItem {
                        display: inline-flex;
                        align-items: center;
                        gap: 5px;
                        font-size: 12px;
                        color: #4b5563;
                        font-weight: 500;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmCheckmark {
                        color: #070127;
                        font-weight: 700;
                        font-size: 12px;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmAction {
                        display: flex;
                        align-items: center;
                        padding-right: 22px;
                        padding-left: 10px;
                        position: relative;
                        flex-shrink: 0;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmCloseBtn {
                        position: absolute;
                        top: 8px;
                        right: 10px;
                        background: transparent;
                        border: none;
                        cursor: pointer;
                        color: #0b4ec2;
                        font-size: 18px;
                        line-height: 1;
                        padding: 2px 6px;
                        border-radius: 4px;
                        transition: color 0.15s ease, background 0.15s ease;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmCloseBtn:hover {
                        color: #00378b;
                        background: rgba(11, 78, 194, 0.1);
                    }
                    #mcbBfcmBannerWrap .mcbBfcmCtaBtn {
                        margin-right: 20px;
                        background: #e3edfe;
                        color: #0b4ec2 !important;
                        text-decoration: none !important;
                        font-size: 13px;
                        font-weight: 600;
                        padding: 9px 18px;
                        border-radius: 6px;
                        display: inline-flex;
                        align-items: center;
                        gap: 6px;
                        transition: all 0.2s ease;
                        box-shadow: none !important;
                        border: 1px solid rgba(11, 78, 194, 0.25);
                        white-space: nowrap;
                    }
                    #mcbBfcmBannerWrap .mcbBfcmCtaBtn:hover {
                        background: #d2e3fc;
                        color: #00378b !important;
                        transform: translateY(-1px);
                    }
                    @media (max-width: 900px) {
                        #mcbBfcmBannerWrap { padding-right: 12px; }
                        #mcbBfcmBannerWrap .mcbBfcmBanner { flex-direction: column; border-left: 1px solid #d1e1fb; }
                        #mcbBfcmBannerWrap .mcbBfcmRibbon { width: 100%; flex-direction: row; gap: 12px; padding: 8px 16px; border-right: none; border-bottom: 1px solid #d1e1fb; }
                        #mcbBfcmBannerWrap .mcbBfcmContent { padding: 12px 16px; }
                        #mcbBfcmBannerWrap .mcbBfcmAction { padding: 0 16px 12px; justify-content: flex-start; }
                        #mcbBfcmBannerWrap .mcbBfcmCloseBtn { top: 8px; right: 8px; }
                    }
                </style>
                <div class="mcbBfcmBanner">
                    <div class="mcbBfcmRibbon">
                        <div class="mcbBfcmRibbonIconWrap">
                            <?php echo $this->get_logo_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>
                        <span class="mcbBfcmRibbonTitle">MAILCHIMP BLOCK</span>
                    </div>

                    <div class="mcbBfcmContent">
                        <div class="mcbBfcmHeaderRow">
                            <h3 class="mcbBfcmTitle"><?php esc_html_e( "Mailchimp Block's Biggest Black Friday Sale is Live – Up to 45% OFF!", 'block-for-mailchimp' ); ?></h3>
                        </div>

                        <p class="mcbBfcmDesc"><?php esc_html_e( 'The biggest deal of the year just arrived early! This is your once-a-year opportunity to upgrade to Mailchimp Block Pro at an exclusive price. Unlock 10+ ready-made themes, auto-popup forms, pattern library, and everything you need to grow your subscriber list!', 'block-for-mailchimp' ); ?></p>

                        <div class="mcbBfcmFeaturesRow">
                            <span class="mcbBfcmFeatureItem"><span class="mcbBfcmCheckmark">✓</span> <?php esc_html_e( '10+ Ready-Made Themes', 'block-for-mailchimp' ); ?></span>
                            <span class="mcbBfcmFeatureItem"><span class="mcbBfcmCheckmark">✓</span> <?php esc_html_e( 'Auto-Popup Forms', 'block-for-mailchimp' ); ?></span>
                            <span class="mcbBfcmFeatureItem"><span class="mcbBfcmCheckmark">✓</span> <?php esc_html_e( 'Shortcode Support', 'block-for-mailchimp' ); ?></span>
                            <span class="mcbBfcmFeatureItem"><span class="mcbBfcmCheckmark">✓</span> <?php esc_html_e( 'Form Pattern Library', 'block-for-mailchimp' ); ?></span>
                        </div>
                    </div>

                    <div class="mcbBfcmAction">
                        <button type="button" class="mcbBfcmCloseBtn" id="mcbBfcmCloseBtn" aria-label="Dismiss banner" title="Dismiss">&times;</button>
                        <a href="<?php echo esc_url( $pricing_url ); ?>" target="_blank" rel="noopener noreferrer" class="mcbBfcmCtaBtn">
                            <?php esc_html_e( 'Unlock PRO Features →', 'block-for-mailchimp' ); ?>
                        </a>
                    </div>
                </div>
            </div>
            <script>
            (function($) {
                $(document).ready(function() {
                    if (localStorage.getItem('bpbfm_bfcm_2026_dismissed')) {
                        return;
                    }

                    $('#mcbBfcmBannerWrap').show();

                    $('#mcbBfcmCloseBtn').on('click', function(e) {
                        e.preventDefault();
                        $('#mcbBfcmBannerWrap').slideUp(200, function() {
                            $(this).remove();
                        });
                        localStorage.setItem('bpbfm_bfcm_2026_dismissed', '1');
                        $.post(ajaxurl, {
                            action: 'bpbfm_dismiss_bfcm_notice',
                            nonce: '<?php echo esc_js( $nonce ); ?>'
                        });
                    });
                });
            })(jQuery);
            </script>
            <?php
        }

        /**
         * Return official WordPress.org blue squircle logo SVG markup
         *
         * @return string
         */
        private function get_logo_svg() {
            return '<svg class="mcbBfcmRibbonIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="44" height="44" role="img" aria-label="Mailchimp Block">' .
                '<defs>' .
                    '<linearGradient id="bfmbNoticeTile" x1="0" y1="0" x2="1" y2="1">' .
                        '<stop offset="0" stop-color="#146ef5"/>' .
                        '<stop offset="1" stop-color="#001737"/>' .
                    '</linearGradient>' .
                    '<linearGradient id="bfmbNoticeBtn" x1="0" y1="0" x2="1" y2="1">' .
                        '<stop offset="0" stop-color="#3b8bff"/>' .
                        '<stop offset="1" stop-color="#0a3fb0"/>' .
                    '</linearGradient>' .
                    '<linearGradient id="bfmbNoticeCheck" x1="0" y1="0" x2="1" y2="1">' .
                        '<stop offset="0" stop-color="#34d67a"/>' .
                        '<stop offset="1" stop-color="#12a150"/>' .
                    '</linearGradient>' .
                    '<radialGradient id="bfmbNoticeGlow" cx="0.5" cy="0.4" r="0.6">' .
                        '<stop offset="0" stop-color="#ffffff" stop-opacity="0.3"/>' .
                        '<stop offset="1" stop-color="#ffffff" stop-opacity="0"/>' .
                    '</radialGradient>' .
                    '<clipPath id="bfmbNoticeTileClip"><rect x="0" y="0" width="256" height="256" rx="56"/></clipPath>' .
                    '<style>' .
                        '.bfmb-n-d1,.bfmb-n-d2,.bfmb-n-d3,.bfmb-n-d4 { animation: bfmb-n-dot 3.6s steps(1) infinite; }' .
                        '.bfmb-n-d2 { animation-name: bfmb-n-dot2; }' .
                        '.bfmb-n-d3 { animation-name: bfmb-n-dot3; }' .
                        '.bfmb-n-d4 { animation-name: bfmb-n-dot4; }' .
                        '.bfmb-n-caret { animation: bfmb-n-caret 3.6s steps(1) infinite; }' .
                        '.bfmb-n-btn { transform-box: fill-box; transform-origin: center; animation: bfmb-n-btn 3.6s ease-in-out infinite; }' .
                        '.bfmb-n-check { transform-box: fill-box; transform-origin: center; animation: bfmb-n-check 3.6s ease-out infinite; }' .
                        '@keyframes bfmb-n-dot  { 0%,7% {opacity:0;} 12%,88% {opacity:1;} 92%,100% {opacity:0;} }' .
                        '@keyframes bfmb-n-dot2 { 0%,13% {opacity:0;} 18%,88% {opacity:1;} 92%,100% {opacity:0;} }' .
                        '@keyframes bfmb-n-dot3 { 0%,19% {opacity:0;} 24%,88% {opacity:1;} 92%,100% {opacity:0;} }' .
                        '@keyframes bfmb-n-dot4 { 0%,25% {opacity:0;} 30%,88% {opacity:1;} 92%,100% {opacity:0;} }' .
                        '@keyframes bfmb-n-caret { 0%,32% {opacity:1;} 33%,100% {opacity:0;} }' .
                        '@keyframes bfmb-n-btn { 0%,44% { transform: scale(1); } 50% { transform: scale(0.93); } 56%,100% { transform: scale(1); } }' .
                        '@keyframes bfmb-n-check { 0%,54% { transform: scale(0); opacity: 0; } 62% { transform: scale(1.18); opacity: 1; } 68%,86% { transform: scale(1); opacity: 1; } 93%,100% { transform: scale(0); opacity: 0; } }' .
                        '@media (prefers-reduced-motion: reduce) { .bfmb-n-d1,.bfmb-n-d2,.bfmb-n-d3,.bfmb-n-d4 { animation: none; opacity: 1; } .bfmb-n-caret { animation: none; opacity: 0; } .bfmb-n-btn { animation: none; } .bfmb-n-check { animation: none; opacity: 1; transform: none; } }' .
                    '</style>' .
                '</defs>' .
                '<g clip-path="url(#bfmbNoticeTileClip)">' .
                    '<rect x="0" y="0" width="256" height="256" fill="url(#bfmbNoticeTile)"/>' .
                    '<circle cx="60" cy="46" r="120" fill="#ffffff" opacity="0.08"/>' .
                    '<circle cx="128" cy="120" r="110" fill="url(#bfmbNoticeGlow)"/>' .
                '</g>' .
                '<rect x="44" y="50" width="168" height="156" rx="24" fill="#ffffff" opacity="0.14"/>' .
                '<rect x="44" y="50" width="168" height="156" rx="24" fill="none" stroke="#ffffff" stroke-opacity="0.4" stroke-width="1.5"/>' .
                '<rect x="56" y="62" width="144" height="132" rx="16" fill="#ffffff" opacity="0.95"/>' .
                '<g>' .
                    '<rect x="70" y="78" width="26" height="18" rx="4" fill="none" stroke="#146ef5" stroke-width="3"/>' .
                    '<path d="M71 81 L83 90 L95 81" fill="none" stroke="#146ef5" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>' .
                    '<rect x="104" y="80" width="60" height="7" rx="3.5" fill="#001737"/>' .
                    '<rect x="104" y="91" width="40" height="5" rx="2.5" fill="#9db4d6"/>' .
                '</g>' .
                '<rect x="70" y="116" width="116" height="30" rx="9" fill="#eef3ff" stroke="#146ef5" stroke-width="2"/>' .
                '<g>' .
                    '<circle class="bfmb-n-d1" cx="82" cy="131" r="4" fill="#3663a8"/>' .
                    '<circle class="bfmb-n-d2" cx="94" cy="131" r="4" fill="#3663a8"/>' .
                    '<circle class="bfmb-n-d3" cx="106" cy="131" r="4" fill="#3663a8"/>' .
                    '<circle class="bfmb-n-d4" cx="118" cy="131" r="4" fill="#3663a8"/>' .
                    '<rect class="bfmb-n-caret" x="128" y="123" width="2.5" height="16" rx="1.2" fill="#146ef5"/>' .
                '</g>' .
                '<g class="bfmb-n-btn">' .
                    '<rect x="70" y="156" width="116" height="30" rx="9" fill="url(#bfmbNoticeBtn)"/>' .
                    '<rect x="98" y="169" width="46" height="5" rx="2.5" fill="#ffffff"/>' .
                    '<path d="M150 171 L158 171 M154 167 L158 171 L154 175" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>' .
                '</g>' .
                '<g class="bfmb-n-check">' .
                    '<circle cx="128" cy="171" r="22" fill="url(#bfmbNoticeCheck)"/>' .
                    '<path d="M118 171 L125 179 L139 163" fill="none" stroke="#ffffff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>' .
                '</g>' .
            '</svg>';
        }
    }

    BPBFM_BFCM_Notice::get_instance();
}

