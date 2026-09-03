<?php
/**
 * Product Management
 *
 * @package Velvet_Chili_Restaurant_POS
 * @since   1.0.0
 */
if (!defined('ABSPATH'))
    exit;

class Velvet_Chili_Restaurant_POS_Products
{
    public function __construct()
    {
        add_action('wp_ajax_vcrpos_add_product', [$this, 'ajax_add_vcrpos_product']);
        add_action('wp_ajax_vcrpos_get_products', [$this, 'ajax_get_vcrpos_products']);
        add_action('wp_ajax_vcrpos_edit_product', [$this, 'ajax_edit_vcrpos_product']);
        add_action('wp_ajax_vcrpos_delete_product', [$this, 'ajax_delete_vcrpos_product']);
        add_action('wp_ajax_vcrpos_get_categories_for_products', [$this, 'ajax_get_vcrpos_categories_for_products']);
    }

    /**
     * Render the products page
     */
    public function render_page()
    {
        ?>
<div class="wrap vcrpos-products-page">
    <h1 class="wp-heading-inline mb-3">
        <?php esc_html_e('Products', 'velvet-chili-restaurant-pos'); ?>
    </h1>
    <hr class="wp-header-end">

    <div class="row mt-3">
        <!-- Left: Add/Edit Product Form -->
        <div class="col-lg-4">
            <div class="bg-light p-4 rounded shadow-sm">
                <h2 id="form-title" class="mb-3 mt-1">
                    <?php esc_html_e('Add New Product', 'velvet-chili-restaurant-pos'); ?>
                </h2>
                <form id="add-product-form" method="post" enctype="multipart/form-data">
                    <?php wp_nonce_field('vcrpos_add_product', 'product_nonce'); ?>
                    <input type="hidden" id="product-id" name="id" value="">

                    <div class="mb-3">
                        <label for="product-name" class="form-label">
                            <?php esc_html_e('Product Name', 'velvet-chili-restaurant-pos'); ?> <span
                                class="text-danger">*</span>
                        </label>
                        <input name="name" id="product-name" type="text" class="form-control" value="" required>
                    </div>

                    <div class="mb-3">
                        <label for="product-category" class="form-label">
                            <?php esc_html_e('Category', 'velvet-chili-restaurant-pos'); ?> <span
                                class="text-danger">*</span>
                        </label>
                        <select name="fk_category_id" id="product-category" class="form-control" required>
                            <option value="">
                                <?php esc_html_e('Select Category', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="product-image" class="form-label">
                            <?php esc_html_e('Product Image', 'velvet-chili-restaurant-pos'); ?>
                        </label>
                        <input name="image" id="product-image" type="file" class="form-control" accept="image/*">
                        <div id="image-preview" class="mt-2" style="display: none;">
                            <img id="preview-img" class="img-thumbnail" style="max-height: 150px;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="product-status" class="form-label">
                            <?php esc_html_e('Status', 'velvet-chili-restaurant-pos'); ?>
                        </label>
                        <select name="status" id="product-status" class="form-control">
                            <option value="active">
                                <?php esc_html_e('Active', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="inactive">
                                <?php esc_html_e('Inactive', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                        </select>
                    </div>

                    <div class="d-flex mt-4">
                        <button type="submit" id="submit-product" class="btn-primary mr-2">
                            <span
                                class="btn-text"><?php esc_html_e('Save Product', 'velvet-chili-restaurant-pos'); ?></span>
                            <span class="spinner" style="display: none; margin-left: 5px;"></span>
                        </button>
                        <button type="button" id="cancel-edit" class="btn-secondary" style="display: none;">
                            <?php esc_html_e('Cancel', 'velvet-chili-restaurant-pos'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Right: Products Table -->
        <div class="col-lg-8">
            <div class="bg-light p-3 rounded shadow-sm border">
                <h2 class="h5 mb-3 fw-semibold">
                    <?php esc_html_e('All Products', 'velvet-chili-restaurant-pos'); ?>
                </h2>

                <!-- Search Box -->
                <div class="search-section mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <div class="search-group flex-grow-1">
                            <label for="product-search" class="form-label mb-1">
                                <?php esc_html_e('Search Products', 'velvet-chili-restaurant-pos'); ?>
                            </label>
                            <div class="d-flex align-items-center gap-2">
                                <div class="position-relative flex-grow-1">
                                    <input type="text" id="product-search" class="form-control form-control-sm"
                                        placeholder="<?php esc_attr_e('Product name', 'velvet-chili-restaurant-pos'); ?>">
                                    <button type="button" id="clear-search"
                                        class="btn btn-sm btn-link text-decoration-none position-absolute end-0 top-50 translate-middle-y"
                                        style="display: none; padding: 0;">
                                        <span class="text-muted fs-5">×</span>
                                    </button>
                                </div>
                            </div>
                            <div class="form-text">
                                <?php esc_html_e('Search by product name', 'velvet-chili-restaurant-pos'); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered mb-2">
                        <thead>
                            <tr class="bg-primary text-white">
                                <th width="80"><?php esc_html_e('Image', 'velvet-chili-restaurant-pos'); ?></th>
                                <th><?php esc_html_e('Name', 'velvet-chili-restaurant-pos'); ?></th>
                                <th width="120"><?php esc_html_e('Category', 'velvet-chili-restaurant-pos'); ?>
                                </th>
                                <th width="100"><?php esc_html_e('Status', 'velvet-chili-restaurant-pos'); ?></th>
                                <th width="120" class="text-right">
                                    <?php esc_html_e('Actions', 'velvet-chili-restaurant-pos'); ?></th>
                            </tr>
                        </thead>
                        <tbody id="product-list" class="bg-white">
                            <tr>
                                <td colspan="5" class="text-center p-4">
                                    <span class="spinner is-active"></span>
                                    <?php esc_html_e('Loading products...', 'velvet-chili-restaurant-pos'); ?>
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

    /** Get categories for product form */
    public function ajax_get_vcrpos_categories_for_products()
    {
        // Verify nonce - sanitize the input first
        $nonce = sanitize_text_field(wp_unslash($_REQUEST['nonce'] ?? ''));
        if (!wp_verify_nonce($nonce, 'vcrpos_get_categories_for_products')) {
            wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'), 403);
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'velvet_chili_categories';
        $category_status = 'active';

        // Get categories with caching
        $cache_key = 'vcrpos_active_categories';
        $categories = wp_cache_get($cache_key, 'velvet-chili-restaurant-pos');

        if (false === $categories) {
            $categories = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT id, name FROM {$table_name} WHERE status = %s ORDER BY name ASC",
                    $category_status
                )
            );

            // Cache for 5 minutes
            wp_cache_set($cache_key, $categories, 'velvet-chili-restaurant-pos', 300);
        }

        wp_send_json_success($categories);
    }

    /** Get all products with pagination and search */
    public function ajax_get_vcrpos_products()
    {
        // Verify nonce - sanitize the input first
        $nonce = sanitize_text_field(wp_unslash($_REQUEST['nonce'] ?? ''));
        if (!wp_verify_nonce($nonce, 'vcrpos_get_products')) {
            wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'), 403);
        }

        global $wpdb;
        $products_table = $wpdb->prefix . 'velvet_chili_products';
        $categories_table = $wpdb->prefix . 'velvet_chili_categories';

        // Get parameters with defaults
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $per_page = isset($_GET['per_page']) ? intval($_GET['per_page']) : 10;
        $search = isset($_GET['search']) ? sanitize_text_field(wp_unslash($_GET['search'])) : '';

        // Check if specific product is requested
        $product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if ($product_id > 0) {
            $products = $wpdb->get_results($wpdb->prepare(
                "SELECT p.*, c.name as category_name 
            FROM {$products_table} p 
            LEFT JOIN {$categories_table} c ON p.fk_category_id = c.id 
            WHERE p.id = %d",
                $product_id
            ));

            wp_send_json_success(['products' => $products]);
        }

        // Generate cache key based on search and pagination
        $cache_key = 'vcrpos_products_' . md5($search . '_' . $page . '_' . $per_page);
        $cached_data = wp_cache_get($cache_key, 'velvet-chili-restaurant-pos');

        if (false !== $cached_data) {
            wp_send_json_success($cached_data);
        }

        // Build query based on search
        if (!empty($search)) {
            $search_like = '%' . $wpdb->esc_like($search) . '%';
            $total_items = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$products_table} p WHERE p.name LIKE %s",
                $search_like
            ));

            // Calculate pagination
            $total_pages = ceil($total_items / $per_page);
            $total_pages = max(1, $total_pages);
            $offset = ($page - 1) * $per_page;

            $products = $wpdb->get_results($wpdb->prepare(
                "SELECT p.*, c.name as category_name 
            FROM {$products_table} p 
            LEFT JOIN {$categories_table} c ON p.fk_category_id = c.id 
            WHERE p.name LIKE %s 
            ORDER BY p.created_at DESC 
            LIMIT %d OFFSET %d",
                $search_like,
                $per_page,
                $offset
            ));
        } else {
            $total_items = $wpdb->get_var("SELECT COUNT(*) FROM {$products_table} p");

            // Calculate pagination
            $total_pages = ceil($total_items / $per_page);
            $total_pages = max(1, $total_pages);
            $offset = ($page - 1) * $per_page;

            $products = $wpdb->get_results($wpdb->prepare(
                "SELECT p.*, c.name as category_name 
            FROM {$products_table} p 
            LEFT JOIN {$categories_table} c ON p.fk_category_id = c.id 
            ORDER BY p.created_at DESC 
            LIMIT %d OFFSET %d",
                $per_page,
                $offset
            ));
        }

        $response_data = [
            'products' => $products ?: [],
            'pagination' => [
                'current_page' => $page,
                'per_page' => $per_page,
                'total_items' => (int) $total_items,
                'total_pages' => $total_pages
            ]
        ];

        // Cache the results for 2 minutes
        wp_cache_set($cache_key, $response_data, 'velvet-chili-restaurant-pos', 120);

        wp_send_json_success($response_data);
    }

    /** Add product */
    public function ajax_add_vcrpos_product()
    {
        // Verify nonce
        if (!check_ajax_referer('vcrpos_add_product', 'nonce', false)) {
            wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'), 403);
        }
        if (!Velvet_Chili_Restaurant_POS_Helpers::current_user_can('vcrpos_manage_products')) {
            wp_send_json_error(__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'velvet_chili_products';

        // Get and sanitize input
        $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
        $fk_category_id = isset($_POST['fk_category_id']) ? intval($_POST['fk_category_id']) : 0;
        $status = isset($_POST['status']) ? sanitize_text_field(wp_unslash($_POST['status'])) : 'active';

        // Validate required fields
        if (empty($name)) {
            wp_send_json_error(__('Product name is required', 'velvet-chili-restaurant-pos'));
        }

        if ($fk_category_id <= 0) {
            wp_send_json_error(__('Please select a valid category', 'velvet-chili-restaurant-pos'));
        }

        // Check for duplicate product name in same category
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$table_name} WHERE name = %s AND fk_category_id = %d",
            $name,
            $fk_category_id
        ));

        if ($existing) {
            wp_send_json_error(__('Product name already exists in this category', 'velvet-chili-restaurant-pos'));
        }

        // Handle image upload if provided
        $image_url = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload = wp_handle_upload($_FILES['image'], array('test_form' => false));
            if (isset($upload['url']) && !isset($upload['error'])) {
                $image_url = $upload['url'];
            }
        }

        // Insert the product
        $result = $wpdb->insert($table_name, [
            'name' => $name,
            'fk_category_id' => $fk_category_id,
            'image' => $image_url,
            'status' => $status,
            'created_at' => current_time('mysql')
        ], ['%s', '%d', '%s', '%s', '%s']);

        if ($result === false) {
            wp_send_json_error(__('Database error: Failed to add product', 'velvet-chili-restaurant-pos'));
        }

        $this->clear_vcrpos_product_caches();

        wp_send_json_success(__('Product added successfully', 'velvet-chili-restaurant-pos'));
    }

    /** Edit product */
    public function ajax_edit_vcrpos_product()
    {
        // Verify nonce
        if (!check_ajax_referer('vcrpos_edit_product', 'nonce', false)) {
            wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'), 403);
        }
        if (!Velvet_Chili_Restaurant_POS_Helpers::current_user_can('vcrpos_manage_products')) {
            wp_send_json_error(__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'velvet_chili_products';

        // Get and validate ID
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        if ($id <= 0) {
            wp_send_json_error(__('Invalid product ID', 'velvet-chili-restaurant-pos'));
        }

        // Get and sanitize input
        $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
        $fk_category_id = isset($_POST['fk_category_id']) ? intval($_POST['fk_category_id']) : 0;
        $status = isset($_POST['status']) ? sanitize_text_field(wp_unslash($_POST['status'])) : 'active';

        // Validate required fields
        if (empty($name)) {
            wp_send_json_error(__('Product name is required', 'velvet-chili-restaurant-pos'));
        }

        if ($fk_category_id <= 0) {
            wp_send_json_error(__('Please select a valid category', 'velvet-chili-restaurant-pos'));
        }

        // Check if product name already exists (excluding current product)
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$table_name} WHERE name = %s AND fk_category_id = %d AND id != %d",
            $name,
            $fk_category_id,
            $id
        ));

        if ($existing) {
            wp_send_json_error(__('Product name already exists in this category', 'velvet-chili-restaurant-pos'));
        }

        // Prepare update data
        $update_data = [
            'name' => $name,
            'fk_category_id' => $fk_category_id,
            'status' => $status
        ];
        $format = ['%s', '%d', '%s'];

        // Handle image upload if new image provided
        if (isset($_FILES['image']['error']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload = wp_handle_upload($_FILES['image'], array('test_form' => false));
            if (isset($upload['url']) && !isset($upload['error'])) {
                $update_data['image'] = $upload['url'];
                $format[] = '%s';
            }
        }

        $result = $wpdb->update($table_name, $update_data, ['id' => $id], $format, ['%d']);

        if ($result === false) {
            wp_send_json_error(__('Database error: Failed to update product', 'velvet-chili-restaurant-pos'));
        }

        $this->clear_vcrpos_product_caches();

        wp_send_json_success(__('Product updated successfully', 'velvet-chili-restaurant-pos'));
    }

    /** Delete product */
    public function ajax_delete_vcrpos_product()
    {
        // Verify nonce
        if (!check_ajax_referer('vcrpos_delete_product', 'nonce', false)) {
            wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'), 403);
        }
        if (!Velvet_Chili_Restaurant_POS_Helpers::current_user_can('vcrpos_manage_products')) {
            wp_send_json_error(__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
        }

        global $wpdb;
        $table = $wpdb->prefix . 'velvet_chili_products';
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

        if ($id <= 0) {
            wp_send_json_error(__('Invalid product ID', 'velvet-chili-restaurant-pos'));
        }

        $result = $wpdb->delete($table, ['id' => $id], ['%d']);

        if ($result === false) {
            wp_send_json_error(__('Database error: Failed to delete product', 'velvet-chili-restaurant-pos'));
        }

        $this->clear_vcrpos_product_caches();

        wp_send_json_success(__('Product deleted successfully', 'velvet-chili-restaurant-pos'));
    }

    /**
     * Clear all product-related caches
     */
    private function clear_vcrpos_product_caches()
    {
        // Delete object cache entries
        wp_cache_delete('vcrpos_products_all', 'velvet-chili-restaurant-pos');
        wp_cache_delete('vcrpos_products_active', 'velvet-chili-restaurant-pos');
        wp_cache_delete('vcrpos_active_categories', 'velvet-chili-restaurant-pos');

        // Clear transients pattern
        $patterns = [
            '_transient_vcrpos_products_%',
            '_transient_timeout_vcrpos_products_%',
            '_transient_vcrpos_product_exists_%',
            '_transient_timeout_vcrpos_product_exists_%',
            '_transient_vcrpos_product_category_%',
            '_transient_timeout_vcrpos_product_category_%'
        ];

        global $wpdb;
        foreach ($patterns as $pattern) {
            $wpdb->query($wpdb->prepare(
                "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
                $pattern
            ));
        }
    }
}