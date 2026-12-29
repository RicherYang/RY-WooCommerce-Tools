<?php

defined('ABSPATH') or exit;

final class RY_SmilePay_Shipping_Meta_Box extends RY_WT_Meta_Box
{
    public static function add_meta_box($post_type, $data_object): void
    {
        if (in_array($post_type, ['shop_order', 'woocommerce_page_wc-orders'], true)) {
            $order = self::get_order_object($data_object);

            foreach ($order->get_items('shipping') as $shipping_item) {
                $shipping_method = RY_WT_WC_SmilePay_Shipping::instance()->get_order_support_shipping($shipping_item);
                if ($shipping_method) {
                    add_meta_box('ry-smilepay-shipping-info', __('SmilePay shipping info', 'ry-woocommerce-tools'), [__CLASS__, 'output'], $post_type, 'normal', 'default');
                    break;
                }
            }
        }
    }

    public static function output($data_object): void
    {
        self::load_nonce();

        include_once RY_WT_PLUGIN_DIR . 'woocommerce/shipping/smilepay/includes/shipping-list-table.php';

        $order = self::get_order_object($data_object);

        $list_table = new RY_SmilePay_Shipping_Info_List_Table();
        $list_table->prepare_items($order);
        $list_table->display_action('smilepay');
        $list_table->display();
    }
}
