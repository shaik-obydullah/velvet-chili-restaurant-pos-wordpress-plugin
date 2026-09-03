<?php
/**
 * Fired during plugin activation
 *
 * @package Velvet_Chili_Restaurant_POS
 * @since   1.0.0
 */
if (!defined('ABSPATH')) {
    exit;
}

class Velvet_Chili_Restaurant_POS_Activator
{
    public static function activate()
    {
        global $wpdb;

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $charset_collate = $wpdb->get_charset_collate();

        $table_categories = $wpdb->prefix . 'velvet_chili_categories';
        $table_products = $wpdb->prefix . 'velvet_chili_products';
        $table_customers = $wpdb->prefix . 'velvet_chili_customers';
        $table_stocks = $wpdb->prefix . 'velvet_chili_stocks';
        $table_stock_adjustments = $wpdb->prefix . 'velvet_chili_stock_adjustments';
        $table_sales = $wpdb->prefix . 'velvet_chili_sales';
        $table_sale_details = $wpdb->prefix . 'velvet_chili_sale_details';
        $table_accounting = $wpdb->prefix . 'velvet_chili_accounting';

        $sql_categories = "CREATE TABLE {$table_categories} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            status ENUM('active','inactive') DEFAULT 'active',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY unique_name (name)
        ) {$charset_collate};";

        $sql_products = "CREATE TABLE {$table_products} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            fk_category_id BIGINT(20) UNSIGNED NOT NULL,
            image VARCHAR(255) DEFAULT NULL,
            status ENUM('active','inactive') DEFAULT 'active',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY unique_name (name),
            KEY fk_category_id (fk_category_id)
        ) {$charset_collate};";

        $sql_customers = "CREATE TABLE {$table_customers} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            mobile VARCHAR(20) DEFAULT NULL,
            address VARCHAR(50) DEFAULT NULL,
            status ENUM('active','inactive') DEFAULT 'active',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) {$charset_collate};";

        $sql_stocks = "CREATE TABLE {$table_stocks} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            fk_product_id BIGINT(20) UNSIGNED NOT NULL,
            net_cost DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            sale_cost DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            quantity INT(11) NOT NULL DEFAULT 0,
            status ENUM('inStock','outStock','lowStock') DEFAULT 'inStock',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY fk_product_id (fk_product_id)
        ) {$charset_collate};";

        $sql_sales = "CREATE TABLE {$table_sales} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            fk_customer_id BIGINT(20) UNSIGNED DEFAULT NULL,
            invoice_id VARCHAR(30) DEFAULT NULL,
            net_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            vat_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            tax_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            shipping_cost DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            grand_total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            paid_amount DECIMAL(10,2) DEFAULT NULL,
            buy_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            sale_type ENUM('dineIn','takeAway','pickUp') DEFAULT 'dineIn',
            cooking_instructions TEXT DEFAULT NULL,
            status ENUM('saveSale','completed','canceled') DEFAULT 'completed',
            note TEXT DEFAULT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY fk_customer_id (fk_customer_id)
        ) {$charset_collate};";

        $sql_stock_adjustments = "CREATE TABLE {$table_stock_adjustments} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            fk_stock_id BIGINT(20) UNSIGNED NOT NULL,
            adjustment_type ENUM('increase','decrease') NOT NULL,
            quantity INT(11) NOT NULL,
            note TEXT DEFAULT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY fk_stock_id (fk_stock_id)
        ) {$charset_collate};";

        $sql_sale_details = "CREATE TABLE {$table_sale_details} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            fk_sale_id BIGINT(20) UNSIGNED NOT NULL,
            fk_product_id BIGINT(20) UNSIGNED NOT NULL,
            fk_stock_id BIGINT(20) UNSIGNED NOT NULL,
            product_name VARCHAR(255) NOT NULL,
            quantity INT(11) NOT NULL DEFAULT 1,
            unit_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            total_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY fk_sale_id (fk_sale_id),
            KEY fk_product_id (fk_product_id),
            KEY fk_stock_id (fk_stock_id)
        ) {$charset_collate};";

        $sql_accounting = "CREATE TABLE {$table_accounting} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            in_amount DECIMAL(10,2) DEFAULT NULL,
            out_amount DECIMAL(10,2) DEFAULT NULL,
            description TEXT DEFAULT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) {$charset_collate};";

        dbDelta($sql_categories);
        dbDelta($sql_products);
        dbDelta($sql_customers);
        dbDelta($sql_stocks);
        dbDelta($sql_sales);
        dbDelta($sql_stock_adjustments);
        dbDelta($sql_sale_details);
        dbDelta($sql_accounting);

        // Insert default categories only once
        $count = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$table_categories}");
        if ($count === 0) {
            $default_categories = [
                'Starter',
                'Main Dish',
                'Dessert',
                'Cold Drink',
                'Hot Drink',
                'Salad',
                'Vegetarian',
            ];

            foreach ($default_categories as $name) {
                $wpdb->insert(
                    $table_categories,
                    ['name' => $name, 'status' => 'active'],
                    ['%s', '%s']
                );
            }
        }

        update_option('vcrpos_version', VELVET_CHILI_VERSION);
        update_option('vcrpos_currency', 'USD');
        update_option('vcrpos_tax_rate', '0');
        update_option('vcrpos_vat_rate', '0');

        self::setup_roles_and_caps();

        flush_rewrite_rules();
    }

    /**
     * Register custom roles and grant POS capabilities.
     *
     * Capabilities used across the plugin:
     * - vcrpos_view_dashboard
     * - vcrpos_manage_products  (categories, products, stocks, stock adjustments)
     * - vcrpos_manage_customers
     * - vcrpos_manage_sales     (POS, sales, accounting)
     * - vcrpos_manage_settings
     */
    private static function setup_roles_and_caps()
    {
        $manager_caps = array(
            'vcrpos_view_dashboard' => true,
            'vcrpos_manage_products' => true,
            'vcrpos_manage_customers' => true,
            'vcrpos_manage_sales' => true,
            'vcrpos_manage_settings' => true,
        );

        $cashier_caps = array(
            'vcrpos_view_dashboard' => true,
            'vcrpos_manage_products' => true,
            'vcrpos_manage_customers' => true,
            'vcrpos_manage_sales' => true,
        );

        // Set up the manager role with all POS capabilities.
        if (!get_role('restaurant_manager')) {
            add_role('restaurant_manager', __('Restaurant Manager', 'velvet-chili-restaurant-pos'), $manager_caps);
        } else {
            $role = get_role('restaurant_manager');
            foreach ($manager_caps as $cap => $grant) {
                $role->add_cap($cap);
            }
        }

        // Set up the cashier role (no settings access).
        if (!get_role('restaurant_cashier')) {
            add_role('restaurant_cashier', __('Restaurant Cashier', 'velvet-chili-restaurant-pos'), $cashier_caps);
        } else {
            $role = get_role('restaurant_cashier');
            foreach ($cashier_caps as $cap => $grant) {
                $role->add_cap($cap);
            }
        }

        // Grant all POS capabilities to administrators.
        if ($admin = get_role('administrator')) {
            foreach (array_merge($manager_caps, array('vcrpos_manage_settings' => true)) as $cap => $grant) {
                $admin->add_cap($cap);
            }
        }
    }
}