<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'BPBFM_Deal' ) ) {
    class BPBFM_Deal {
        const SLUG = 'block-for-mailchimp-deal';

        const PARENT = 'edit.php?post_type=block-for-mailchimp';

        const END = '2026-12-07 23:59:59 UTC';

        const DISCOUNT = 45;

        const UP_TO = 0;

        const COUPON = 'BFCM2026';

        public static $hookSuffix = null;

        public function __construct() {
            add_action( 'admin_menu', [ $this, 'adminMenu' ], 20 );
        }

        public static function endTime() {
            return (int) strtotime( self::END );
        }

        public static function isActive() {
            if ( time() > self::endTime() ) {
                return false;
            }

            return ! ( function_exists( 'bpbfm_fs' ) && bpbfm_fs()->can_use_premium_code() );
        }

        public static function isUpTo() {
            return self::UP_TO > self::DISCOUNT;
        }

        public static function offText() {
            return self::isUpTo()
                /* translators: %d: Lifetime discount percentage. */
                ? sprintf( __( 'up to %d%%', 'block-for-mailchimp' ), self::UP_TO )
                /* translators: %d: Discount percentage. */
                : sprintf( __( '%d%%', 'block-for-mailchimp' ), self::DISCOUNT );
        }

        public static function url() {
            $base = false === strpos( self::PARENT, '.php' ) ? 'admin.php' : self::PARENT;

            return add_query_arg( 'page', self::SLUG, admin_url( $base ) );
        }

        public function adminMenu() {
            if ( ! self::isActive() ) {
                return;
            }

            $badge = self::isUpTo()
                /* translators: %d: Lifetime discount percentage. */
                ? sprintf( __( 'UP TO %d%%', 'block-for-mailchimp' ), self::UP_TO )
                /* translators: %d: Discount percentage. */
                : sprintf( __( '%d%% OFF', 'block-for-mailchimp' ), self::DISCOUNT );

            self::$hookSuffix = add_submenu_page(
                self::PARENT,
                __( 'Black Friday Deal', 'block-for-mailchimp' ),
                esc_html__( 'Black Friday', 'block-for-mailchimp' ) . ' <span style="display:inline-block;margin-left:2px;padding:0 5px;border-radius:9px;background:#7047eb;color:#fff;font-size:9px;font-weight:700;line-height:17px;vertical-align:1px;">' . esc_html( $badge ) . '</span>',
                'manage_options',
                self::SLUG,
                [ $this, 'renderPage' ]
            );
        }

        public function renderPage() {
            $info = [
                'version'      => BPBFM_PLUGIN_VERSION,
                'endTime'      => self::endTime() * 1000,
                'discount'     => self::DISCOUNT,
                'upTo'         => self::isUpTo() ? self::UP_TO : 0,
                'coupon'       => self::COUPON,
                'dashboardUrl' => admin_url( 'edit.php?post_type=block-for-mailchimp&page=mcb#/welcome' ),
            ];
            ?>
            <div id='mcbDeal' data-info='<?php echo esc_attr( wp_json_encode( $info ) ); ?>'></div>
            <?php
        }
    }
    new BPBFM_Deal();
}
