<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Settings for Cart Restore
 */
class WC_Cart_Restore_Settings extends WC_Settings_Page {

    public function __construct() {
        $this->id    = 'cart_restore';
        $this->label = __( 'Cart Restore', 'wc-cart-restore' );
        parent::__construct();
    }

    public function get_settings( $current_section = '' ) {
        $settings = array(
            array(
                'title' => __( 'Cart Edit Link Settings', 'wc-cart-restore' ),
                'type'  => 'title',
                'desc'  => __( 'Control the display of the "Edit Product" link on the cart page.', 'wc-cart-restore' ),
                'id'    => 'wcr_options'
            ),
            array(
                'title'   => __( 'Enable Cart Edit Link', 'wc-cart-restore' ),
                'desc'    => __( 'Show an "Edit Product" link next to product names in the cart.', 'wc-cart-restore' ),
                'id'      => 'wcr_enable_edit_link',
                'type'    => 'checkbox',
                'default' => 'yes'
            ),
            array(
                'title'   => __( 'Edit Link Text', 'wc-cart-restore' ),
                'desc'    => __( 'Change the text for the edit link.', 'wc-cart-restore' ),
                'id'      => 'wcr_edit_link_text',
                'type'    => 'text',
                'default' => __( 'Edit Product', 'wc-cart-restore' ),
                'desc_tip'=> true,
            ),
            array(
                'type' => 'sectionend',
                'id'   => 'wcr_options'
            ),
        );
        return $settings;
    }
}