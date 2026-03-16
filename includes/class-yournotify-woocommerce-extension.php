<?php
if (!defined('ABSPATH')) exit;
class Yournotify_WooCommerce_Extension {
    public function __construct() { add_action('woocommerce_thankyou', [$this, 'sync_order'], 10, 1); }
    public function sync_order($order_id) {
        if (!function_exists('wc_get_order')) return;
        $order = wc_get_order($order_id);
        if (!$order) return;
        $api_key = get_option('yournotify_api_key');
        if (!$api_key) return;
        $payload = ['email' => $order->get_billing_email(), 'telephone' => $order->get_billing_phone(), 'name' => trim($order->get_billing_first_name() . ' ' . $order->get_billing_last_name()), 'lists' => get_option('yournotify_list_id') ? [get_option('yournotify_list_id')] : [], 'attribs' => ['source' => 'woocommerce', 'order_id' => $order_id]];
        wp_remote_post('https://api.yournotify.com/contacts', ['headers' => ['Authorization' => 'Bearer ' . $api_key, 'Content-Type' => 'application/json'], 'body' => wp_json_encode($payload), 'timeout' => 30]);
    }
}
