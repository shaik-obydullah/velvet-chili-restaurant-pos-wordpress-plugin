<?php
/**
 * Stock Management
 *
 * @package Velvet_Chili_Restaurant_POS
 * @since   1.0.0
 */

if (!defined('ABSPATH'))
    exit;

class Velvet_Chili_Restaurant_POS_Stocks
{
    public function __construct()
    {
        add_action('wp_ajax_vcrpos_add_stock', [$this, 'ajax_add_vcrpos_stock']);
        add_action('wp_ajax_vcrpos_get_stocks', [$this, 'ajax_get_vcrpos_stocks']);
        add_action('wp_ajax_vcrpos_delete_stock', [$this, 'ajax_vcrpos_delete_stock']);
        add_action('wp_ajax_vcrpos_get_products_for_stocks', [$this, 'ajax_get_products_for_stocks']);
    }

    /**
     * Get currency symbol from helper class
     *
     * @return string
     */
    private function get_currency_symbol()
    {
        if (class_exists('Velvet_Chili_Restaurant_POS_Helpers')) {
            return Velvet_Chili_Restaurant_POS_Helpers::get_currency_symbol();
        }

        // Fallback currency symbol.
        return '$';
    }

    /**
     * Render the stocks page
     */
    public function render_page()
    {
        ?>
<div class="wrap vcrpos-stocks-page">
    <h1 class="wp-heading-inline mb-3">
        <?php esc_html_e('Stock Management', 'velvet-chili-restaurant-pos'); ?>
    </h1>
    <hr class="wp-header-end">
    <!-- Stock Summary Cards -->
    <div class="row mb-4">
        <div class="col-sm-6 col-lg-3 mb-3">
            <div class="stock-summary-card text-center">
                <h3 class="text-muted">In Stock</h3>
                <p id="in-stock-count" class="summary-number text-primary">0</p>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 mb-3">
            <div class="stock-summary-card text-center">
                <h3 class="text-muted">Out of Stock</h3>
                <p id="out-stock-count" class="summary-number text-danger">0</p>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 mb-3">
            <div class="stock-summary-card text-center">
                <h3 class="text-muted">Low Stock</h3>
                <p id="low-stock-count" class="summary-number text-warning">0</p>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 mb-3">
            <div class="stock-summary-card text-center">
                <h3 class="text-muted">Total Products</h3>
                <p id="total-stocks-count" class="summary-number text-info">0</p>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <!-- Left: Add Stock Form -->
        <div class="col-lg-4">
            <div class="bg-light p-4 rounded shadow-sm">
                <h2 class="mb-3 mt-1">
                    <?php esc_html_e('Add Stock Entry', 'velvet-chili-restaurant-pos'); ?>
                </h2>
                <form id="add-stock-form" method="post">
                    <?php wp_nonce_field('vcrpos_add_stock', 'stock_nonce'); ?>

                    <!-- Product Selection -->
                    <div class="mb-3">
                        <label for="stock-product" class="form-label d-block mb-1">
                            <?php esc_html_e('Product', 'velvet-chili-restaurant-pos'); ?> <span
                                class="text-danger">*</span>
                        </label>
                        <select name="fk_product_id" id="stock-product" class="form-control" required>
                            <option value=""><?php esc_html_e('Select Product', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                        </select>
                    </div>

                    <!-- Cost and Price -->
                    <div class="row mb-3">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <label for="net-cost" class="form-label d-block mb-1">
                                <?php esc_html_e('Buy Price', 'velvet-chili-restaurant-pos'); ?><span
                                    class="currency-symbol mr-2">
                                    (<?php echo esc_html($this->get_currency_symbol()); ?>)</span><span
                                    class="text-danger">*</span>
                            </label>
                            <div class="d-flex align-items-center">
                                <input name="net_cost" id="net-cost" type="number" step="0.01" min="0" value="0.00"
                                    class="form-control currency-input" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="sale-cost" class="form-label d-block mb-1">
                                <?php esc_html_e('Sale Price', 'velvet-chili-restaurant-pos'); ?><span
                                    class="currency-symbol mr-2">
                                    (<?php echo esc_html($this->get_currency_symbol()); ?>)</span><span
                                    class="text-danger">*</span>
                            </label>
                            <div class="d-flex align-items-center">
                                <input name="sale_cost" id="sale-cost" type="number" step="0.01" min="0" value="0.00"
                                    class="form-control currency-input" required>
                            </div>
                        </div>
                    </div>

                    <!-- Quantity and Status -->
                    <div class="row mb-3">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <label for="stock-quantity" class="form-label d-block mb-1">
                                <?php esc_html_e('Quantity', 'velvet-chili-restaurant-pos'); ?> <span
                                    class="text-danger">*</span>
                            </label>
                            <input name="quantity" id="stock-quantity" type="number" min="0" value="1"
                                class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="stock-status" class="form-label d-block mb-1">
                                <?php esc_html_e('Status', 'velvet-chili-restaurant-pos'); ?>
                            </label>
                            <select name="status" id="stock-status" class="form-control">
                                <option value="inStock">
                                    <?php esc_html_e('In Stock', 'velvet-chili-restaurant-pos'); ?></option>
                                <option value="outStock">
                                    <?php esc_html_e('Out of Stock', 'velvet-chili-restaurant-pos'); ?></option>
                                <option value="lowStock">
                                    <?php esc_html_e('Low Stock', 'velvet-chili-restaurant-pos'); ?></option>
                            </select>
                        </div>
                    </div>

                    <!-- Profit Calculation -->
                    <div class="bg-white p-3 border rounded mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span
                                class="font-weight-bold"><?php esc_html_e('Profit Margin:', 'velvet-chili-restaurant-pos'); ?>
                                &nbsp;</span>
                            <span id="profit-margin" class="profit-value font-weight-bold">0.00%</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span
                                class="font-weight-bold"><?php esc_html_e('Total Profit: ', 'velvet-chili-restaurant-pos'); ?></span>
                            <div class="d-flex align-items-center">
                                <span class="mr-2">(<?php echo esc_html($this->get_currency_symbol()); ?>)</span>
                                <span id="total-profit" class="profit-value font-weight-bold">0.00</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex mt-4">
                        <button type="submit" id="submit-stock" class="btn-primary mr-2">
                            <span
                                class="btn-text"><?php esc_html_e('Save Stock', 'velvet-chili-restaurant-pos'); ?></span>
                            <span class="spinner" style="display: none; margin-left: 5px;"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Stocks Table -->
        <div class="col-lg-8">
            <div class="bg-light p-3 rounded shadow-sm border">
                <h2 class="h5 mb-3 fw-semibold">
                    <?php esc_html_e('Stock Management', 'velvet-chili-restaurant-pos'); ?>
                </h2>

                <!-- Search and Filter Section -->
                <div class="search-section mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <div class="search-group flex-grow-1">
                            <label for="stock-search" class="form-label mb-1">
                                <?php esc_html_e('Search Stocks', 'velvet-chili-restaurant-pos'); ?>
                            </label>
                            <div class="d-flex align-items-center gap-2">
                                <div class="position-relative flex-grow-1">
                                    <input type="text" id="stock-search" class="form-control form-control-sm"
                                        placeholder="<?php esc_attr_e('Stock name', 'velvet-chili-restaurant-pos'); ?>">
                                    <button type="button" id="clear-stock-search"
                                        class="btn btn-sm btn-link text-decoration-none position-absolute end-0 top-50 translate-middle-y"
                                        style="display: none; padding: 0;">
                                        <span class="text-muted fs-5">×</span>
                                    </button>
                                </div>
                            </div>
                            <div class="form-text">
                                <?php esc_html_e('Search by stock name', 'velvet-chili-restaurant-pos'); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Filters Row - Fixed button alignment -->
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <label for="status-filter" class="form-label small mb-1">
                            <?php esc_html_e('Stock Status', 'velvet-chili-restaurant-pos'); ?>
                        </label>
                        <select id="status-filter" class="form-control form-control-sm">
                            <option value=""><?php esc_html_e('All Status', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="inStock"><?php esc_html_e('In Stock', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="outStock">
                                <?php esc_html_e('Out of Stock', 'velvet-chili-restaurant-pos'); ?></option>
                            <option value="lowStock">
                                <?php esc_html_e('Low Stock', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="quantity-filter" class="form-label small mb-1">
                            <?php esc_html_e('Quantity Range', 'velvet-chili-restaurant-pos'); ?>
                        </label>
                        <select id="quantity-filter" class="form-control form-control-sm">
                            <option value=""><?php esc_html_e('All Quantities', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="zero">
                                <?php esc_html_e('Zero Quantity', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="low"><?php esc_html_e('Low (1-10)', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="high"><?php esc_html_e('High (10+)', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Stocks Table -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered mb-2">
                        <thead>
                            <tr class="bg-primary text-white">
                                <th><?php esc_html_e('Stock Name', 'velvet-chili-restaurant-pos'); ?></th>
                                <th width="100"><?php esc_html_e('Buy Price', 'velvet-chili-restaurant-pos'); ?>
                                </th>
                                <th width="100"><?php esc_html_e('Sale Price', 'velvet-chili-restaurant-pos'); ?>
                                </th>
                                <th width="100"><?php esc_html_e('Quantity', 'velvet-chili-restaurant-pos'); ?>
                                </th>
                                <th width="100"><?php esc_html_e('Status', 'velvet-chili-restaurant-pos'); ?></th>
                                <th width="100" class="text-right">
                                    <?php esc_html_e('Actions', 'velvet-chili-restaurant-pos'); ?></th>
                            </tr>
                        </thead>
                        <tbody id="stock-list" class="bg-white">
                            <tr>
                                <td colspan="7" class="text-center p-4">
                                    <span class="spinner is-active"></span>
                                    <?php esc_html_e('Loading stocks...', 'velvet-chili-restaurant-pos'); ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mt-2">
                    <div class="tablenav-pages">
                        <span class="displaying-num" id="displaying-num">0
                            <?php esc_html_e('items', 'velvet-chili-restaurant-pos'); ?></span>
                        <span class="pagination-links ms-2">
                            <a class="first-page btn btn-sm btn-dark" href="#"
                                title="<?php esc_attr_e('First page', 'velvet-chili-restaurant-pos'); ?>">«</a>
                            <a class="prev-page btn btn-sm btn-dark" href="#"
                                title="<?php esc_attr_e('Previous page', 'velvet-chili-restaurant-pos'); ?>">‹</a>
                            <span class="paging-input">
                                <input class="current-page form-control form-control-sm" id="current-page-selector"
                                    type="text" name="paged" value="1">
                                <span
                                    class="tablenav-paging-text"><?php esc_html_e('of', 'velvet-chili-restaurant-pos'); ?>
                                    <span class="total-pages">1</span></span>
                            </span>
                            <a class="next-page btn btn-sm btn-dark" href="#"
                                title="<?php esc_attr_e('Next page', 'velvet-chili-restaurant-pos'); ?>">›</a>
                            <a class="last-page btn btn-sm btn-dark" href="#"
                                title="<?php esc_attr_e('Last page', 'velvet-chili-restaurant-pos'); ?>">»</a>
                        </span>
                    </div>
                    <div class="tablenav-pages">
                        <select id="per-page-select" class="form-control form-control-sm">
                            <option value="10">10 <?php esc_html_e('per page', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="20">20 <?php esc_html_e('per page', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="50">50 <?php esc_html_e('per page', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="100">100 <?php esc_html_e('per page', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    }

    /** Get products for stock form */
    public function ajax_get_products_for_stocks()
    {
        // Verify nonce - sanitize the input first
        $nonce = sanitize_text_field(wp_unslash($_REQUEST['nonce'] ?? ''));
        if (!wp_verify_nonce($nonce, 'vcrpos_get_products_for_stocks')) {
            wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'));
        }

        global $wpdb;
        $products_table = $wpdb->prefix . 'velvet_chili_products';
        $categories_table = $wpdb->prefix . 'velvet_chili_categories';
        $stocks_table = $wpdb->prefix . 'velvet_chili_stocks';

        $product_status = 'active';

        // Get products with caching
        $cache_key = 'vcrpos_products_without_stock';
        $products = wp_cache_get($cache_key, 'velvet-chili-restaurant-pos');

        if (false === $products) {
            // Get products that don't have stock entries
            $query = $wpdb->prepare(
                "SELECT p.id, p.name, c.name as category_name 
            FROM {$products_table} p 
            LEFT JOIN {$categories_table} c ON p.fk_category_id = c.id 
            LEFT JOIN {$stocks_table} s ON p.id = s.fk_product_id 
            WHERE p.status = %s AND s.id IS NULL 
            ORDER BY p.name ASC",
                $product_status
            );
            $products = $wpdb->get_results($query);

            // Cache for 5 minutes
            wp_cache_set($cache_key, $products, 'velvet-chili-restaurant-pos', 300);
        }

        wp_send_json_success($products);
    }

    /** Get all stocks with pagination and filters */
    public function ajax_get_vcrpos_stocks()
    {
        // Verify nonce - sanitize the input first
        $nonce = sanitize_text_field(wp_unslash($_REQUEST['nonce'] ?? ''));
        if (!wp_verify_nonce($nonce, 'vcrpos_get_stocks')) {
            wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'));
        }

        global $wpdb;
        $stocks_table = $wpdb->prefix . 'velvet_chili_stocks';
        $products_table = $wpdb->prefix . 'velvet_chili_products';

        // Get parameters - sanitize inputs
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $per_page = isset($_GET['per_page']) ? intval($_GET['per_page']) : 10;
        $search = isset($_GET['search']) ? sanitize_text_field(wp_unslash($_GET['search'])) : '';
        $status = isset($_GET['status']) ? sanitize_text_field(wp_unslash($_GET['status'])) : '';
        $quantity = isset($_GET['quantity']) ? sanitize_text_field(wp_unslash($_GET['quantity'])) : '';

        // Generate cache key based on all parameters
        $cache_key = 'vcrpos_stocks_' . md5($page . '_' . $per_page . '_' . $search . '_' . $status . '_' . $quantity);
        $cached_data = wp_cache_get($cache_key, 'velvet-chili-restaurant-pos');

        if (false !== $cached_data) {
            wp_send_json_success($cached_data);
        }

        // Build WHERE conditions
        $where_conditions = [];
        $query_params = [];

        // Search filter
        if (!empty($search)) {
            $where_conditions[] = "p.name LIKE %s";
            $query_params[] = '%' . $wpdb->esc_like($search) . '%';
        }

        // Status filter
        if (!empty($status)) {
            $where_conditions[] = "s.status = %s";
            $query_params[] = $status;
        }

        // Quantity filter
        if (!empty($quantity)) {
            if ($quantity === 'zero') {
                $where_conditions[] = "s.quantity = 0";
            } elseif ($quantity === 'low') {
                $where_conditions[] = "s.quantity BETWEEN 1 AND 10";
            } elseif ($quantity === 'high') {
                $where_conditions[] = "s.quantity > 10";
            }
        }

        // Build WHERE clause
        $where_clause = '';
        if (!empty($where_conditions)) {
            $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
        }

        $count_query = "SELECT COUNT(*) FROM {$stocks_table} s 
               LEFT JOIN {$products_table} p ON s.fk_product_id = p.id 
               {$where_clause}";

        if (!empty($query_params)) {
            $total_items = $wpdb->get_var($wpdb->prepare($count_query, $query_params));
        } else {
            $total_items = $wpdb->get_var($count_query);
        }

        // Calculate pagination
        $total_pages = ceil($total_items / $per_page);
        $offset = ($page - 1) * $per_page;

        $main_query = "SELECT s.*, p.name as product_name 
              FROM {$stocks_table} s 
              LEFT JOIN {$products_table} p ON s.fk_product_id = p.id 
              {$where_clause} 
              ORDER BY s.created_at DESC 
              LIMIT %d OFFSET %d";

        // Add pagination parameters to query params
        $pagination_params = $query_params;
        $pagination_params[] = $per_page;
        $pagination_params[] = $offset;

        if (!empty($pagination_params)) {
            $stocks = $wpdb->get_results($wpdb->prepare($main_query, $pagination_params));
        } else {
            $stocks = $wpdb->get_results($main_query);
        }

        $response_data = [
            'stocks' => $stocks,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $per_page,
                'total_items' => $total_items,
                'total_pages' => $total_pages
            ]
        ];

        // Cache the results for 2 minutes
        wp_cache_set($cache_key, $response_data, 'velvet-chili-restaurant-pos', 120);

        wp_send_json_success($response_data);
    }

    /** Add stock */
    public function ajax_add_vcrpos_stock()
    {
        // Verify nonce - sanitize the input first
        $nonce = sanitize_text_field(wp_unslash($_POST['nonce'] ?? ''));
        if (!wp_verify_nonce($nonce, 'vcrpos_add_stock')) {
            wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'));
        }
        if (!Velvet_Chili_Restaurant_POS_Helpers::current_user_can('vcrpos_manage_products')) {
            wp_send_json_error(__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
        }

        global $wpdb;
        $stock_table = $wpdb->prefix . 'velvet_chili_stocks';
        $accounting_table = $wpdb->prefix . 'velvet_chili_accounting';

        $fk_product_id = isset($_POST['fk_product_id']) ? intval($_POST['fk_product_id']) : 0;
        $net_cost = isset($_POST['net_cost']) ? floatval($_POST['net_cost']) : 0.0;
        $sale_cost = isset($_POST['sale_cost']) ? floatval($_POST['sale_cost']) : 0.0;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;

        $status = 'inStock';
        if (isset($_POST['status'])) {
            $allowed_statuses = ['inStock', 'outStock', 'lowStock'];
            $submitted_status = sanitize_text_field(wp_unslash($_POST['status']));
            if (in_array($submitted_status, $allowed_statuses)) {
                $status = $submitted_status;
            }
        }

        // Validate required fields
        if ($fk_product_id <= 0) {
            wp_send_json_error(__('Please select a valid product', 'velvet-chili-restaurant-pos'));
        }
        if ($net_cost <= 0) {
            wp_send_json_error(__('Buy Price must be greater than 0', 'velvet-chili-restaurant-pos'));
        }
        if ($sale_cost <= 0) {
            wp_send_json_error(__('Sale price must be greater than 0', 'velvet-chili-restaurant-pos'));
        }
        if ($quantity <= 0) {
            wp_send_json_error(__('Quantity must be greater than 0', 'velvet-chili-restaurant-pos'));
        }

        // Check if stock already exists for this product
        $existing_stock = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$stock_table} WHERE fk_product_id = %d",
            $fk_product_id
        ));

        if ($existing_stock > 0) {
            wp_send_json_error(__('Stock already exists for this product. Please use Stock Adjustments to modify quantity.', 'velvet-chili-restaurant-pos'));
        }

        // Start transaction
        $wpdb->query('START TRANSACTION');

        try {
            // Insert stock record
            $result = $wpdb->insert($stock_table, [
                'fk_product_id' => $fk_product_id,
                'net_cost' => $net_cost,
                'sale_cost' => $sale_cost,
                'quantity' => $quantity,
                'status' => $status,
                'created_at' => current_time('mysql')
            ], ['%d', '%f', '%f', '%d', '%s', '%s']);

            if ($result === false) {
                throw new Exception(__('Failed to add stock', 'velvet-chili-restaurant-pos'));
            }

            // Commit transaction
            $wpdb->query('COMMIT');

            // Clear stock caches
            $this->clear_stock_caches();

            wp_send_json_success(__('Stock added successfully', 'velvet-chili-restaurant-pos'));

        } catch (Exception $e) {
            // Rollback on error
            $wpdb->query('ROLLBACK');
            wp_send_json_error($e->getMessage());
        }
    }

    /** Delete stock */
    public function ajax_vcrpos_delete_stock()
    {
        // Verify nonce - sanitize the input first
        $nonce = sanitize_text_field(wp_unslash($_POST['nonce'] ?? ''));
        if (!wp_verify_nonce($nonce, 'vcrpos_delete_stock')) {
            wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'));
        }
        if (!Velvet_Chili_Restaurant_POS_Helpers::current_user_can('vcrpos_manage_products')) {
            wp_send_json_error(__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
        }

        global $wpdb;
        $table = $wpdb->prefix . 'velvet_chili_stocks';

        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

        if (!$id) {
            wp_send_json_error(__('Invalid stock ID', 'velvet-chili-restaurant-pos'));
        }

        $result = $wpdb->delete($table, ['id' => $id], ['%d']);

        if ($result === false) {
            wp_send_json_error(__('Failed to delete stock', 'velvet-chili-restaurant-pos'));
        }

        // Clear stock caches
        $this->clear_stock_caches();

        wp_send_json_success(__('Stock deleted successfully', 'velvet-chili-restaurant-pos'));
    }

    /**
     * Clear all stock-related caches
     */
    private function clear_stock_caches()
    {
        global $wpdb;

        // Clear stock caches
        $wpdb->query(
            $wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", '_transient_vcrpos_stocks_%')
        );
        $wpdb->query(
            $wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", '_transient_timeout_vcrpos_stocks_%')
        );

        // Clear product caches
        $wpdb->query(
            $wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", '_transient_vcrpos_active_products_for_stocks%')
        );
        $wpdb->query(
            $wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", '_transient_timeout_vcrpos_active_products_for_stocks%')
        );

        // Clear products without stock cache
        $wpdb->query(
            $wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", '_transient_vcrpos_products_without_stock%')
        );
        $wpdb->query(
            $wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", '_transient_timeout_vcrpos_products_without_stock%')
        );
    }
}