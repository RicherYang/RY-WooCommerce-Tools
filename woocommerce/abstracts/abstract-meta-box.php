<?php

defined('ABSPATH') or exit;

abstract class RY_WT_Meta_Box
{
    protected static function get_order_object($data_object)
    {
        if ($data_object instanceof WP_Post) {
            return wc_get_order($data_object->ID);
        }

        if ($data_object instanceof WC_Order) {
            return $data_object;
        }

        if (is_int($data_object)) {
            return wc_get_order($data_object);
        }

        return false;
    }

    protected static function load_nonce()
    {
        wp_localize_script('ry-admin-shipping', 'RyAdminShippingParams', [
            '_nonce' => [
                'get' => wp_create_nonce('get-shipping-note'),
                'delete' => wp_create_nonce('delete-shipping-info'),
                'smilepay' => wp_create_nonce('smilepay-shipping-no'),
            ],
            'i18n' => [
                'delete_shipping_info' => __('It only delete the information at website.', 'ry-woocommerce-tools'),
            ],
        ]);
    }
}
