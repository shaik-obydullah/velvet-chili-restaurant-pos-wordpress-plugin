<?php
/**
 * Product Categories Management
 *
 * @package Velvet_Chili_Restaurant_POS
 * @since   1.0.0
 */
if (!defined('ABSPATH'))
    exit;

class Velvet_Chili_Restaurant_POS_Categories
{
    public function __construct()
    {
        add_action('wp_ajax_vcrpos_add_product_category', [$this, 'ajax_add_vcrpos_category']);
        add_action('wp_ajax_vcrpos_get_product_categories', [$this, 'ajax_get_vcrpos_categories']);
        add_action('wp_ajax_vcrpos_edit_product_category', [$this, 'ajax_edit_vcrpos_category']);
        add_action('wp_ajax_vcrpos_delete_product_category', [$this, 'ajax_delete_vcrpos_category']);
    }

    /**
     * Render the categories page
     */
    public function render_page()
    {
        ?>
<div class="wrap">
    <h1 class="wp-heading-inline mb-3">
        <?php esc_html_e('Product Categories', 'velvet-chili-restaurant-pos'); ?>
    </h1>
    <hr class="wp-header-end">

    <div class="row">
        <!-- Left Column: Form -->
        <div class="col-lg-4">
            <div class="bg-light p-4 rounded shadow-sm mb-3">
                <h2 id="form-title" class="mb-3 mt-1">
                    <?php esc_html_e('Add New Category', 'velvet-chili-restaurant-pos'); ?>
                </h2>
                <form id="add-category-form" method="post" class="form-group">
                    <?php wp_nonce_field('vcrpos_add_product_category', 'product_category_nonce'); ?>
                    <input type="hidden" id="category-id" name="id" value="">

                    <div class="form-group mb-3">
                        <label for="category-name" class="form-label">
                            <?php esc_html_e('Name', 'velvet-chili-restaurant-pos'); ?>
                            <span class="text-danger">*</span>
                        </label>
                        <input name="name" id="category-name" type="text" class="form-control" value="" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="category-status" class="form-label">
                            <?php esc_html_e('Status', 'velvet-chili-restaurant-pos'); ?>
                        </label>
                        <select name="status" id="category-status" class="form-control">
                            <option value="active">
                                <?php esc_html_e('Active', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="inactive">
                                <?php esc_html_e('Inactive', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                        </select>
                    </div>

                    <div class="d-flex mt-3">
                        <button type="submit" id="submit-category" class="btn btn-primary mr-2">
                            <span class="btn-text">
                                <?php esc_html_e('Save Category', 'velvet-chili-restaurant-pos'); ?>
                            </span>
                            <span class="spinner" style="display: none;"></span>
                        </button>

                        <button type="button" id="cancel-edit" class="btn btn-secondary" style="display: none;">
                            <?php esc_html_e('Cancel', 'velvet-chili-restaurant-pos'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Column: Table -->
        <div class="col-lg-8">
            <div class="bg-light p-4 rounded shadow-sm">
                <h2 class="mb-3 mt-1">
                    <?php esc_html_e('All Categories', 'velvet-chili-restaurant-pos'); ?>
                </h2>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr class="bg-primary text-white">
                                <th><?php esc_html_e('Name', 'velvet-chili-restaurant-pos'); ?></th>
                                <th><?php esc_html_e('Status', 'velvet-chili-restaurant-pos'); ?></th>
                                <th class="text-right">
                                    <?php esc_html_e('Actions', 'velvet-chili-restaurant-pos'); ?></th>
                            </tr>
                        </thead>
                        <tbody id="category-list" class="bg-white">
                            <tr>
                                <td colspan="3" class="text-center">
                                    <span class="spinner is-active"></span>
                                    <?php esc_html_e('Loading categories...', 'velvet-chili-restaurant-pos'); ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
<?php
    }

    /** Get all categories */
    public function ajax_get_vcrpos_categories()
    {
        // Verify nonce - sanitize the input first
        $nonce = sanitize_text_field(wp_unslash($_REQUEST['nonce'] ?? ''));
        if (!wp_verify_nonce($nonce, 'vcrpos_get_product_categories')) {
            wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'velvet_chili_categories';

        // Get categories with caching
        $cache_key = 'vcrpos_categories_all';
        $categories = wp_cache_get($cache_key, 'velvet-chili-restaurant-pos');

        if (false === $categories) {
            $categories = $wpdb->get_results(
                "SELECT id, name, status FROM {$table_name} ORDER BY id DESC"
            );

            // Cache for 5 minutes
            wp_cache_set($cache_key, $categories, 'velvet-chili-restaurant-pos', 300);
        }

        // Send response
        wp_send_json_success($categories);
    }

    /** Add category */
    public function ajax_add_vcrpos_category()
    {
        // Verify nonce - sanitize the input first
        $nonce = sanitize_text_field(wp_unslash($_REQUEST['nonce'] ?? ''));
        if (!wp_verify_nonce($nonce, 'vcrpos_add_product_category')) {
            wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'));
        }

        if (!Velvet_Chili_Restaurant_POS_Helpers::current_user_can('vcrpos_manage_products')) {
            wp_send_json_error(__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'velvet_chili_categories';

        // Unslash and sanitize input
        $name = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
        $status = in_array(wp_unslash($_POST['status'] ?? ''), ['active', 'inactive']) ?
            sanitize_text_field(wp_unslash($_POST['status'])) : 'active';

        if (empty($name)) {
            wp_send_json_error(__('Category name is required', 'velvet-chili-restaurant-pos'));
        }

        // Check if category name already exists with caching
        $cache_key = 'vcrpos_category_exists_' . md5($name);
        $existing = wp_cache_get($cache_key, 'velvet-chili-restaurant-pos');

        if (false === $existing) {
            $existing = $wpdb->get_var($wpdb->prepare(
                "SELECT id FROM {$table_name} WHERE name = %s",
                $name
            ));

            wp_cache_set($cache_key, $existing, 'velvet-chili-restaurant-pos', 300);
        }

        if ($existing) {
            wp_send_json_error(__('Category name already exists', 'velvet-chili-restaurant-pos'));
        }

        $result = $wpdb->insert(
            $table_name,
            array(
                'name' => $name,
                'status' => $status
            ),
            array(
                '%s',
                '%s'
            )
        );

        if ($result === false) {
            wp_send_json_error(__('Failed to add category', 'velvet-chili-restaurant-pos'));
        }

        // Clear all related caches
        $this->clear_vcrpos_category_caches();

        wp_send_json_success(__('Category added successfully', 'velvet-chili-restaurant-pos'));
    }

    /** Edit category */
    public function ajax_edit_vcrpos_category()
    {
        // Verify nonce - sanitize the input first
        $nonce = sanitize_text_field(wp_unslash($_REQUEST['nonce'] ?? ''));
        if (!wp_verify_nonce($nonce, 'vcrpos_edit_product_category')) {
            wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'));
        }
        if (!Velvet_Chili_Restaurant_POS_Helpers::current_user_can('vcrpos_manage_products')) {
            wp_send_json_error(__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'velvet_chili_categories';

        $id = intval($_POST['id'] ?? 0);
        $name = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
        $status = in_array(wp_unslash($_POST['status'] ?? ''), ['active', 'inactive']) ?
            sanitize_text_field(wp_unslash($_POST['status'])) : 'active';

        if (!$id || empty($name)) {
            wp_send_json_error('Invalid data provided');
        }

        // Check if category name already exists (excluding current category) with caching
        $cache_key = 'vcrpos_category_exists_' . md5($name . '_' . $id);
        $existing = wp_cache_get($cache_key, 'velvet-chili-restaurant-pos');

        if (false === $existing) {
            $existing = $wpdb->get_var($wpdb->prepare(
                "SELECT id FROM {$table_name} WHERE name = %s AND id != %d",
                $name,
                $id
            ));
            wp_cache_set($cache_key, $existing, 'velvet-chili-restaurant-pos', 300);
        }

        if ($existing) {
            wp_send_json_error(__('Category name already exists', 'velvet-chili-restaurant-pos'));
        }

        $result = $wpdb->update(
            "{$table_name}",
            array(
                'name' => $name,
                'status' => $status
            ),
            array(
                'id' => $id
            ),
            array(
                '%s',
                '%s'
            ),
            array(
                '%d'
            )
        );

        if ($result === false) {
            wp_send_json_error('Failed to update category');
        }

        // Clear all related caches
        $this->clear_vcrpos_category_caches();

        wp_send_json_success('Category updated successfully');
    }

    /** Delete category */
    public function ajax_delete_vcrpos_category()
    {
        // Verify nonce - sanitize the input first
        $nonce = sanitize_text_field(wp_unslash($_REQUEST['nonce'] ?? ''));
        if (!wp_verify_nonce($nonce, 'vcrpos_delete_product_category')) {
            wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'));
        }
        if (!Velvet_Chili_Restaurant_POS_Helpers::current_user_can('vcrpos_manage_products')) {
            wp_send_json_error(__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'velvet_chili_categories';
        $id = intval($_POST['id'] ?? 0);

        if (!$id) {
            wp_send_json_error('Invalid category ID');
        }

        $result = $wpdb->delete(
            $table_name,
            array('id' => $id),
            array('%d')
        );

        if ($result === false) {
            wp_send_json_error('Failed to delete category');
        }

        // Clear all related caches
        $this->clear_vcrpos_category_caches();

        wp_send_json_success('Category deleted successfully');
    }

    /**
     * Clear all category-related caches
     */
    private function clear_vcrpos_category_caches()
    {
        // Delete cache
        wp_cache_delete('vcrpos_categories_all', 'velvet-chili-restaurant-pos');
        wp_cache_delete('vcrpos_categories_active', 'velvet-chili-restaurant-pos');

        global $wpdb;

        // Remove transient entries
        $transient_like = '_transient_vcrpos_category_exists_%';
        $wpdb->query(
            $wpdb->prepare(
                "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
                $transient_like
            )
        );

        $transient_timeout_like = '_transient_timeout_vcrpos_category_exists_%';
        $wpdb->query(
            $wpdb->prepare(
                "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
                $transient_timeout_like
            )
        );
    }
}