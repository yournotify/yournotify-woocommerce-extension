<?php
/**
 * Plugin Name: Yournotify WooCommerce Extension
 * Description: Sync WooCommerce customers and order events to Yournotify.
 * Version: 0.1.0
 * Author: Yournotify
 */
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/includes/class-yournotify-woocommerce-extension.php';
new Yournotify_WooCommerce_Extension();
