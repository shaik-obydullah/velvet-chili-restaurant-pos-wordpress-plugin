<?php
/**
 * Sales Management
 *
 * @package Velvet_Chili_Restaurant_POS
 * @since   1.0.0
 */

if (!defined('ABSPATH')) {
	exit;
}

class Velvet_Chili_Restaurant_POS_Sales
{
	public function __construct()
	{
		add_action('wp_ajax_vcrpos_get_sales', array($this, 'ajax_get_vcrpos_sales'));
		add_action('wp_ajax_vcrpos_delete_sale', array($this, 'ajax_delete_vcrpos_sale'));
		add_action('wp_ajax_vcrpos_print_sale', array($this, 'ajax_print_vcrpos_sale'));
		add_action('wp_ajax_vcrpos_cancel_sale', array($this, 'ajax_cancel_vcrpos_sale'));
		add_action('admin_post_vcrpos_export_sales_csv', array($this, 'export_vcrpos_sales_csv'));
		add_action('admin_post_vcrpos_download_sale_pdf', array($this, 'download_vcrpos_sale_pdf'));
	}

	/**
	 * Get sales table name
	 *
	 * @return string
	 */
	private function get_sales_table_name()
	{
		global $wpdb;
		return $wpdb->prefix . 'velvet_chili_sales';
	}

	/**
	 * Get customers table name
	 *
	 * @return string
	 */
	private function get_customers_table_name()
	{
		global $wpdb;
		return $wpdb->prefix . 'velvet_chili_customers';
	}

	/**
	 * Get sale details table name
	 *
	 * @return string
	 */
	private function get_sale_details_table_name()
	{
		global $wpdb;
		return $wpdb->prefix . 'velvet_chili_sale_details';
	}

	/**
	 * Get products table name
	 *
	 * @return string
	 */
	private function get_products_table_name()
	{
		global $wpdb;
		return $wpdb->prefix . 'velvet_chili_products';
	}

	/**
	 * Get stocks table name
	 *
	 * @return string
	 */
	private function get_stocks_table_name()
	{
		global $wpdb;
		return $wpdb->prefix . 'velvet_chili_stocks';
	}

	/**
	 * Get accounting table name
	 *
	 * @return string
	 */
	private function get_accounting_table_name()
	{
		global $wpdb;
		return $wpdb->prefix . 'velvet_chili_accounting';
	}

	/**
	 * Render the sales page
	 */
	public function render_page()
	{
		?>
<div class="wrap">
    <h1 class="wp-heading-inline mb-3">
        <?php esc_html_e('Sales Management', 'velvet-chili-restaurant-pos'); ?>
    </h1>
    <hr class="wp-header-end">

    <div class="row">
        <div class="col-lg-12">
            <div class="bg-light p-4 rounded shadow-sm border">
                <h2 class="h5 mb-3 fw-semibold">
                    <?php esc_html_e('Sales History', 'velvet-chili-restaurant-pos'); ?>
                </h2>

                <!-- Search and Filter Section - Matches Stock page -->
                <div class="search-section mb-4 p-3 bg-white border rounded shadow-sm">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <div class="search-group flex-grow-1">
                            <label for="search-invoice" class="form-label mb-1">
                                <?php esc_html_e('Search Invoice', 'velvet-chili-restaurant-pos'); ?>
                            </label>
                            <div class="d-flex align-items-center gap-2">
                                <div class="position-relative flex-grow-1">
                                    <input type="text" id="search-invoice" class="form-control form-control-sm"
                                        placeholder="<?php esc_attr_e('Invoice number...', 'velvet-chili-restaurant-pos'); ?>">
                                    <button type="button" id="clear-invoice-search"
                                        class="btn btn-sm btn-link text-decoration-none position-absolute end-0 top-50 translate-middle-y"
                                        style="display: none; padding: 0;">
                                        <span class="text-muted fs-5">×</span>
                                    </button>
                                </div>
                            </div>
                            <div class="form-text">
                                <?php esc_html_e('Search by invoice number', 'velvet-chili-restaurant-pos'); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Filters Row - Fixed button alignment -->
                <div class="row g-2 mb-3">
                    <div class="col-md-3">
                        <label for="date-from" class="form-label small mb-1">
                            <?php esc_html_e('Date From', 'velvet-chili-restaurant-pos'); ?>
                        </label>
                        <input type="date" id="date-from" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label for="date-to" class="form-label small mb-1">
                            <?php esc_html_e('Date To', 'velvet-chili-restaurant-pos'); ?>
                        </label>
                        <input type="date" id="date-to" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label for="sale-type" class="form-label small mb-1">
                            <?php esc_html_e('Sale Type', 'velvet-chili-restaurant-pos'); ?>
                        </label>
                        <select id="sale-type" class="form-control form-control-sm">
                            <option value=""><?php esc_html_e('All Types', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="dineIn"><?php esc_html_e('Dine In', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="takeAway">
                                <?php esc_html_e('Take Away', 'velvet-chili-restaurant-pos'); ?></option>
                            <option value="pickUp"><?php esc_html_e('Pick Up', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="delivery">
                                <?php esc_html_e('Delivery', 'velvet-chili-restaurant-pos'); ?></option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="sale-status" class="form-label small mb-1">
                            <?php esc_html_e('Sale Status', 'velvet-chili-restaurant-pos'); ?>
                        </label>
                        <select id="sale-status" class="form-control form-control-sm">
                            <option value=""><?php esc_html_e('All Status', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="completed">
                                <?php esc_html_e('Completed', 'velvet-chili-restaurant-pos'); ?></option>
                            <option value="saveSale"><?php esc_html_e('Saved', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="pending"><?php esc_html_e('Pending', 'velvet-chili-restaurant-pos'); ?>
                            </option>
                            <option value="canceled">
                                <?php esc_html_e('Canceled', 'velvet-chili-restaurant-pos'); ?></option>
                        </select>
                    </div>
                </div>

                <!-- Action Buttons Row - Matches Stock page -->
                <div class="row g-2 mb-3">
                    <div class="col-md-12">
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" id="search-sales" class="btn btn-primary btn-sm">
                                <span
                                    class="btn-text"><?php esc_html_e('Search', 'velvet-chili-restaurant-pos'); ?></span>
                                <span class="spinner" style="display: none; margin-left: 5px;"></span>
                            </button>
                            <button type="button" id="reset-filters" class="btn btn-outline-secondary btn-sm ml-1">
                                <?php esc_html_e('Reset', 'velvet-chili-restaurant-pos'); ?>
                            </button>
                            <a href="<?php echo esc_url(admin_url('admin-post.php?action=vcrpos_export_sales_csv')); ?>"
                                id="export-csv" class="btn btn-success btn-sm ml-1">
                                <?php esc_html_e('Export CSV', 'velvet-chili-restaurant-pos'); ?>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Sales Table - Matches Stock page structure -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered mb-2">
                        <thead>
                            <tr class="bg-primary text-white">
                                <th width="120"><?php esc_html_e('Invoice ID', 'velvet-chili-restaurant-pos'); ?>
                                </th>
                                <th width="100"><?php esc_html_e('Date', 'velvet-chili-restaurant-pos'); ?></th>
                                <th><?php esc_html_e('Customer', 'velvet-chili-restaurant-pos'); ?></th>
                                <th width="100"><?php esc_html_e('Type', 'velvet-chili-restaurant-pos'); ?></th>
                                <th width="100"><?php esc_html_e('Net Price', 'velvet-chili-restaurant-pos'); ?>
                                </th>
                                <th width="80"><?php esc_html_e('Tax', 'velvet-chili-restaurant-pos'); ?></th>
                                <th width="80"><?php esc_html_e('Vat', 'velvet-chili-restaurant-pos'); ?></th>
                                <th width="100"><?php esc_html_e('Discount', 'velvet-chili-restaurant-pos'); ?>
                                </th>
                                <th width="120"><?php esc_html_e('Grand Total', 'velvet-chili-restaurant-pos'); ?>
                                </th>
                                <th width="100"><?php esc_html_e('Status', 'velvet-chili-restaurant-pos'); ?></th>
                                <th width="150" class="text-right">
                                    <?php esc_html_e('Actions', 'velvet-chili-restaurant-pos'); ?></th>
                            </tr>
                        </thead>
                        <tbody id="sales-list" class="bg-white">
                            <tr>
                                <td colspan="11" class="text-center p-4">
                                    <span class="spinner is-active"></span>
                                    <?php esc_html_e('Loading sales...', 'velvet-chili-restaurant-pos'); ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination - Exact same as Stock page -->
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

	/** Get sales with pagination and search */
	public function ajax_get_vcrpos_sales()
	{
		// Check nonce
		if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['nonce'] ?? '')), 'vcrpos_get_sales')) {
			wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'));
		}

		// Check capabilities
		if (!Velvet_Chili_Restaurant_POS_Helpers::current_user_can('vcrpos_manage_sales')) {
			wp_send_json_error(__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
		}

		global $wpdb;
		$sales_table = $this->get_sales_table_name();
		$customers_table = $this->get_customers_table_name();

		$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
		$per_page = isset($_GET['per_page']) ? max(1, intval($_GET['per_page'])) : 10;
		$search = isset($_GET['search']) ? sanitize_text_field(wp_unslash($_GET['search'])) : '';
		$date_from = isset($_GET['date_from']) ? sanitize_text_field(wp_unslash($_GET['date_from'])) : '';
		$date_to = isset($_GET['date_to']) ? sanitize_text_field(wp_unslash($_GET['date_to'])) : '';
		$sale_type = isset($_GET['sale_type']) ? sanitize_text_field(wp_unslash($_GET['sale_type'])) : '';
		$status = isset($_GET['status']) ? sanitize_text_field(wp_unslash($_GET['status'])) : '';

		$offset = ($page - 1) * $per_page;

		// Build WHERE clause
		$where_clause = '1=1';
		$prepare_args = array();

		if (!empty($search)) {
			$where_clause .= ' AND s.invoice_id LIKE %s';
			$prepare_args[] = '%' . $wpdb->esc_like($search) . '%';
		}

		if (!empty($date_from)) {
			$where_clause .= ' AND DATE(s.created_at) >= %s';
			$prepare_args[] = $date_from;
		}

		if (!empty($date_to)) {
			$where_clause .= ' AND DATE(s.created_at) <= %s';
			$prepare_args[] = $date_to;
		}

		if (!empty($sale_type)) {
			$where_clause .= ' AND s.sale_type = %s';
			$prepare_args[] = $sale_type;
		}

		if (!empty($status)) {
			$where_clause .= ' AND s.status = %s';
			$prepare_args[] = $status;
		}

		// Get total count
		$count_query = "SELECT COUNT(*) FROM {$sales_table} s WHERE $where_clause";
		if (!empty($prepare_args)) {
			$count_query = $wpdb->prepare($count_query, $prepare_args);
		}
		$total = $wpdb->get_var($count_query);

		// Get sales data with customer information
		$query = "
        SELECT s.*, c.name as customer_name 
        FROM {$sales_table} s 
        LEFT JOIN {$customers_table} c ON s.fk_customer_id = c.id 
        WHERE {$where_clause} 
        ORDER BY s.created_at DESC 
        LIMIT %d OFFSET %d
    ";

		// Always add pagination parameters
		$pagination_args = array($per_page, $offset);

		if (!empty($prepare_args)) {
			$query = $wpdb->prepare($query, array_merge($prepare_args, $pagination_args));
		} else {
			$query = $wpdb->prepare($query, $pagination_args);
		}

		$sales = $wpdb->get_results($query);

		// Calculate showing range
		$showing_from = $total > 0 ? $offset + 1 : 0;
		$showing_to = min($offset + $per_page, $total);

		wp_send_json_success(
			array(
				'sales' => $sales,
				'total' => $total,
				'total_pages' => ceil($total / $per_page),
				'showing_from' => $showing_from,
				'showing_to' => $showing_to,
				'current_page' => $page,
				'per_page' => $per_page,
			)
		);
	}

	/** Print sale (get sale details for printing) */
	public function ajax_print_vcrpos_sale()
	{
		// Check nonce
		if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'] ?? '')), 'vcrpos_print_sale')) {
			wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'));
		}
        if (!Velvet_Chili_Restaurant_POS_Helpers::current_user_can('vcrpos_manage_sales')) {
            wp_send_json_error(__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
        }

		global $wpdb;
		$sales_table = $this->get_sales_table_name();
		$sale_details_table = $this->get_sale_details_table_name();
		$products_table = $this->get_products_table_name();
		$customers_table = $this->get_customers_table_name();

		$sale_id = isset($_POST['sale_id']) ? intval($_POST['sale_id']) : 0;

		if (empty($sale_id)) {
			wp_send_json_error(__('Invalid sale ID', 'velvet-chili-restaurant-pos'));
		}

		// Get sale details with customer info using sale ID
		$sale = $wpdb->get_row(
			$wpdb->prepare(
				"
					SELECT s.*, c.name as customer_name, c.mobile as customer_mobile, c.email as customer_email, c.address as customer_address
					FROM {$sales_table} s 
					LEFT JOIN {$customers_table} c ON s.fk_customer_id = c.id 
					WHERE s.id = %d
				",
				$sale_id
			)
		);

		if (!$sale) {
			wp_send_json_error(__('Sale not found', 'velvet-chili-restaurant-pos'));
		}

		// Get sale details with product names
		$items = $wpdb->get_results(
			$wpdb->prepare(
				"
					SELECT sd.*, p.name as product_name 
					FROM {$sale_details_table} sd 
					LEFT JOIN {$products_table} p ON sd.fk_product_id = p.id 
					WHERE sd.fk_sale_id = %d
					ORDER BY sd.id ASC
				",
				$sale->id
			)
		);

		$sale->items = $items;
		$sale->shop_info = Velvet_Chili_Restaurant_POS_Helpers::get_shop_info();

		wp_send_json_success($sale);
	}

	/** Delete sale */
	public function ajax_delete_vcrpos_sale()
	{
		// Check nonce
		if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'] ?? '')), 'vcrpos_delete_sale')) {
			wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'));
		}
        if (!Velvet_Chili_Restaurant_POS_Helpers::current_user_can('vcrpos_manage_sales')) {
            wp_send_json_error(__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
        }

		global $wpdb;
		$sales_table = $this->get_sales_table_name();
		$sale_details_table = $this->get_sale_details_table_name();

		$id = intval($_POST['id'] ?? 0);

		if (!$id) {
			wp_send_json_error(__('Invalid sale ID', 'velvet-chili-restaurant-pos'));
		}

		// Start transaction
		$wpdb->query('START TRANSACTION');

		try {
			// Delete sale details first
			$items_deleted = $wpdb->delete($sale_details_table, array('fk_sale_id' => $id), array('%d'));

			if (false === $items_deleted) {
				throw new Exception(__('Failed to delete sale details', 'velvet-chili-restaurant-pos'));
			}

			// Delete sale
			$sale_deleted = $wpdb->delete($sales_table, array('id' => $id), array('%d'));

			if (false === $sale_deleted) {
				throw new Exception(__('Failed to delete sale', 'velvet-chili-restaurant-pos'));
			}

			$wpdb->query('COMMIT');
			wp_send_json_success(__('Sale deleted successfully', 'velvet-chili-restaurant-pos'));

		} catch (Exception $e) {
			$wpdb->query('ROLLBACK');
			wp_send_json_error($e->getMessage());
		}
	}

	/** Cancel/refund a completed sale and reverse stock */
	public function ajax_cancel_vcrpos_sale()
	{
		// Check nonce
		if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'] ?? '')), 'vcrpos_cancel_sale')) {
			wp_send_json_error(__('Security verification failed', 'velvet-chili-restaurant-pos'));
		}
		if (!Velvet_Chili_Restaurant_POS_Helpers::current_user_can('vcrpos_manage_sales')) {
			wp_send_json_error(__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
		}

		global $wpdb;
		$sales_table = $this->get_sales_table_name();
		$sale_details_table = $this->get_sale_details_table_name();
		$stocks_table = $this->get_stocks_table_name();
		$accounting_table = $this->get_accounting_table_name();

		$sale_id = intval($_POST['id'] ?? 0);

		if (!$sale_id) {
			wp_send_json_error(__('Invalid sale ID', 'velvet-chili-restaurant-pos'));
		}

		$wpdb->query('START TRANSACTION');

		try {
			$sale = $wpdb->get_row($wpdb->prepare(
				"SELECT * FROM {$sales_table} WHERE id = %d",
				$sale_id
			));

			if (!$sale) {
				throw new Exception(__('Sale not found', 'velvet-chili-restaurant-pos'));
			}

			if ('canceled' === $sale->status) {
				throw new Exception(__('Sale is already canceled', 'velvet-chili-restaurant-pos'));
			}

			if ('completed' !== $sale->status) {
				throw new Exception(__('Only completed sales can be canceled/refunded', 'velvet-chili-restaurant-pos'));
			}

			$items = $wpdb->get_results($wpdb->prepare(
				"SELECT * FROM {$sale_details_table} WHERE fk_sale_id = %d",
				$sale_id
			));

			if (!$items) {
				throw new Exception(__('No sale items found', 'velvet-chili-restaurant-pos'));
			}

			// Reverse stock for each item sold
			foreach ($items as $item) {
				$stock = $wpdb->get_row($wpdb->prepare(
					"SELECT * FROM {$stocks_table} WHERE id = %d",
					intval($item->fk_stock_id)
				));

				if (!$stock) {
					throw new Exception(sprintf(__('Stock entry not found (ID: %d)', 'velvet-chili-restaurant-pos'), intval($item->fk_stock_id)));
				}

				$new_quantity = intval($stock->quantity) + intval($item->quantity);
				$new_status = $new_quantity <= 0 ? 'outStock' : ($new_quantity <= 10 ? 'lowStock' : 'inStock');

				$updated = $wpdb->update(
					$stocks_table,
					array(
						'quantity' => $new_quantity,
						'status' => $new_status,
						'updated_at' => current_time('mysql'),
					),
					array('id' => intval($stock->id)),
					array('%d', '%s', '%s'),
					array('%d')
				);

				if (false === $updated) {
					throw new Exception(__('Failed to restore stock', 'velvet-chili-restaurant-pos'));
				}
			}

			// Mark sale as canceled
			$sale_updated = $wpdb->update(
				$sales_table,
				array(
					'status' => 'canceled',
					'updated_at' => current_time('mysql'),
				),
				array('id' => $sale_id),
				array('%s', '%s'),
				array('%d')
			);

			if (false === $sale_updated) {
				throw new Exception(__('Failed to update sale status', 'velvet-chili-restaurant-pos'));
			}

			// Record a refund entry in accounting (out_amount) for the sale income.
			$refund_amount = floatval($sale->grand_total);
			if ($refund_amount > 0) {
				$wpdb->insert(
					$accounting_table,
					array(
						'out_amount' => $refund_amount,
						'description' => sprintf(
							/* translators: %s: invoice id */
							__('Refund for %s', 'velvet-chili-restaurant-pos'),
							$sale->invoice_id
						),
						'created_at' => current_time('mysql'),
					),
					array('%f', '%s', '%s')
				);
			}

			$wpdb->query('COMMIT');
			wp_send_json_success(__('Sale canceled and stock restored successfully', 'velvet-chili-restaurant-pos'));

		} catch (Exception $e) {
			$wpdb->query('ROLLBACK');
			wp_send_json_error($e->getMessage());
		}
	}

	/** Export sales to CSV */
	public function export_vcrpos_sales_csv()
	{
		if (!current_user_can('manage_options') && !current_user_can('vcrpos_manage_sales')) {
			wp_die(esc_html__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
		}

		global $wpdb;
		$sales_table = $this->get_sales_table_name();
		$customers_table = $this->get_customers_table_name();

		$search = isset($_GET['search']) ? sanitize_text_field(wp_unslash($_GET['search'])) : '';
		$date_from = isset($_GET['date_from']) ? sanitize_text_field(wp_unslash($_GET['date_from'])) : '';
		$date_to = isset($_GET['date_to']) ? sanitize_text_field(wp_unslash($_GET['date_to'])) : '';
		$sale_type = isset($_GET['sale_type']) ? sanitize_text_field(wp_unslash($_GET['sale_type'])) : '';
		$status = isset($_GET['status']) ? sanitize_text_field(wp_unslash($_GET['status'])) : '';

		$where_clause = '1=1';
		$prepare_args = array();

		if (!empty($search)) {
			$where_clause .= ' AND s.invoice_id LIKE %s';
			$prepare_args[] = '%' . $wpdb->esc_like($search) . '%';
		}
		if (!empty($date_from)) {
			$where_clause .= ' AND DATE(s.created_at) >= %s';
			$prepare_args[] = $date_from;
		}
		if (!empty($date_to)) {
			$where_clause .= ' AND DATE(s.created_at) <= %s';
			$prepare_args[] = $date_to;
		}
		if (!empty($sale_type)) {
			$where_clause .= ' AND s.sale_type = %s';
			$prepare_args[] = $sale_type;
		}
		if (!empty($status)) {
			$where_clause .= ' AND s.status = %s';
			$prepare_args[] = $status;
		}

		$query = "
			SELECT s.*, c.name as customer_name
			FROM {$sales_table} s
			LEFT JOIN {$customers_table} c ON s.fk_customer_id = c.id
			WHERE {$where_clause}
			ORDER BY s.created_at DESC
		";

		if (!empty($prepare_args)) {
			$query = $wpdb->prepare($query, $prepare_args);
		}

		$sales = $wpdb->get_results($query);

		$filename = 'vcrpos-sales-' . gmdate('Y-m-d-His') . '.csv';

		nocache_headers();
		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		echo "\xEF\xBB\xBF"; // UTF-8 BOM for Excel compatibility

		$csv = fopen('php://output', 'w');
		fputcsv($csv, array(
			__('Invoice ID', 'velvet-chili-restaurant-pos'),
			__('Date', 'velvet-chili-restaurant-pos'),
			__('Customer', 'velvet-chili-restaurant-pos'),
			__('Type', 'velvet-chili-restaurant-pos'),
			__('Status', 'velvet-chili-restaurant-pos'),
			__('Net Price', 'velvet-chili-restaurant-pos'),
			__('Tax', 'velvet-chili-restaurant-pos'),
			__('VAT', 'velvet-chili-restaurant-pos'),
			__('Discount', 'velvet-chili-restaurant-pos'),
			__('Shipping', 'velvet-chili-restaurant-pos'),
			__('Grand Total', 'velvet-chili-restaurant-pos'),
		));

		foreach ($sales as $sale) {
			fputcsv($csv, array(
				$sale->invoice_id,
				$sale->created_at,
				$sale->customer_name,
				$sale->sale_type,
				$sale->status,
				$sale->net_price,
				$sale->tax_amount,
				$sale->vat_amount,
				$sale->discount_amount,
				$sale->shipping_cost,
				$sale->grand_total,
			));
		}
		fclose($csv);

		exit;
	}

	/** Download a sale as a PDF invoice */
	public function download_vcrpos_sale_pdf()
	{
		if (!current_user_can('manage_options') && !current_user_can('vcrpos_manage_sales')) {
			wp_die(esc_html__('Insufficient permissions', 'velvet-chili-restaurant-pos'));
		}

		global $wpdb;
		$sales_table = $this->get_sales_table_name();
		$sale_details_table = $this->get_sale_details_table_name();
		$products_table = $this->get_products_table_name();
		$customers_table = $this->get_customers_table_name();

		$sale_id = isset($_GET['sale_id']) ? intval($_GET['sale_id']) : 0;

		if (!$sale_id) {
			wp_die(esc_html__('Invalid sale ID', 'velvet-chili-restaurant-pos'));
		}

		$sale = $wpdb->get_row($wpdb->prepare(
			"SELECT s.*, c.name as customer_name, c.mobile as customer_mobile, c.email as customer_email, c.address as customer_address
			 FROM {$sales_table} s
			 LEFT JOIN {$customers_table} c ON s.fk_customer_id = c.id
			 WHERE s.id = %d",
			$sale_id
		));

		if (!$sale) {
			wp_die(esc_html__('Sale not found', 'velvet-chili-restaurant-pos'));
		}

		$items = $wpdb->get_results($wpdb->prepare(
			"SELECT sd.*, p.name as product_name
			 FROM {$sale_details_table} sd
			 LEFT JOIN {$products_table} p ON sd.fk_product_id = p.id
			 WHERE sd.fk_sale_id = %d
			 ORDER BY sd.id ASC",
			$sale_id
		));

		$pdf = $this->build_invoice_pdf($sale, $items);

		$filename = 'invoice-' . ($sale->invoice_id ? $sale->invoice_id : $sale->id) . '.pdf';

		nocache_headers();
		header('Content-Type: application/pdf');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Content-Length: ' . strlen($pdf));
		echo $pdf;
		exit;
	}

	/**
	 * Build a minimal self-contained PDF invoice (no external dependencies).
	 *
	 * @param object $sale  Sale record.
	 * @param array  $items Sale details.
	 * @return string
	 */
	private function build_invoice_pdf($sale, $items)
	{
		$shop = Velvet_Chili_Restaurant_POS_Helpers::get_shop_info();
		$settings = Velvet_Chili_Restaurant_POS_Helpers::get_settings();

		// Page setup in points (A4 portrait = 595 x 842).
		$page_w = 595;
		$page_h = 842;
		$margin = 40;
		$line_h = 14;

		// Compose content lines: each is [text, x, y] with y measured from TOP.
		$lines = array();
		$y = 60;

		// Currency symbol with positioned amount.
		$currency = $settings['currency'];
		$position = $settings['currency_position'];

		$fmt = function ($amount) use ($currency, $position) {
			$amount_str = number_format(floatval($amount), 2);
			switch ($position) {
				case 'right':
					return $amount_str . $currency;
				case 'left_space':
					return $currency . ' ' . $amount_str;
				case 'right_space':
					return $amount_str . ' ' . $currency;
				default:
					return $currency . $amount_str;
			}
		};

		// --- Header ---
		if (!empty($shop['name'])) {
			$lines[] = array($shop['name'], $margin, $y, 18, 'B');
			$y += 20;
		}
		if (!empty($shop['address'])) {
			$lines[] = array($shop['address'], $margin, $y, 10, '');
			$y += 12;
		}
		if (!empty($shop['phone'])) {
			$lines[] = array(sprintf(__('Phone: %s', 'velvet-chili-restaurant-pos'), $shop['phone']), $margin, $y, 10, '');
			$y += 12;
		}

		$y += 10;
		$lines[] = array(strtoupper(__('INVOICE', 'velvet-chili-restaurant-pos')), $margin, $y, 16, 'B');
		$y += 22;

		// --- Sale info ---
		$lines[] = array(
			__('Invoice #', 'velvet-chili-restaurant-pos') . ': ' . ($sale->invoice_id ? $sale->invoice_id : $sale->id),
			$margin, $y, 10, ''
		);
		$y += 12;
		$lines[] = array(
			__('Date', 'velvet-chili-restaurant-pos') . ': ' . Velvet_Chili_Restaurant_POS_Helpers::format_date($sale->created_at),
			$margin, $y, 10, ''
		);
		$y += 12;
		$lines[] = array(
			__('Customer', 'velvet-chili-restaurant-pos') . ': ' . ($sale->customer_name ? $sale->customer_name : __('Walk-in Customer', 'velvet-chili-restaurant-pos')),
			$margin, $y, 10, ''
		);
		$y += 12;
		if (!empty($sale->customer_email)) {
			$lines[] = array(__('Email', 'velvet-chili-restaurant-pos') . ': ' . $sale->customer_email, $margin, $y, 10, '');
			$y += 12;
		}

		$labels = array(
			'dineIn' => __('Dine In', 'velvet-chili-restaurant-pos'),
			'takeAway' => __('Take Away', 'velvet-chili-restaurant-pos'),
			'pickUp' => __('Pick Up', 'velvet-chili-restaurant-pos'),
			'delivery' => __('Delivery', 'velvet-chili-restaurant-pos'),
		);
		$sale_type = isset($labels[$sale->sale_type]) ? $labels[$sale->sale_type] : $sale->sale_type;
		$lines[] = array(__('Order Type', 'velvet-chili-restaurant-pos') . ': ' . $sale_type, $margin, $y, 10, '');
		$y += 12;

		if (!empty($sale->cooking_instructions)) {
			$lines[] = array(__('Cooking Instructions', 'velvet-chili-restaurant-pos') . ': ' . $sale->cooking_instructions, $margin, $y, 10, '');
			$y += 12;
		}

		$y += 8;

		// --- Table headers ---
		$lines[] = array(__('Item', 'velvet-chili-restaurant-pos'), $margin, $y, 10, 'B');
		$lines[] = array(__('Qty', 'velvet-chili-restaurant-pos'), $page_w - $margin - 70, $y, 10, 'B');
		$lines[] = array(__('Amount', 'velvet-chili-restaurant-pos'), $page_w - $margin - 130, $y, 10, 'B');
		$y += $line_h;

		foreach ($items as $item) {
			$name = wp_strip_all_tags($item->product_name);
			$lines[] = array($name, $margin, $y, 10, '');
			$lines[] = array(intval($item->quantity), $page_w - $margin - 70, $y, 10, '');
			$lines[] = array($fmt($item->total_price), $page_w - $margin - 130, $y, 10, '');
			$y += $line_h;
		}

		$y += 8;

		// --- Totals ---
		$totals = array(
			array(__('Subtotal', 'velvet-chili-restaurant-pos'), $sale->net_price),
			array(__('Tax', 'velvet-chili-restaurant-pos'), $sale->tax_amount),
			array(__('VAT', 'velvet-chili-restaurant-pos'), $sale->vat_amount),
			array(__('Discount', 'velvet-chili-restaurant-pos'), $sale->discount_amount),
			array(__('Shipping', 'velvet-chili-restaurant-pos'), $sale->shipping_cost),
			array(__('Grand Total', 'velvet-chili-restaurant-pos'), $sale->grand_total),
		);
		foreach ($totals as $total) {
			$lines[] = array($total[0], $page_w - $margin - 200, $y, 10, 'B');
			$lines[] = array($fmt($total[1]), $page_w - $margin - 120, $y, 10, 'B');
			$y += $line_h;
		}

		if (!empty($sale->note)) {
			$y += 8;
			$lines[] = array(__('Note', 'velvet-chili-restaurant-pos') . ': ' . $sale->note, $margin, $y, 10, '');
			$y += 12;
		}

		// --- Build the content stream ---
		$content = "BT\n";
		foreach ($lines as $line) {
			list($text, $x, $yy, $size, $style) = $line;
			$text = $this->pdf_escape_text((string) $text);
			$font = ('B' === $style) ? '/F1' : '/F2';
			$content .= "{$font} {$size} Tf\n";
			$content .= "1 0 0 1 {$x} " . ($page_h - $yy) . " Tm\n";
			$content .= "({$text}) Tj\n";
		}
		$content .= "ET\n";

		return $this->build_pdf_document($content);
	}

	/**
	 * Escape a string for use inside a PDF text object's parentheses.
	 *
	 * @param string $text Raw text.
	 * @return string
	 */
	private function pdf_escape_text($text)
	{
		// Convert to a reasonable encoding (drop characters PDF's standard fonts can't render).
		$text = preg_replace('/[^\x20-\x7E]/', '', $text);
		$text = str_replace('\\', '\\\\', $text);
		$text = str_replace('(', '\\(', $text);
		$text = str_replace(')', '\\)', $text);
		return $text;
	}

	/**
	 * Assemble a minimal single-page PDF given a content stream.
	 *
	 * @param string $content The page content stream.
	 * @return string
	 */
	private function build_pdf_document($content)
	{
		$stream = "1 0 0 1 0 0 cm\n70 50 455 742 re W n\n" . $content;

		$objects = array();
		// Object 1: Catalog
		$objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
		// Object 2: Pages
		$objects[2] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
		// Object 3: Page
		$objects[3] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>";
		// Object 4: Font F1 (bold Helvetica)
		$objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>";
		// Object 5: Font F2 (regular Helvetica)
		$objects[5] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
		// Object 6: Contents
		$objects[6] = "<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream";

		$pdf = "%PDF-1.4\n";

		$offsets = array();
		foreach ($objects as $num => $body) {
			$offsets[$num] = strlen($pdf);
			$pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
		}

		$xref_offset = strlen($pdf);
		$pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
		$pdf .= "0000000000 65535 f \n";
		foreach ($objects as $num => $body) {
			$pdf .= sprintf("%010d 00000 n \n", $offsets[$num]);
		}
		$pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
		$pdf .= "startxref\n{$xref_offset}\n%%EOF";

		return $pdf;
	}
}