<?php

define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false); // keep false for production

/**
 * Point of Sales (POS)
 *
 * @package Velvet_Chili_Restaurant_POS
 * @since   1.0.0
 */
if (!defined('ABSPATH')) {
    exit;
}

class Velvet_Chili_Restaurant_POS
{
    const CACHE_GROUP = 'vcrpos_pos';
    const CACHE_EXPIRATION = 10 * MINUTE_IN_SECONDS;

    private $helpers;
    private $sales_table;
    private $sale_details_table;
    private $stocks_table;
    private $accounting_table;
    private $products_table;
    private $categories_table;
    private $customers_table;

    public function __construct()
    {
        global $wpdb;
        $this->helpers = new Velvet_Chili_Restaurant_POS_Helpers();

        $this->sales_table = $wpdb->prefix . 'velvet_chili_sales';
        $this->sale_details_table = $wpdb->prefix . 'velvet_chili_sale_details';
        $this->stocks_table = $wpdb->prefix . 'velvet_chili_stocks';
        $this->accounting_table = $wpdb->prefix . 'velvet_chili_accounting';
        $this->products_table = $wpdb->prefix . 'velvet_chili_products';
        $this->categories_table = $wpdb->prefix . 'velvet_chili_categories';
        $this->customers_table = $wpdb->prefix . 'velvet_chili_customers';

        add_action('wp_ajax_vcrpos_get_categories_for_pos', [$this, 'ajax_get_categories_for_pos']);
        add_action('wp_ajax_vcrpos_get_products_by_category', [$this, 'ajax_get_products_by_category']);
        add_action('wp_ajax_vcrpos_get_customers_for_pos', [$this, 'ajax_get_customers_for_pos']);
        add_action('wp_ajax_vcrpos_process_sale', [$this, 'ajax_process_sale']);
        add_action('wp_ajax_vcrpos_get_saved_sales', [$this, 'ajax_get_saved_sales']);
        add_action('wp_ajax_vcrpos_load_saved_sale', [$this, 'ajax_load_saved_sale']);
        add_action('wp_ajax_vcrpos_delete_saved_sale', [$this, 'ajax_delete_saved_sale']);
    }


    public function render_page()
    {
        $currency = $this->helpers->get_currency_symbol();
        ?>
<div class="wrap">
    <h1 class="wp-heading-inline"><?php esc_html_e('Point of Sale (POS)', 'velvet-chili-restaurant-pos'); ?></h1>
    <hr class="wp-header-end">

    <div class="row">
        <!-- Left Column: Categories and Stocks -->
        <div class="col-lg-8">
            <div class="row">
                <!-- Categories Section -->
                <div class="col-12 mb-4">
                    <div class="bg-light p-4 rounded shadow-sm">
                        <h3 class="mb-3 mt-1"><?php esc_html_e('Categories', 'velvet-chili-restaurant-pos'); ?>
                        </h3>
                        <div class="vcrpos-categories-list" id="vcrpos-categories-list">
                            <button class="btn btn-outline-primary active mr-2 mb-2" data-category="all">
                                <?php esc_html_e('All Stocks', 'velvet-chili-restaurant-pos'); ?>
                            </button>
                            <!-- Categories will be loaded via AJAX -->
                            <span class="spinner-border spinner-border-sm text-primary" role="status">
                                <span
                                    class="sr-only"><?php esc_html_e('Loading...', 'velvet-chili-restaurant-pos'); ?></span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Stocks Section -->
                <div class="col-12">
                    <div class="bg-light p-4 rounded shadow-sm">
                        <h3 class="mb-3"><?php esc_html_e('Stocks', 'velvet-chili-restaurant-pos'); ?></h3>
                        <div class="vcrpos-stocks-grid" id="vcrpos-stocks-grid">
                            <!-- Stocks will be loaded via AJAX -->
                            <div class="text-center py-5">
                                <div class="spinner-border text-primary" role="status">
                                    <span
                                        class="sr-only"><?php esc_html_e('Loading...', 'velvet-chili-restaurant-pos'); ?></span>
                                </div>
                                <p class="mt-2">
                                    <?php esc_html_e('Loading stocks...', 'velvet-chili-restaurant-pos'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Cart and Order Details -->
        <div class="col-lg-4">
            <div class="bg-light p-4 rounded shadow-sm">
                <!-- Customer -->
                <div class="form-group mb-3">
                    <label for="vcrpos-customer" class="form-label">
                        <?php esc_html_e('Customer:', 'velvet-chili-restaurant-pos'); ?>
                    </label>
                    <select id="vcrpos-customer" class="form-control">
                        <option value=""><?php esc_html_e('Walk-in Customer', 'velvet-chili-restaurant-pos'); ?>
                        </option>
                    </select>
                </div>

                <!-- Order Type Tabs -->
                <div class="pos-order-tabs mb-3">
                    <div class="pos-tab-buttons btn-group btn-group-toggle w-100 mb-3">
                        <label class="btn btn-outline-primary active">
                            <input type="radio" name="order-type" value="dineIn" checked>
                            <?php esc_html_e('Dine In', 'velvet-chili-restaurant-pos'); ?>
                        </label>
                        <label class="btn btn-outline-primary">
                            <input type="radio" name="order-type" value="takeAway">
                            <?php esc_html_e('Take Away', 'velvet-chili-restaurant-pos'); ?>
                        </label>
                        <label class="btn btn-outline-primary">
                            <input type="radio" name="order-type" value="pickup">
                            <?php esc_html_e('Pickup', 'velvet-chili-restaurant-pos'); ?>
                        </label>
                    </div>

                    <!-- Dine In Options -->
                    <div id="dineInOptions" class="pos-tab-content">
                        <div class="form-group mb-2">
                            <label
                                class="form-label"><?php esc_html_e('Table Number', 'velvet-chili-restaurant-pos'); ?></label>
                            <input type="text" id="table-number" class="form-control form-control-sm"
                                placeholder="<?php esc_attr_e('Enter table number', 'velvet-chili-restaurant-pos'); ?>">
                        </div>
                        <div class="form-group mb-0">
                            <label
                                class="form-label"><?php esc_html_e('Cooking Instructions', 'velvet-chili-restaurant-pos'); ?></label>
                            <textarea id="dinein-instructions" class="form-control form-control-sm" rows="2"
                                placeholder="<?php esc_attr_e('Add special cooking instructions...', 'velvet-chili-restaurant-pos'); ?>"></textarea>
                        </div>
                    </div>

                    <!-- Take Away Options -->
                    <div id="takeAwayOptions" class="pos-tab-content" style="display: none;">
                        <div class="form-group mb-2">
                            <label
                                class="form-label"><?php esc_html_e('Customer Name', 'velvet-chili-restaurant-pos'); ?></label>
                            <input type="text" id="takeaway-name" class="form-control form-control-sm"
                                placeholder="<?php esc_attr_e('Enter customer name', 'velvet-chili-restaurant-pos'); ?>">
                        </div>
                        <div class="form-group mb-2">
                            <label
                                class="form-label"><?php esc_html_e('Delivery Address', 'velvet-chili-restaurant-pos'); ?></label>
                            <textarea id="takeaway-address" class="form-control form-control-sm" rows="2"
                                placeholder="<?php esc_attr_e('Enter delivery address', 'velvet-chili-restaurant-pos'); ?>"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group mb-2">
                                    <label
                                        class="form-label"><?php esc_html_e('Email', 'velvet-chili-restaurant-pos'); ?></label>
                                    <input type="email" id="takeaway-email" class="form-control form-control-sm"
                                        placeholder="<?php esc_attr_e('Enter email address', 'velvet-chili-restaurant-pos'); ?>">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group mb-2">
                                    <label
                                        class="form-label"><?php esc_html_e('Mobile', 'velvet-chili-restaurant-pos'); ?></label>
                                    <input type="text" id="takeaway-mobile" class="form-control form-control-sm"
                                        placeholder="<?php esc_attr_e('Enter mobile number', 'velvet-chili-restaurant-pos'); ?>">
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label
                                class="form-label"><?php esc_html_e('Cooking Instructions', 'velvet-chili-restaurant-pos'); ?></label>
                            <textarea id="takeaway-instructions" class="form-control form-control-sm" rows="2"
                                placeholder="<?php esc_attr_e('Enter Cooking Instructions', 'velvet-chili-restaurant-pos'); ?>"></textarea>
                        </div>
                    </div>

                    <!-- Pickup Options -->
                    <div id="pickupOptions" class="pos-tab-content" style="display: none;">
                        <div class="form-group mb-2">
                            <label
                                class="form-label"><?php esc_html_e('Customer Name', 'velvet-chili-restaurant-pos'); ?></label>
                            <input type="text" id="pickup-name" class="form-control form-control-sm"
                                placeholder="<?php esc_attr_e('Enter customer name', 'velvet-chili-restaurant-pos'); ?>">
                        </div>
                        <div class="form-group mb-0">
                            <label
                                class="form-label"><?php esc_html_e('Mobile', 'velvet-chili-restaurant-pos'); ?></label>
                            <input type="tel" id="pickup-mobile" class="form-control form-control-sm"
                                placeholder="<?php esc_attr_e('Enter mobile number', 'velvet-chili-restaurant-pos'); ?>">
                        </div>
                    </div>
                </div>

                <!-- Cart Items -->
                <div class="mb-3">
                    <h4><?php esc_html_e('Cart', 'velvet-chili-restaurant-pos'); ?></h4>
                    <div class="vcrpos-cart-items" id="vcrpos-cart-items" style="max-height: 200px; overflow-y: auto;">
                        <div class="text-center py-3 text-muted">
                            <?php esc_html_e('Cart is empty', 'velvet-chili-restaurant-pos'); ?>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="mb-3">
                    <div class="bg-white p-3 rounded border">
                        <table class="table table-sm table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <td class="pl-0">
                                        <?php esc_html_e('Subtotal:', 'velvet-chili-restaurant-pos'); ?>
                                    </td>
                                    <td class="text-right pr-0 font-weight-bold" id="vcrpos-subtotal">
                                        <?php echo esc_html($this->helpers->format_currency(0)); ?></td>
                                </tr>
                                <tr>
                                    <td class="pl-0">
                                        <?php esc_html_e('Discount:', 'velvet-chili-restaurant-pos'); ?>
                                    </td>
                                    <td class="text-right pr-0">
                                        <input type="number" id="vcrpos-discount"
                                            class="form-control form-control-sm d-inline-block" value="0" min="0"
                                            step="0.01" style="width: 90px;">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="pl-0">
                                        <?php esc_html_e('Delivery:', 'velvet-chili-restaurant-pos'); ?>
                                    </td>
                                    <td class="text-right pr-0">
                                        <input type="number" id="vcrpos-delivery"
                                            class="form-control form-control-sm d-inline-block" value="0" min="0"
                                            step="0.01" style="width: 90px;">
                                    </td>
                                </tr>
                                <?php if ($this->helpers->is_tax_enabled()): ?>
                                <tr>
                                    <td class="pl-0"><?php esc_html_e('Tax:', 'velvet-chili-restaurant-pos'); ?>
                                    </td>
                                    <td class="text-right pr-0" id="vcrpos-tax">
                                        <?php echo esc_html($this->helpers->format_currency(0)); ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php if ($this->helpers->is_vat_enabled()): ?>
                                <tr>
                                    <td class="pl-0"><?php esc_html_e('VAT:', 'velvet-chili-restaurant-pos'); ?>
                                    </td>
                                    <td class="text-right pr-0" id="vcrpos-vat">
                                        <?php echo esc_html($this->helpers->format_currency(0)); ?></td>
                                </tr>
                                <?php endif; ?>
                                <tr class="border-top">
                                    <td class="pl-0 pt-2">
                                        <strong><?php esc_html_e('Total:', 'velvet-chili-restaurant-pos'); ?></strong>
                                    </td>
                                    <td class="text-right pr-0 pt-2"><strong id="vcrpos-grand-total"
                                            class="text-primary"><?php echo esc_html($this->helpers->format_currency(0)); ?></strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mb-3">
                    <div class="row">
                        <div class="col-4">
                            <button type="button" id="vcrpos-clear-cart" class="btn btn-outline-danger btn-block">
                                <?php esc_html_e('Clear', 'velvet-chili-restaurant-pos'); ?>
                            </button>
                        </div>
                        <div class="col-4">
                            <button type="button" id="vcrpos-save-sale" class="btn btn-outline-primary btn-block">
                                <?php esc_html_e('Save', 'velvet-chili-restaurant-pos'); ?>
                            </button>
                        </div>
                        <div class="col-4">
                            <button type="button" id="vcrpos-complete-sale" class="btn btn-primary btn-block">
                                <?php esc_html_e('Complete', 'velvet-chili-restaurant-pos'); ?>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="mb-3">
                    <label for="vcrpos-notes" class="form-label">
                        <?php esc_html_e('Notes:', 'velvet-chili-restaurant-pos'); ?>
                    </label>
                    <textarea id="vcrpos-notes" class="form-control form-control-sm" rows="2"
                        placeholder="<?php esc_attr_e('Add any notes here...', 'velvet-chili-restaurant-pos'); ?>"></textarea>
                </div>

                <!-- Saved Sales -->
                <div class="mt-3">
                    <h5 class="mb-2"><?php esc_html_e('Saved Sales', 'velvet-chili-restaurant-pos'); ?></h5>
                    <button type="button" id="vcrpos-load-saved" class="btn btn-outline-secondary btn-sm mb-2">
                        <?php esc_html_e('Refresh List', 'velvet-chili-restaurant-pos'); ?>
                    </button>
                    <div class="vcrpos-saved-list" id="vcrpos-saved-list" style="max-height: 150px; overflow-y: auto;">
                        <!-- Saved sales will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Current sale ID only (nonces are handled via JS object) -->
<input type="hidden" id="vcrpos-current-sale-id" value="">

<?php
    }

    /** Get categories for POS with caching */
    public function ajax_get_categories_for_pos()
    {
        check_ajax_referer('vcrpos_get_categories_for_pos', 'nonce');

        $cache_key = 'vcrpos_categories_pos';
        $categories = wp_cache_get($cache_key, self::CACHE_GROUP);
        $category_status = 'active';

        if (false === $categories) {
            global $wpdb;

            $categories = $wpdb->get_results($wpdb->prepare(
                "SELECT id, name 
            FROM {$this->categories_table} 
            WHERE status = %s 
            ORDER BY name ASC",
                $category_status
            ));

            wp_cache_set($cache_key, $categories, self::CACHE_GROUP, self::CACHE_EXPIRATION);
        }

        wp_send_json_success($categories);
    }
    
    /** Get customers for POS (no cache) */
    public function ajax_get_customers_for_pos()
    {
        check_ajax_referer('vcrpos_get_customers_for_pos', 'nonce');
        global $wpdb;
        $customer_status = 'active';

        $customers = $wpdb->get_results($wpdb->prepare(
            "SELECT id, name, email, mobile, address
        FROM {$this->customers_table} 
        WHERE status = %s 
        ORDER BY name ASC",
            $customer_status
        ));

        wp_send_json_success($customers);
    }

    /** Get products by category (no cache) */
    
    public function ajax_get_products_by_category()
    {
        check_ajax_referer('vcrpos_get_products_by_category', 'nonce');
        global $wpdb;

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized access');
        }

        $category_id = sanitize_text_field(wp_unslash($_GET['category_id'] ?? 'all'));
        $product_status = 'active';

        // Build query with placeholders
        $query = "SELECT p.id, p.name, p.image, s.sale_cost, s.quantity, s.status as stock_status
                FROM {$this->products_table} p 
                LEFT JOIN {$this->stocks_table} s ON p.id = s.fk_product_id 
                WHERE p.status = %s AND s.quantity > 0";
        $params = [$product_status];

        if ($category_id !== 'all') {
            $query .= " AND p.fk_category_id = %d";
            $params[] = absint($category_id);
        }
        $query .= " ORDER BY p.name ASC LIMIT 20";

        // Single prepare
        $products = $wpdb->get_results($wpdb->prepare($query, $params));

        // Check for SQL errors
        if ($wpdb->last_error) {
            wp_send_json_error('SQL Error: ' . $wpdb->last_error);
        }

        wp_send_json_success($products);
    }

    /** Get saved sales */
    public function ajax_get_saved_sales()
    {
        check_ajax_referer('vcrpos_get_saved_sales', 'nonce');
        global $wpdb;
        $sale_status = 'saveSale';

        $sales = $wpdb->get_results($wpdb->prepare(
            "SELECT s.id, s.invoice_id, s.grand_total, s.created_at,
               COALESCE(c.name, 'Walk-in') as customer_name
        FROM {$this->sales_table} s
        LEFT JOIN {$this->customers_table} c ON s.fk_customer_id = c.id
        WHERE s.status = %s
        ORDER BY s.created_at DESC
        LIMIT 20",
            $sale_status
        ));

        wp_send_json_success($sales);
    }

    /** Load saved sale details */
    public function ajax_load_saved_sale()
    {
        check_ajax_referer('vcrpos_load_saved_sale', 'nonce');
        global $wpdb;
        $sale_status = 'saveSale';

        $sale_id = intval($_GET['sale_id'] ?? 0);

        if (!$sale_id) {
            wp_send_json_error('Invalid sale ID');
        }

        // Get sale details
        $sale = $wpdb->get_row($wpdb->prepare("
            SELECT * FROM {$this->sales_table} WHERE id = %d AND status = '%s'
        ", $sale_id, $sale_status));

        if (!$sale) {
            wp_send_json_error('Saved sale not found');
        }

        // Get sale items with current stock
        $items = $wpdb->get_results($wpdb->prepare("
            SELECT sd.*, s.quantity as stock_quantity
            FROM {$this->sale_details_table} sd
            LEFT JOIN {$this->stocks_table} s ON sd.fk_product_id = s.fk_product_id
            WHERE sd.fk_sale_id = %d
        ", $sale_id));

        wp_send_json_success([
            'sale' => $sale,
            'items' => $items
        ]);
    }

    /** Delete saved sale */
    public function ajax_delete_saved_sale()
    {
        // Verify nonce
        check_ajax_referer('vcrpos_delete_saved_sale', 'nonce');

        global $wpdb;

        // Get sale ID to delete
        $sale_id = intval($_POST['sale_id'] ?? 0);

        if (!$sale_id) {
            wp_send_json_error([
                'message' => __('Invalid sale ID', 'velvet-chili-restaurant-pos')
            ]);
        }

        // Start transaction for data consistency
        $wpdb->query('START TRANSACTION');

        try {
            $sale_status = 'saveSale';

            // Check if sale exists and is in saved status
            $existing_sale = $wpdb->get_row($wpdb->prepare(
                "SELECT id, invoice_id FROM {$this->sales_table} 
             WHERE id = %d AND status = %s",
                $sale_id,
                $sale_status
            ));

            if (!$existing_sale) {
                throw new Exception(__('Saved sale not found or already processed', 'velvet-chili-restaurant-pos'));
            }

            // Delete sale details
            // First get sale items to restore stock if needed
            $sale_items = $wpdb->get_results($wpdb->prepare(
                "SELECT fk_product_id, quantity FROM {$this->sale_details_table} 
             WHERE fk_sale_id = %d",
                $sale_id
            ));

            // Restore stock quantities if this is a temporary saved sale
            foreach ($sale_items as $item) {
                $wpdb->query($wpdb->prepare(
                    "UPDATE {$this->stocks_table} 
                 SET quantity = quantity + %d 
                 WHERE fk_product_id = %d",
                    $item->quantity,
                    $item->fk_product_id
                ));
            }

            // 4. Delete sale details
            $details_deleted = $wpdb->delete(
                $this->sale_details_table,
                ['fk_sale_id' => $sale_id],
                ['%d']
            );

            if ($details_deleted === false) {
                throw new Exception(__('Failed to delete sale items', 'velvet-chili-restaurant-pos'));
            }

            // Delete the sale record
            $sale_deleted = $wpdb->delete(
                $this->sales_table,
                ['id' => $sale_id, 'status' => $sale_status],
                ['%d', '%s']
            );

            if ($sale_deleted === false) {
                throw new Exception(__('Failed to delete sale record', 'velvet-chili-restaurant-pos'));
            }

            // Commit transaction
            $wpdb->query('COMMIT');

            // Return success response
            wp_send_json_success([
                'message' => __('Saved sale deleted successfully', 'velvet-chili-restaurant-pos'),
                'deleted_id' => $sale_id,
                'invoice_id' => $existing_sale->invoice_id
            ]);

        } catch (Exception $e) {
            // Rollback transaction on error
            $wpdb->query('ROLLBACK');

            wp_send_json_error([
                'message' => $e->getMessage()
            ]);
        }
    }

    /** Process sale completion or save */
    public function ajax_process_sale()
    {
        check_ajax_referer('vcrpos_process_sale', 'nonce');
        global $wpdb;
        $sale_status = 'saveSale';

        try {
            // Validate sale data
            if (!isset($_POST['sale_data']) || empty($_POST['sale_data'])) {
                throw new Exception(__('Sale data is required', 'velvet-chili-restaurant-pos'));
            }

            $sale_data_raw = sanitize_text_field(wp_unslash($_POST['sale_data'] ?? ''));

            // Decode JSON data
            $data = json_decode($sale_data_raw, true);

            // Check for JSON decoding errors
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception(__('Invalid JSON data: ', 'velvet-chili-restaurant-pos') . json_last_error_msg());
            }

            if (!$data || !is_array($data)) {
                throw new Exception(__('Invalid sale data structure', 'velvet-chili-restaurant-pos'));
            }

            if (!isset($data['items']) || !is_array($data['items']) || empty($data['items'])) {
                throw new Exception(__('Sale items are required', 'velvet-chili-restaurant-pos'));
            }

            $wpdb->query('START TRANSACTION');

            // Check if we're updating a saved sale
            $is_updating_saved_sale = !empty($data['saved_sale_id']);
            $sale_id = $is_updating_saved_sale ? intval($data['saved_sale_id']) : null;
            $action = isset($data['action']) ? $data['action'] : 'save';

            // Generate invoice ID
            if ($is_updating_saved_sale && $action === 'complete') {
                // For completing saved sale, use existing sale record
                $existing_sale = $wpdb->get_row($wpdb->prepare(
                    "SELECT * FROM {$this->sales_table} WHERE id = %d AND status = '%s'",
                    $sale_id,
                    $sale_status
                ));

                if (!$existing_sale) {
                    throw new Exception(__('Saved sale not found', 'velvet-chili-restaurant-pos'));
                }

                $invoice_id = $existing_sale->invoice_id;
            } else {
                // Generate new invoice ID for new sales
                $invoice_id = 'INV-' . gmdate('Ymd') . '-' . str_pad(wp_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            }

            // Calculate totals
            $subtotal = 0;
            $buy_price_total = 0;

            foreach ($data['items'] as $item) {
                if (!isset($item['product_id'], $item['price'], $item['quantity'], $item['name'])) {
                    throw new Exception(__('Invalid item data', 'velvet-chili-restaurant-pos'));
                }

                $item_price = floatval($item['price']);
                $item_quantity = intval($item['quantity']);
                $subtotal += $item_price * $item_quantity;

                // Get product net cost
                $stock_data = $wpdb->get_row($wpdb->prepare(
                    "SELECT net_cost, quantity FROM {$this->stocks_table} WHERE fk_product_id = %d",
                    intval($item['product_id'])
                ));

                if ($stock_data) {
                    $buy_price_total += floatval($stock_data->net_cost) * $item_quantity;

                    // Check stock availability only for completed sales
                    if ($action === 'complete' && $stock_data->quantity < $item_quantity) {
                        throw new Exception(sprintf(
                            __('Insufficient stock for product: %1$s. Available: %2$d, Requested: %3$d', 'velvet-chili-restaurant-pos'),
                            esc_html($item['name']),
                            $stock_data->quantity,
                            $item_quantity
                        ));
                    }
                }
            }

            // Calculate financials
            $discount = isset($data['discount']) ? floatval($data['discount']) : 0;
            $delivery_cost = isset($data['delivery_cost']) ? floatval($data['delivery_cost']) : 0;
            $taxable_amount = $subtotal - $discount;

            $vat_amount = $this->helpers->is_vat_enabled() ? ($taxable_amount * $this->helpers->get_vat_rate() / 100) : 0;
            $tax_amount = $this->helpers->is_tax_enabled() ? ($taxable_amount * $this->helpers->get_tax_rate() / 100) : 0;

            $grand_total = $taxable_amount + $vat_amount + $tax_amount + $delivery_cost;
            $paid_amount = ($action === 'complete') ? $grand_total : 0;

            // Calculate income (selling price - buying price)
            // $income = $grand_total - $buy_price_total;

            $net_income = $delivery_cost + ($taxable_amount - $buy_price_total);

            // $revenue = $taxable_amount + $delivery_cost; // This is your real revenue
            // $gross_profit = $revenue - $buy_price_total; // This is your true gross profit

            // Sanitize text inputs
            $cooking_instructions = isset($data['cooking_instructions']) ? sanitize_textarea_field($data['cooking_instructions']) : '';
            $note = isset($data['note']) ? sanitize_textarea_field($data['note']) : '';

            // Prepare sale data
            $sale_data = [
                'fk_customer_id' => !empty($data['customer_id']) ? intval($data['customer_id']) : null,
                'invoice_id' => $invoice_id,
                'net_price' => $subtotal,
                'vat_amount' => $vat_amount,
                'tax_amount' => $tax_amount,
                'shipping_cost' => $delivery_cost,
                'discount_amount' => $discount,
                'grand_total' => $grand_total,
                'paid_amount' => $paid_amount,
                'buy_price' => $buy_price_total,
                'sale_type' => isset($data['order_type']) ? sanitize_text_field($data['order_type']) : 'dineIn',
                'cooking_instructions' => $cooking_instructions,
                'status' => ($action === 'complete') ? 'completed' : 'saveSale',
                'note' => $note,
                'created_at' => current_time('mysql'),
            ];

            // Define formats for sale data
            $sale_formats = [
                '%d',  // fk_customer_id (integer or NULL)
                '%s',  // invoice_id (string)
                '%f',  // net_price (float)
                '%f',  // vat_amount (float)
                '%f',  // tax_amount (float)
                '%f',  // shipping_cost (float)
                '%f',  // discount_amount (float)
                '%f',  // grand_total (float)
                '%f',  // paid_amount (float)
                '%f',  // buy_price (float)
                '%s',  // sale_type (string)
                '%s',  // cooking_instructions (string)
                '%s',  // status (string)
                '%s',  // note (string)
                '%s',  // created_at (datetime string)
            ];

            if ($is_updating_saved_sale && $action === 'complete') {
                // Update existing saved sale to completed
                $wpdb->update(
                    $this->sales_table,
                    $sale_data,
                    ['id' => $sale_id],  // WHERE clause
                    $sale_formats,        // Data formats
                    ['%d']                // WHERE format (id is integer)
                );
            } else {
                // Insert new sale record
                $wpdb->insert(
                    $this->sales_table,
                    $sale_data,
                    $sale_formats
                );
                $sale_id = $wpdb->insert_id;
            }

            if (!$sale_id) {
                throw new Exception(__('Failed to create sale record', 'velvet-chili-restaurant-pos'));
            }

            // Handle sale details
            if ($is_updating_saved_sale) {
                // Delete existing sale details for update
                $wpdb->delete(
                    $this->sale_details_table,
                    ['fk_sale_id' => $sale_id],
                    ['%d']  // WHERE format (fk_sale_id is integer)
                );
            }

            // Insert sale details and update stock
            foreach ($data['items'] as $item) {
                $item_quantity = intval($item['quantity']);
                $item_price = floatval($item['price']);
                $total_price = $item_price * $item_quantity;

                $stock_data = $wpdb->get_row($wpdb->prepare(
                    "SELECT id, net_cost, sale_cost, quantity FROM {$this->stocks_table} WHERE fk_product_id = %d",
                    intval($item['product_id'])
                ));

                if (!$stock_data) {
                    throw new Exception(sprintf(__('Stock not found for product ID: %d', 'velvet-chili-restaurant-pos'), intval($item['product_id'])));
                }

                // Insert sale detail
                $sale_detail_data = [
                    'fk_sale_id' => $sale_id,
                    'fk_product_id' => intval($item['product_id']),
                    'fk_stock_id' => $stock_data->id,
                    'product_name' => sanitize_text_field($item['name']),
                    'quantity' => $item_quantity,
                    'unit_price' => $item_price,
                    'total_price' => $total_price,
                    'created_at' => current_time('mysql'),
                ];

                // Define formats for sale detail data
                $sale_detail_formats = [
                    '%d',  // fk_sale_id (integer)
                    '%d',  // fk_product_id (integer)
                    '%d',  // fk_stock_id (integer)
                    '%s',  // product_name (string)
                    '%d',  // quantity (integer)
                    '%f',  // unit_price (float)
                    '%f',  // total_price (float)
                    '%s',  // created_at (datetime string)
                ];

                $wpdb->insert(
                    $this->sale_details_table,
                    $sale_detail_data,
                    $sale_detail_formats
                );

                // Update stock quantity only for completed sales
                if ($action === 'complete') {
                    $new_quantity = intval($stock_data->quantity) - $item_quantity;
                    $new_status = $new_quantity <= 0 ? 'outStock' : ($new_quantity <= 10 ? 'lowStock' : 'inStock');

                    $wpdb->update(
                        $this->stocks_table,
                        [
                            'quantity' => $new_quantity,
                            'status' => $new_status,
                            'updated_at' => current_time('mysql')
                        ],
                        ['id' => $stock_data->id],
                        [
                            '%d',  // quantity (integer)
                            '%s',  // status (string)
                            '%s',  // updated_at (datetime string)
                        ],
                        ['%d']  // WHERE format (id is integer)
                    );
                }
            }

            // Create accounting record only for completed sales
            if ($action === 'complete') {
                $accounting_data = [
                    'in_amount' => $net_income,     // Revenue from sale
                    'description' => $invoice_id,
                    'created_at' => current_time('mysql')
                ];

                $accounting_formats = [
                    '%f',  // in_amount (float)
                    '%s',  // description (string)
                    '%s',  // created_at (datetime string)
                ];

                $wpdb->insert(
                    $this->accounting_table,
                    $accounting_data,
                    $accounting_formats
                );
            }

            $wpdb->query('COMMIT');

            wp_send_json_success([
                'sale_id' => $sale_id,
                'invoice_id' => $invoice_id,
                'income' => $net_income,
                'message' => $action === 'complete' ? __('Sale completed successfully!', 'velvet-chili-restaurant-pos') : __('Sale saved successfully!', 'velvet-chili-restaurant-pos')
            ]);

        } catch (Exception $e) {
            $wpdb->query('ROLLBACK');
            wp_send_json_error($e->getMessage());
        }
    }
}