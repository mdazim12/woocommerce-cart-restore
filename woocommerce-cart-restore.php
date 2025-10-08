<?php
/**
 * Plugin Name:       WooCommerce Cart Selections Restore
 * Plugin URI:        https://example.com/
 * Description:       Saves product variations and addons to restore them when a user navigates back to the product page from the cart.
 * Version:           1.2.0
 * Author:            Your Name
 * Author URI:        https://example.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wc-cart-restore
 * Domain Path:       /languages
 * WC requires at least: 5.0
 * WC tested up to: 8.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Main plugin class
 */
final class WC_Cart_Restore_Plugin {

    private static $_instance = null;

    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        add_action( 'init', array( $this, 'init' ) );
    }

    public function init() {
        add_action('wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
        add_action('woocommerce_thankyou', array( $this, 'clear_selections_after_checkout' ) );

        if ( 'yes' === get_option( 'wcr_enable_edit_link', 'yes' ) ) {
            add_filter( 'woocommerce_cart_item_name', array( $this, 'add_edit_link_after_cart_item_name' ), 10, 2 );
        }

        add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this, 'add_settings_link' ) );
        add_filter( 'woocommerce_get_settings_pages', array( $this, 'add_settings_page' ) );
    }

    public function enqueue_scripts() {
        if (is_product() || is_cart()) {
            wp_enqueue_script(
                'cart-restore-selections',
                plugins_url( 'js/cart-restore.js', __FILE__ ),
                array('jquery'),
                '1.2.0',
                true
            );
        }
    }

    public function add_edit_link_after_cart_item_name( $product_name, $cart_item ) {
        $link_text = get_option( 'wcr_edit_link_text', __( 'Edit Product', 'wc-cart-restore' ) );
        if ( empty( $link_text ) ) {
            $link_text = __( 'Edit Product', 'wc-cart-restore' );
        }

        $product_permalink = get_permalink( $cart_item['product_id'] );
        $edit_link_url = add_query_arg( 'restore_selections', 'true', $product_permalink );
        $edit_link_html = ' <a href="' . esc_url( $edit_link_url ) . '" class="edit-product-link">(' . esc_html( $link_text ) . ')</a>';
        
        return $product_name . $edit_link_html;
    }

    public function add_settings_page( $settings ) {
        include_once( dirname( __FILE__ ) . '/includes/class-wc-cart-restore-settings.php' );
        $settings[] = new WC_Cart_Restore_Settings();
        return $settings;
    }
    
    public function add_settings_link( $links ) {
        $settings_link = '<a href="' . admin_url( 'admin.php?page=wc-settings&tab=cart_restore' ) . '">' . __( 'Settings', 'wc-cart-restore' ) . '</a>';
        array_unshift( $links, $settings_link );
        return $links;
    }
    
    public function clear_selections_after_checkout() {
        ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Object.keys(localStorage).forEach(key => {
                    if (key.startsWith('product_selections_')) {
                        localStorage.removeItem(key);
                    }
                });
            });
        </script>
        <?php
    }
}

WC_Cart_Restore_Plugin::instance();

add_action( 'before_woocommerce_init', function() {
    if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
    }
} );