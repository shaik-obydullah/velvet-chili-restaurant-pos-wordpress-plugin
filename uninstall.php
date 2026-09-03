<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package Velvet_Chili_Restaurant_POS_Lite
 * @since   1.0.0
 */

// If uninstall.php is not called by WordPress, die
if (!defined('WP_UNINSTALL_PLUGIN')) {
    die;
}

global $wpdb;

// Delete plugin options
$vcrpos_options = array(
    'vcrpos_version',
    'vcrpos_currency',
    'vcrpos_tax_rate',
    'vcrpos_vat_rate',
    'vcrpos_shop_name',
    'vcrpos_shop_address',
    'vcrpos_shop_phone',
    'vcrpos_currency_position',
    'vcrpos_date_format',
    'vcrpos_settings',
);

// Drop all options in a loop
foreach ($vcrpos_options as $vcrpos_option) {
    delete_option($vcrpos_option);
    delete_site_option($vcrpos_option);
}

$vcrpos_tables = array(
    'velvet_chili_categories',
    'velvet_chili_products',
    'velvet_chili_stocks',
    'velvet_chili_stock_adjustments',
    'velvet_chili_customers',
    'velvet_chili_sales',
    'velvet_chili_sale_details',
    'velvet_chili_accounting'
);

// Drop all tables in a loop
foreach ($vcrpos_tables as $vcrpos_table) {
    $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}$vcrpos_table");
}

// Clear any cached data that might be related
wp_cache_flush();