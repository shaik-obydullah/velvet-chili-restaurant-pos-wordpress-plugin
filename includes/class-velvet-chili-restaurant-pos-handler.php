<?php
/**
 * Plugin Handler
 *
 * @package Velvet_Chili_Restaurant_POS
 * @since   1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Load required class files
 */
$velvet_chili_files = [
    'class-velvet-chili-restaurant-pos-dashboard.php',
    'class-velvet-chili-restaurant-pos-helpers.php',
    'class-velvet-chili-restaurant-pos-settings.php',
    'class-velvet-chili-restaurant-pos-categories.php',
    'class-velvet-chili-restaurant-pos-products.php',
    'class-velvet-chili-restaurant-pos-stocks.php',
    'class-velvet-chili-restaurant-pos-stock_adjustments.php',
    'class-velvet-chili-restaurant-pos-customers.php',
    'class-velvet-chili-restaurant-pos.php',
    'class-velvet-chili-restaurant-pos-sales.php',
    'class-velvet-chili-restaurant-pos-accounting.php',
];

foreach ($velvet_chili_files as $file) {
    $path = VELVET_CHILI_PATH . 'includes/' . $file;
    if (file_exists($path)) {
        require_once $path;
    }
}

if (!class_exists('Velvet_Chili_Restaurant_POS_Handler')) {
    class Velvet_Chili_Restaurant_POS_Handler
    {
        public $dashboard;
        public $settings;
        public $categories;
        public $products;
        public $stocks;
        public $stock_adjustments;
        public $customers;
        public $pos;
        public $sales;
        public $accounting;

        /**
         * Constructor
         */
        public function __construct()
        {
            $this->init();
        }

        /**
         * Initialize plugin components and hooks
         */
        private function init()
        {
            $this->dashboard = new Velvet_Chili_Restaurant_POS_Dashboard();
            $this->settings = new Velvet_Chili_Restaurant_POS_Settings();
            $this->categories = new Velvet_Chili_Restaurant_POS_Categories();
            $this->products = new Velvet_Chili_Restaurant_POS_Products();
            $this->stocks = new Velvet_Chili_Restaurant_POS_Stocks();
            $this->stock_adjustments = new Velvet_Chili_Restaurant_POS_Stock_Adjustments();
            $this->customers = new Velvet_Chili_Restaurant_POS_Customers();
            $this->pos = new Velvet_Chili_Restaurant_POS();
            $this->sales = new Velvet_Chili_Restaurant_POS_Sales();
            $this->accounting = new Velvet_Chili_Restaurant_POS_Accounting();

            add_action('admin_menu', [$this, 'register_admin_menu']);
            add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_scripts']);
        }

        /**
         * Register admin menu pages
         */
        public function register_admin_menu()
        {
            add_menu_page(
                __('Restaurant POS', 'velvet-chili-restaurant-pos'),
                __('Restaurant POS', 'velvet-chili-restaurant-pos'),
                'vcrpos_view_dashboard',
                'velvet-chili-restaurant-pos',
                [$this->dashboard, 'render_page'],
                'dashicons-store',
                25
            );

            $submenus = [
                'velvet-chili-restaurant-pos' => [__('Dashboard', 'velvet-chili-restaurant-pos'), $this->dashboard, 'vcrpos_view_dashboard'],
                'velvet-chili-restaurant-pos-categories' => [__('Categories', 'velvet-chili-restaurant-pos'), $this->categories, 'vcrpos_manage_products'],
                'velvet-chili-restaurant-pos-products' => [__('Products', 'velvet-chili-restaurant-pos'), $this->products, 'vcrpos_manage_products'],
                'velvet-chili-restaurant-pos-stocks' => [__('Stocks', 'velvet-chili-restaurant-pos'), $this->stocks, 'vcrpos_manage_products'],
                'velvet-chili-restaurant-pos-stock_adjustments' => [__('Stock Adjustments', 'velvet-chili-restaurant-pos'), $this->stock_adjustments, 'vcrpos_manage_products'],
                'velvet-chili-restaurant-pos-customers' => [__('Customers', 'velvet-chili-restaurant-pos'), $this->customers, 'vcrpos_manage_customers'],
                'velvet-chili-restaurant-pos-area' => [__('POS', 'velvet-chili-restaurant-pos'), $this->pos, 'vcrpos_manage_sales'],
                'velvet-chili-restaurant-pos-sales' => [__('Sales', 'velvet-chili-restaurant-pos'), $this->sales, 'vcrpos_manage_sales'],
                'velvet-chili-restaurant-pos-accounting' => [__('Accounting', 'velvet-chili-restaurant-pos'), $this->accounting, 'vcrpos_manage_sales'],
                'velvet-chili-restaurant-pos-settings' => [__('Settings', 'velvet-chili-restaurant-pos'), $this->settings, 'vcrpos_manage_settings'],
            ];

            foreach ($submenus as $slug => $data) {
                add_submenu_page(
                    'velvet-chili-restaurant-pos',
                    $data[0],
                    $data[0],
                    $data[2],
                    $slug,
                    [$data[1], 'render_page']
                );
            }
        }

        /**
         * Enqueue admin scripts and styles
         *
         * @param string $hook Current admin page hook.
         */
        public function enqueue_admin_scripts($hook)
        {
            $current_page = isset($_GET['page'])
                ? sanitize_text_field(wp_unslash($_GET['page']))
                : '';

            if (
                strpos($hook, 'velvet-chili-restaurant-pos') === false &&
                strpos($current_page, 'velvet-chili-restaurant-pos') === false
            ) {
                return;
            }

            wp_enqueue_style(
                'velvet-chili-restaurant-pos-main',
                VELVET_CHILI_URL . 'assets/css/main.css',
                [],
                VELVET_CHILI_VERSION
            );

            wp_enqueue_style(
                'velvet-chili-restaurant-pos-style',
                VELVET_CHILI_URL . 'assets/css/pos-style.css',
                ['velvet-chili-restaurant-pos-main'],
                VELVET_CHILI_VERSION
            );

            wp_enqueue_script(
                'vcrpos-admin-js',
                VELVET_CHILI_URL . 'assets/js/admin.js',
                ['jquery'],
                VELVET_CHILI_VERSION,
                true
            );

            // Page-specific JS
            switch ($current_page) {
                case 'velvet-chili-restaurant-pos-categories':
                    wp_enqueue_script(
                        'vcrpos-categories-js',
                        VELVET_CHILI_URL . 'assets/js/categories.js',
                        ['jquery', 'vcrpos-admin-js'],
                        VELVET_CHILI_VERSION,
                        [
                            'in_footer' => true,
                            'strategy' => 'defer',
                        ]
                    );
                    wp_localize_script(
                        'vcrpos-categories-js',
                        'vcrposCategories',
                        [
                            'ajaxUrl' => admin_url('admin-ajax.php'),
                            'addNonce' => wp_create_nonce('vcrpos_add_product_category'),
                            'editNonce' => wp_create_nonce('vcrpos_edit_product_category'),
                            'deleteNonce' => wp_create_nonce('vcrpos_delete_product_category'),
                            'getNonce' => wp_create_nonce('vcrpos_get_product_categories'),
                            'strings' => [
                                'confirmDelete' => __('Are you sure you want to delete this category?', 'velvet-chili-restaurant-pos'),
                                'saving' => __('Saving...', 'velvet-chili-restaurant-pos'),
                                'updating' => __('Updating...', 'velvet-chili-restaurant-pos'),
                                'deleting' => __('Deleting...', 'velvet-chili-restaurant-pos'),
                                'error' => __('Error occurred. Please try again.', 'velvet-chili-restaurant-pos'),
                                'requestFailed' => __('Request failed. Please try again.', 'velvet-chili-restaurant-pos'),
                                'deleteFailed' => __('Delete request failed. Please try again.', 'velvet-chili-restaurant-pos'),
                                'nameRequired' => __('Please enter a category name', 'velvet-chili-restaurant-pos'),
                                'noCategories' => __('No categories found.', 'velvet-chili-restaurant-pos'),
                                'loadError' => __('Failed to load categories.', 'velvet-chili-restaurant-pos'),
                                'addNewCategory' => __('Add New Category', 'velvet-chili-restaurant-pos'),
                                'editCategory' => __('Edit Category', 'velvet-chili-restaurant-pos'),
                                'saveCategory' => __('Save Category', 'velvet-chili-restaurant-pos'),
                                'updateCategory' => __('Update Category', 'velvet-chili-restaurant-pos'),
                                'edit' => __('Edit', 'velvet-chili-restaurant-pos'),
                                'delete' => __('Delete', 'velvet-chili-restaurant-pos'),
                            ]
                        ]
                    );
                    break;

                case 'velvet-chili-restaurant-pos-products':
                    wp_enqueue_script(
                        'vcrpos-products-js',
                        VELVET_CHILI_URL . 'assets/js/products.js',
                        ['jquery', 'vcrpos-admin-js'],
                        VELVET_CHILI_VERSION,
                        [
                            'in_footer' => true,
                            'strategy' => 'defer',
                        ]
                    );

                    wp_localize_script(
                        'vcrpos-products-js',
                        'vcrposProducts',
                        [
                            'ajaxUrl' => admin_url('admin-ajax.php'),
                            'addNonce' => wp_create_nonce('vcrpos_add_product'),
                            'editNonce' => wp_create_nonce('vcrpos_edit_product'),
                            'deleteNonce' => wp_create_nonce('vcrpos_delete_product'),
                            'getNonce' => wp_create_nonce('vcrpos_get_products'),
                            'getCategoriesNonce' => wp_create_nonce('vcrpos_get_categories_for_products'),
                            'strings' => [
                                'selectCategory' => __('Select Category', 'velvet-chili-restaurant-pos'),
                                'addNewProduct' => __('Add New Product', 'velvet-chili-restaurant-pos'),
                                'editProduct' => __('Edit Product', 'velvet-chili-restaurant-pos'),
                                'saveProduct' => __('Save Product', 'velvet-chili-restaurant-pos'),
                                'updateProduct' => __('Update Product', 'velvet-chili-restaurant-pos'),
                                'cancel' => __('Cancel', 'velvet-chili-restaurant-pos'),
                                'loadingProducts' => __('Loading products...', 'velvet-chili-restaurant-pos'),
                                'noResults' => __('No products found matching', 'velvet-chili-restaurant-pos'),
                                'noProducts' => __('No products found.', 'velvet-chili-restaurant-pos'),
                                'noImage' => __('No Image', 'velvet-chili-restaurant-pos'),
                                'edit' => __('Edit', 'velvet-chili-restaurant-pos'),
                                'delete' => __('Delete', 'velvet-chili-restaurant-pos'),
                                'items' => __('items', 'velvet-chili-restaurant-pos'),
                                'enterName' => __('Please enter a product name', 'velvet-chili-restaurant-pos'),
                                'selectCategoryError' => __('Please select a category', 'velvet-chili-restaurant-pos'),
                                'error' => __('Error:', 'velvet-chili-restaurant-pos'),
                                'requestFailed' => __('Request failed. Please try again.', 'velvet-chili-restaurant-pos'),
                                'saving' => __('Saving...', 'velvet-chili-restaurant-pos'),
                                'updating' => __('Updating...', 'velvet-chili-restaurant-pos'),
                                'deleting' => __('Deleting...', 'velvet-chili-restaurant-pos'),
                                'confirmDelete' => __('Are you sure you want to delete this product?', 'velvet-chili-restaurant-pos'),
                                'deleteFailed' => __('Delete request failed. Please try again.', 'velvet-chili-restaurant-pos'),
                                'loadError' => __('Failed to load products.', 'velvet-chili-restaurant-pos'),
                            ]
                        ]
                    );
                    break;

                case 'velvet-chili-restaurant-pos-stocks':
                    wp_enqueue_script(
                        'vcrpos-stocks-js',
                        VELVET_CHILI_URL . 'assets/js/stocks.js',
                        ['jquery', 'vcrpos-admin-js'],
                        VELVET_CHILI_VERSION,
                        [
                            'in_footer' => true,
                            'strategy' => 'defer',
                        ]
                    );

                    wp_localize_script(
                        'vcrpos-stocks-js',
                        'vcrposStocks',
                        [
                            'ajaxUrl' => admin_url('admin-ajax.php'),
                            'addNonce' => wp_create_nonce('vcrpos_add_stock'),
                            'getNonce' => wp_create_nonce('vcrpos_get_stocks'),
                            'deleteNonce' => wp_create_nonce('vcrpos_delete_stock'),
                            'productsNonce' => wp_create_nonce('vcrpos_get_products_for_stocks'),
                            'strings' => [
                                'selectProduct' => __('Select Product', 'velvet-chili-restaurant-pos'),
                                'selectProductRequired' => __('Please select a product', 'velvet-chili-restaurant-pos'),
                                'validNetCost' => __('Please enter a valid net cost', 'velvet-chili-restaurant-pos'),
                                'validSalePrice' => __('Please enter a valid sale price', 'velvet-chili-restaurant-pos'),
                                'validQuantity' => __('Please enter a valid quantity greater than 0', 'velvet-chili-restaurant-pos'),
                                'loadingStocks' => __('Loading stocks...', 'velvet-chili-restaurant-pos'),
                                'noStocks' => __('No stock entries found.', 'velvet-chili-restaurant-pos'),
                                'inStock' => __('In Stock', 'velvet-chili-restaurant-pos'),
                                'outStock' => __('Out of Stock', 'velvet-chili-restaurant-pos'),
                                'lowStock' => __('Low Stock', 'velvet-chili-restaurant-pos'),
                                'delete' => __('Delete', 'velvet-chili-restaurant-pos'),
                                'items' => __('items', 'velvet-chili-restaurant-pos'),
                                'error' => __('Error', 'velvet-chili-restaurant-pos'),
                                'requestFailed' => __('Request failed. Please try again.', 'velvet-chili-restaurant-pos'),
                                'confirmDelete' => __('Are you sure you want to delete this stock entry?', 'velvet-chili-restaurant-pos'),
                                'deleting' => __('Deleting...', 'velvet-chili-restaurant-pos'),
                                'deleteFailed' => __('Delete request failed. Please try again.', 'velvet-chili-restaurant-pos'),
                                'saving' => __('Saving...', 'velvet-chili-restaurant-pos'),
                                'saveStock' => __('Save Stock', 'velvet-chili-restaurant-pos'),
                                'loadError' => __('Failed to load stocks.', 'velvet-chili-restaurant-pos'),
                            ]
                        ]
                    );
                    break;

                case 'velvet-chili-restaurant-pos-stock_adjustments':
                    wp_enqueue_script(
                        'vcrpos-stock-adjustments-js',
                        VELVET_CHILI_URL . 'assets/js/stock-adjustments.js',
                        ['jquery', 'vcrpos-admin-js'],
                        VELVET_CHILI_VERSION,
                        [
                            'in_footer' => true,
                            'strategy' => 'defer',
                        ]
                    );
                    wp_localize_script(
                        'vcrpos-stock-adjustments-js',
                        'vcrposStockAdjustments',
                        [
                            'ajaxUrl' => admin_url('admin-ajax.php'),
                            'addNonce' => wp_create_nonce('vcrpos_add_stock_adjustment'),
                            'getNonce' => wp_create_nonce('vcrpos_get_stock_adjustments'),
                            'deleteNonce' => wp_create_nonce('vcrpos_delete_stock_adjustment'),
                            'getProductsNonce' => wp_create_nonce('vcrpos_get_products_for_adjustments'),
                            'getStockNonce' => wp_create_nonce('vcrpos_get_current_stock'),
                            'strings' => [
                                'selectStock' => __('Select Stock', 'velvet-chili-restaurant-pos'),
                                'loadingAdjustments' => __('Loading adjustments...', 'velvet-chili-restaurant-pos'),
                                'noAdjustments' => __('No adjustments found.', 'velvet-chili-restaurant-pos'),
                                'loadError' => __('Failed to load adjustments.', 'velvet-chili-restaurant-pos'),
                                'increase' => __('Increase', 'velvet-chili-restaurant-pos'),
                                'decrease' => __('Decrease', 'velvet-chili-restaurant-pos'),
                                'delete' => __('Delete', 'velvet-chili-restaurant-pos'),
                                'items' => __('items', 'velvet-chili-restaurant-pos'),
                                'selectStockError' => __('Please select a stock', 'velvet-chili-restaurant-pos'),
                                'invalidQuantity' => __('Please enter a valid quantity', 'velvet-chili-restaurant-pos'),
                                'negativeStockConfirm' => __('This adjustment will result in negative stock. Are you sure you want to continue?', 'velvet-chili-restaurant-pos'),
                                'error' => __('Error', 'velvet-chili-restaurant-pos'),
                                'requestFailed' => __('Request failed. Please try again.', 'velvet-chili-restaurant-pos'),
                                'confirmDelete' => __('Are you sure you want to delete this adjustment?', 'velvet-chili-restaurant-pos'),
                                'deleting' => __('Deleting...', 'velvet-chili-restaurant-pos'),
                                'deleteFailed' => __('Delete request failed. Please try again.', 'velvet-chili-restaurant-pos'),
                                'applying' => __('Applying...', 'velvet-chili-restaurant-pos'),
                                'applyAdjustment' => __('Apply Adjustment', 'velvet-chili-restaurant-pos'),
                            ]
                        ]
                    );
                    break;

                case 'velvet-chili-restaurant-pos-customers':
                    wp_enqueue_script(
                        'vcrpos-customers-js',
                        VELVET_CHILI_URL . 'assets/js/customers.js',
                        ['jquery', 'vcrpos-admin-js'],
                        VELVET_CHILI_VERSION,
                        [
                            'in_footer' => true,
                            'strategy' => 'defer',
                        ]
                    );
                    wp_localize_script(
                        'vcrpos-customers-js',
                        'vcrposCustomersData',
                        [
                            'ajaxUrl' => admin_url('admin-ajax.php'),
                            'nonce_get_customers' => wp_create_nonce('vcrpos_get_customers'),
                            'nonce_add_customer' => wp_create_nonce('vcrpos_add_customer'),
                            'nonce_edit_customer' => wp_create_nonce('vcrpos_edit_customer'),
                            'nonce_delete_customer' => wp_create_nonce('vcrpos_delete_customer'),
                            'strings' => [
                                'items' => __('items', 'velvet-chili-restaurant-pos'),
                                'loading_customers' => __('Loading customers...', 'velvet-chili-restaurant-pos'),
                                'no_customers' => __('No customers found.', 'velvet-chili-restaurant-pos'),
                                'failed_load' => __('Failed to load customers.', 'velvet-chili-restaurant-pos'),
                                'active' => __('Active', 'velvet-chili-restaurant-pos'),
                                'inactive' => __('Inactive', 'velvet-chili-restaurant-pos'),
                                'edit' => __('Edit', 'velvet-chili-restaurant-pos'),
                                'delete' => __('Delete', 'velvet-chili-restaurant-pos'),
                                'add_new_customer' => __('Add New Customer', 'velvet-chili-restaurant-pos'),
                                'edit_customer' => __('Edit Customer', 'velvet-chili-restaurant-pos'),
                                'save_customer' => __('Save Customer', 'velvet-chili-restaurant-pos'),
                                'update_customer' => __('Update Customer', 'velvet-chili-restaurant-pos'),
                                'name_required' => __('Please enter customer name', 'velvet-chili-restaurant-pos'),
                                'email_required' => __('Please enter customer email', 'velvet-chili-restaurant-pos'),
                                'email_invalid' => __('Please enter a valid email address', 'velvet-chili-restaurant-pos'),
                                'error' => __('Error:', 'velvet-chili-restaurant-pos'),
                                'request_failed' => __('Request failed. Please try again.', 'velvet-chili-restaurant-pos'),
                                'saving' => __('Saving...', 'velvet-chili-restaurant-pos'),
                                'updating' => __('Updating...', 'velvet-chili-restaurant-pos'),
                                'deleting' => __('Deleting...', 'velvet-chili-restaurant-pos'),
                                'confirm_delete' => __('Are you sure you want to delete this customer?', 'velvet-chili-restaurant-pos'),
                                'delete_failed' => __('Delete request failed. Please try again.', 'velvet-chili-restaurant-pos'),
                            ]
                        ]
                    );
                    break;

                case 'velvet-chili-restaurant-pos-area':
                    // Create helpers instance
                    $helpers = new Velvet_Chili_Restaurant_POS_Helpers();

                    wp_enqueue_script(
                        'vcrpos-pos-js',
                        VELVET_CHILI_URL . 'assets/js/pos.js',
                        ['jquery', 'vcrpos-admin-js'],
                        VELVET_CHILI_VERSION,
                        [
                            'in_footer' => true,
                            'strategy' => 'defer',
                        ]
                    );

                    wp_localize_script(
                        'vcrpos-pos-js',
                        'vcrpos_pos',
                        [
                            'ajaxUrl' => admin_url('admin-ajax.php'),
                            'currencySymbol' => $helpers->get_currency_symbol(),
                            'vatRate' => $helpers->get_vat_rate(),
                            'taxRate' => $helpers->get_tax_rate(),
                            'nonces' => [
                                'categories' => wp_create_nonce('vcrpos_get_categories_for_pos'),
                                'customers' => wp_create_nonce('vcrpos_get_customers_for_pos'),
                                'stocks' => wp_create_nonce('vcrpos_get_products_by_category'),
                                'saved' => wp_create_nonce('vcrpos_get_saved_sales'),
                                'load' => wp_create_nonce('vcrpos_load_saved_sale'),
                                'process' => wp_create_nonce('vcrpos_process_sale'),
                                'delete_saved' => wp_create_nonce('vcrpos_delete_saved_sale')
                            ],
                            'strings' => [
                                'allStocks' => __('All Stocks', 'velvet-chili-restaurant-pos'),
                                'loadingStocks' => __('Loading stocks...', 'velvet-chili-restaurant-pos'),
                                'noStocks' => __('No stocks found', 'velvet-chili-restaurant-pos'),
                                'inStock' => __('in stock', 'velvet-chili-restaurant-pos'),
                                'cartEmpty' => __('Cart is empty', 'velvet-chili-restaurant-pos'),
                                'confirmLoadSaved' => __('Loading saved sale will clear current cart. Continue?', 'velvet-chili-restaurant-pos'),
                                'confirmRemove' => __('Remove this item from cart?', 'velvet-chili-restaurant-pos'),
                                'confirmClear' => __('Clear cart?', 'velvet-chili-restaurant-pos'),
                                'cartEmptyAlert' => __('Cart is empty!', 'velvet-chili-restaurant-pos'),
                                'saleLoaded' => __('Saved sale loaded!', 'velvet-chili-restaurant-pos'),
                                'error' => __('Error:', 'velvet-chili-restaurant-pos'),
                                'loadingSaved' => __('Loading saved sales...', 'velvet-chili-restaurant-pos'),
                                'noSaved' => __('No saved sales', 'velvet-chili-restaurant-pos'),
                                'requestFailed' => __('An error occurred. Please try again.', 'velvet-chili-restaurant-pos'),
                                'confirmDeleteSaved' => __('Are you sure you want to delete this saved sale?', 'velvet-chili-restaurant-pos'),
                                'saleDeleted' => __('Saved sale deleted successfully!', 'velvet-chili-restaurant-pos'),
                                'deleteFailed' => __('Failed to delete saved sale. Please try again.', 'velvet-chili-restaurant-pos')
                            ]
                        ]
                    );
                    break;

                case 'velvet-chili-restaurant-pos-sales':
                    // Get currency format directly
                    $currency = get_option('vcrpos_currency', '$');
                    $position = get_option('vcrpos_currency_position', 'left');
                    $formatted_amount = number_format(0, 2, '.', ',');

                    switch ($position) {
                        case 'right':
                            $currency_template = $formatted_amount . $currency;
                            break;
                        case 'left_space':
                            $currency_template = $currency . ' ' . $formatted_amount;
                            break;
                        case 'right_space':
                            $currency_template = $formatted_amount . ' ' . $currency;
                            break;
                        default:
                            $currency_template = $currency . $formatted_amount;
                    }

                    $helpers = new Velvet_Chili_Restaurant_POS_Helpers();
                    $shop_info = $helpers->get_shop_info();

                    wp_enqueue_script(
                        'vcrpos-sales-js',
                        VELVET_CHILI_URL . 'assets/js/sales.js',
                        ['jquery', 'vcrpos-admin-js'],
                        VELVET_CHILI_VERSION,
                        [
                            'in_footer' => true,
                            'strategy' => 'defer',
                        ]
                    );

                    wp_localize_script(
                        'vcrpos-sales-js',
                        'vcrposSalesData',
                        [
                            'ajaxUrl' => admin_url('admin-ajax.php'),
                            'nonce_get_sales' => wp_create_nonce('vcrpos_get_sales'),
                            'nonce_print_sale' => wp_create_nonce('vcrpos_print_sale'),
                            'nonce_delete_sale' => wp_create_nonce('vcrpos_delete_sale'),
                            'nonce_cancel_sale' => wp_create_nonce('vcrpos_cancel_sale'),
                            'currency_template' => $currency_template,
                            'shop_info' => $shop_info,
                            'strings' => [
                                'items' => __('items', 'velvet-chili-restaurant-pos'),
                                'loading_sales' => __('Loading sales...', 'velvet-chili-restaurant-pos'),
                                'no_sales_matching' => __('No sales found matching your criteria.', 'velvet-chili-restaurant-pos'),
                                'no_sales' => __('No sales found.', 'velvet-chili-restaurant-pos'),
                                'failed_load' => __('Failed to load sales.', 'velvet-chili-restaurant-pos'),
                                'na' => __('N/A', 'velvet-chili-restaurant-pos'),
                                'walkin_customer' => __('Walk-in Customer', 'velvet-chili-restaurant-pos'),
                                'saved' => __('Saved', 'velvet-chili-restaurant-pos'),
                                'print' => __('Print', 'velvet-chili-restaurant-pos'),
                                'delete' => __('Delete', 'velvet-chili-restaurant-pos'),
                                'pdf' => __('PDF', 'velvet-chili-restaurant-pos'),
                                'cancel' => __('Cancel / Refund', 'velvet-chili-restaurant-pos'),
                                'cannot_print' => __('Cannot print: No sale ID available', 'velvet-chili-restaurant-pos'),
                                'error' => __('Error:', 'velvet-chili-restaurant-pos'),
                                'request_failed' => __('Request failed:', 'velvet-chili-restaurant-pos'),
                                'confirm_delete' => __('Are you sure you want to delete this sale? This action cannot be undone.', 'velvet-chili-restaurant-pos'),
                                'confirm_cancel' => __('Are you sure you want to cancel/refund this sale? Stock will be restored.', 'velvet-chili-restaurant-pos'),
                                'canceling' => __('Canceling...', 'velvet-chili-restaurant-pos'),
                                'deleting' => __('Deleting...', 'velvet-chili-restaurant-pos'),
                                'delete_failed' => __('Delete request failed. Please try again.', 'velvet-chili-restaurant-pos'),

                                // Invoice strings
                                'invoice' => __('Invoice', 'velvet-chili-restaurant-pos'),
                                'phone' => __('Phone:', 'velvet-chili-restaurant-pos'),
                                'customer' => __('Customer:', 'velvet-chili-restaurant-pos'),
                                'mobile' => __('Mobile:', 'velvet-chili-restaurant-pos'),
                                'email' => __('Email:', 'velvet-chili-restaurant-pos'),
                                'address' => __('Address:', 'velvet-chili-restaurant-pos'),
                                'order_type' => __('Order Type:', 'velvet-chili-restaurant-pos'),
                                'cooking_instructions' => __('Cooking Instructions:', 'velvet-chili-restaurant-pos'),
                                'date' => __('Date:', 'velvet-chili-restaurant-pos'),
                                'status' => __('Status:', 'velvet-chili-restaurant-pos'),
                                'item' => __('Item', 'velvet-chili-restaurant-pos'),
                                'quantity' => __('Quantity', 'velvet-chili-restaurant-pos'),
                                'price' => __('Price', 'velvet-chili-restaurant-pos'),
                                'total' => __('Total', 'velvet-chili-restaurant-pos'),
                                'no_items' => __('No items found', 'velvet-chili-restaurant-pos'),
                                'net_price' => __('Net Price:', 'velvet-chili-restaurant-pos'),
                                'tax' => __('Tax:', 'velvet-chili-restaurant-pos'),
                                'vat' => __('VAT:', 'velvet-chili-restaurant-pos'),
                                'shipping' => __('Shipping:', 'velvet-chili-restaurant-pos'),
                                'discount' => __('Discount:', 'velvet-chili-restaurant-pos'),
                                'grand_total' => __('Grand Total:', 'velvet-chili-restaurant-pos'),
                                'note' => __('Note:', 'velvet-chili-restaurant-pos'),
                            ]
                        ]
                    );
                    break;

                case 'velvet-chili-restaurant-pos-accounting':
                    $currency = get_option('vcrpos_currency', '$');
                    $position = get_option('vcrpos_currency_position', 'left');
                    $formatted_amount = number_format(0, 2, '.', ',');

                    switch ($position) {
                        case 'right':
                            $currency_template = $formatted_amount . $currency;
                            break;
                        case 'left_space':
                            $currency_template = $currency . ' ' . $formatted_amount;
                            break;
                        case 'right_space':
                            $currency_template = $formatted_amount . ' ' . $currency;
                            break;
                        default:
                            $currency_template = $currency . $formatted_amount;
                    }

                    // Get current date
                    $date_format = get_option('vcrpos_date_format', 'Y-m-d');
                    $current_date = gmdate($date_format);

                    wp_enqueue_script(
                        'vcrpos-accounting-js',
                        VELVET_CHILI_URL . 'assets/js/accounting.js',
                        ['jquery', 'vcrpos-admin-js'],
                        VELVET_CHILI_VERSION,
                        [
                            'in_footer' => true,
                            'strategy' => 'defer',
                        ]
                    );
                    wp_localize_script(
                        'vcrpos-accounting-js',
                        'vcrposAccountingData',
                        [
                            'ajaxUrl' => admin_url('admin-ajax.php'),
                            'nonce_get_entries' => wp_create_nonce('vcrpos_get_accounting_entries'),
                            'nonce_add_entry' => wp_create_nonce('vcrpos_add_accounting_entry'),
                            'nonce_delete_entry' => wp_create_nonce('vcrpos_delete_accounting_entry'),
                            'currency_template' => $currency_template,
                            'current_date' => $current_date,
                            'strings' => [
                                'items' => __('items', 'velvet-chili-restaurant-pos'),
                                'saving' => __('Saving...', 'velvet-chili-restaurant-pos'),
                                'save_entry' => __('Save Entry', 'velvet-chili-restaurant-pos'),
                                'loading_entries' => __('Loading accounting entries...', 'velvet-chili-restaurant-pos'),
                                'no_entries' => __('No accounting entries found.', 'velvet-chili-restaurant-pos'),
                                'failed_load' => __('Failed to load accounting entries.', 'velvet-chili-restaurant-pos'),
                                'amount_required' => __('Please enter either income or expense amount', 'velvet-chili-restaurant-pos'),
                                'error' => __('Error:', 'velvet-chili-restaurant-pos'),
                                'request_failed' => __('Request failed. Please try again.', 'velvet-chili-restaurant-pos'),
                                'confirm_delete' => __('Are you sure you want to delete this accounting entry?', 'velvet-chili-restaurant-pos'),
                                'deleting' => __('Deleting...', 'velvet-chili-restaurant-pos'),
                                'delete_failed' => __('Delete request failed. Please try again.', 'velvet-chili-restaurant-pos'),
                                'delete' => __('Delete', 'velvet-chili-restaurant-pos'),
                            ]
                        ]
                    );
                    break;
            }
        }
    }
}