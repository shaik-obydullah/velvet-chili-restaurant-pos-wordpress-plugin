<?php
/**
 * Velvet Chili Restaurant POS Settings Class
 *
 * @package Velvet_Chili_Restaurant_POS
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class Velvet_Chili_Restaurant_POS_Settings
{

    public function __construct()
    {
        add_action('admin_init', array($this, 'register_settings'));
    }

    public function register_settings()
    {
        register_setting('vcrpos_settings_group', 'vcrpos_settings', array(
            'type' => 'array',
            'sanitize_callback' => array($this, 'sanitize_settings'),
        ));

        // General Settings Section
        add_settings_section(
            'vcrpos_general_section',
            __('General Settings', 'velvet-chili-restaurant-pos'),
            array($this, 'general_section_callback'),
            'velvet-chili-restaurant-pos-settings'
        );

        add_settings_field(
            'date_format',
            __('Date Format', 'velvet-chili-restaurant-pos'),
            array($this, 'date_format_callback'),
            'velvet-chili-restaurant-pos-settings',
            'vcrpos_general_section'
        );

        add_settings_field(
            'currency',
            __('Currency', 'velvet-chili-restaurant-pos'),
            array($this, 'currency_callback'),
            'velvet-chili-restaurant-pos-settings',
            'vcrpos_general_section'
        );

        add_settings_field(
            'currency_position',
            __('Currency Position', 'velvet-chili-restaurant-pos'),
            array($this, 'currency_position_callback'),
            'velvet-chili-restaurant-pos-settings',
            'vcrpos_general_section'
        );

        add_settings_field(
            'vat_rate',
            __('VAT Rate (%)', 'velvet-chili-restaurant-pos'),
            array($this, 'vat_rate_callback'),
            'velvet-chili-restaurant-pos-settings',
            'vcrpos_general_section'
        );

        add_settings_field(
            'tax_rate',
            __('Tax Rate (%)', 'velvet-chili-restaurant-pos'),
            array($this, 'tax_rate_callback'),
            'velvet-chili-restaurant-pos-settings',
            'vcrpos_general_section'
        );

        // Shop Information Section
        add_settings_section(
            'vcrpos_shop_section',
            __('Shop Information', 'velvet-chili-restaurant-pos'),
            array($this, 'shop_section_callback'),
            'velvet-chili-restaurant-pos-settings'
        );

        add_settings_field(
            'shop_name',
            __('Restaurant Name', 'velvet-chili-restaurant-pos'),
            array($this, 'shop_name_callback'),
            'velvet-chili-restaurant-pos-settings',
            'vcrpos_shop_section'
        );

        add_settings_field(
            'shop_address',
            __('Address', 'velvet-chili-restaurant-pos'),
            array($this, 'shop_address_callback'),
            'velvet-chili-restaurant-pos-settings',
            'vcrpos_shop_section'
        );

        add_settings_field(
            'shop_phone',
            __('Phone Number', 'velvet-chili-restaurant-pos'),
            array($this, 'shop_phone_callback'),
            'velvet-chili-restaurant-pos-settings',
            'vcrpos_shop_section'
        );
    }

    public function sanitize_settings($input)
    {
        $sanitized = array();

        // General Settings
        $sanitized['date_format'] = sanitize_text_field($input['date_format'] ?? 'Y-m-d');
        $sanitized['currency'] = sanitize_text_field($input['currency'] ?? '$');
        $sanitized['currency_position'] = sanitize_text_field($input['currency_position'] ?? 'left');
        $sanitized['vat_rate'] = floatval($input['vat_rate'] ?? '0');
        $sanitized['tax_rate'] = floatval($input['tax_rate'] ?? '0');

        // Shop Information
        $sanitized['shop_name'] = sanitize_text_field($input['shop_name'] ?? '');
        $sanitized['shop_address'] = sanitize_textarea_field($input['shop_address'] ?? '');
        $sanitized['shop_phone'] = sanitize_text_field($input['shop_phone'] ?? '');

        // Update individual options for helper class compatibility
        update_option('vcrpos_date_format', $sanitized['date_format']);
        update_option('vcrpos_currency', $sanitized['currency']);
        update_option('vcrpos_currency_position', $sanitized['currency_position']);
        update_option('vcrpos_vat_rate', $sanitized['vat_rate']);
        update_option('vcrpos_tax_rate', $sanitized['tax_rate']);
        update_option('vcrpos_shop_name', $sanitized['shop_name']);
        update_option('vcrpos_shop_address', $sanitized['shop_address']);
        update_option('vcrpos_shop_phone', $sanitized['shop_phone']);

        // Add settings updated notice
        add_settings_error(
            'vcrpos_settings',
            'vcrpos_settings_updated',
            __('Settings saved successfully.', 'velvet-chili-restaurant-pos'),
            'success'
        );

        return $sanitized;
    }

    public function general_section_callback()
    {
        echo '<p class="text-muted">' . esc_html__('Configure general POS system settings.', 'velvet-chili-restaurant-pos') . '</p>';
    }

    public function shop_section_callback()
    {
        echo '<p class="text-muted">' . esc_html__('Enter your restaurant/shop information that will be used on receipts and reports.', 'velvet-chili-restaurant-pos') . '</p>';
    }

    public function date_format_callback()
    {
        $date_format = get_option('vcrpos_date_format', 'Y-m-d');

        $date_formats = array(
            'Y-m-d' => 'YYYY-MM-DD (2024-01-15)',
            'd/m/Y' => 'DD/MM/YYYY (15/01/2024)',
            'm/d/Y' => 'MM/DD/YYYY (01/15/2024)',
            'd-m-Y' => 'DD-MM-YYYY (15-01-2024)',
            'm-d-Y' => 'MM-DD-YYYY (01-15-2024)',
        );
        ?>
<select name="vcrpos_settings[date_format]" class="form-control w-auto pr-5">
    <?php foreach ($date_formats as $value => $label): ?>
    <option value="<?php echo esc_attr($value); ?>" <?php selected($date_format, $value); ?>>
        <?php echo esc_html($label); ?>
    </option>
    <?php endforeach; ?>
</select>
<p class="form-text text-muted mt-1">
    <?php esc_html_e('Select the date format to be used throughout the system.', 'velvet-chili-restaurant-pos'); ?>
</p>
<?php
    }

    public function currency_callback()
    {
        $currency = get_option('vcrpos_currency', '$');

        $currencies = array(
            '$' => 'US Dollar ($)',
            '€' => 'Euro (€)',
            '£' => 'British Pound (£)',
            '৳' => 'Bangladeshi Taka (৳)',
            '¥' => 'Japanese Yen (¥)',
            '₹' => 'Indian Rupee (₹)',
            '₽' => 'Russian Ruble (₽)',
            '₩' => 'Korean Won (₩)',
            '₪' => 'Israeli Shekel (₪)',
            '₫' => 'Vietnamese Dong (₫)',
            '฿' => 'Thai Baht (฿)',
            '₱' => 'Philippine Peso (₱)',
        );
        ?>
<select name="vcrpos_settings[currency]" class="form-control w-auto pr-5">
    <?php foreach ($currencies as $symbol => $label): ?>
    <option value="<?php echo esc_attr($symbol); ?>" <?php selected($currency, $symbol); ?>>
        <?php echo esc_html($label); ?>
    </option>
    <?php endforeach; ?>
</select>
<p class="form-text text-muted mt-1">
    <?php esc_html_e('Select the currency symbol for your pricing.', 'velvet-chili-restaurant-pos'); ?>
</p>
<?php
    }

    public function currency_position_callback()
    {
        $position = get_option('vcrpos_currency_position', 'left');
        ?>
<select name="vcrpos_settings[currency_position]" class="form-control w-auto">
    <option value="left" <?php selected($position, 'left'); ?>>
        <?php esc_html_e('Left ($100)', 'velvet-chili-restaurant-pos'); ?>
    </option>
    <option value="right" <?php selected($position, 'right'); ?>>
        <?php esc_html_e('Right (100$)', 'velvet-chili-restaurant-pos'); ?>
    </option>
    <option value="left_space" <?php selected($position, 'left_space'); ?>>
        <?php esc_html_e('Left with space ($ 100)', 'velvet-chili-restaurant-pos'); ?>
    </option>
    <option value="right_space" <?php selected($position, 'right_space'); ?>>
        <?php esc_html_e('Right with space (100 $)', 'velvet-chili-restaurant-pos'); ?>
    </option>
</select>
<p class="form-text text-muted mt-1">
    <?php esc_html_e('Choose where the currency symbol appears relative to the amount.', 'velvet-chili-restaurant-pos'); ?>
</p>
<?php
    }

    public function vat_rate_callback()
    {
        $vat_rate = get_option('vcrpos_vat_rate', '0');
        ?>
<div class="d-flex align-items-center gap-2">
    <input type="number" name="vcrpos_settings[vat_rate]" value="<?php echo esc_attr($vat_rate); ?>" step="0.01" min="0"
        max="100" class="form-control w-auto" />
    <span class="text-muted">%</span>
</div>
<p class="form-text text-muted mt-1">
    <?php esc_html_e('Enter the VAT rate as a percentage (e.g., 20 for 20%). Set to 0 to disable VAT.', 'velvet-chili-restaurant-pos'); ?>
</p>
<?php
    }

    public function tax_rate_callback()
    {
        $tax_rate = get_option('vcrpos_tax_rate', '0');
        ?>
<div class="d-flex align-items-center gap-2">
    <input type="number" name="vcrpos_settings[tax_rate]" value="<?php echo esc_attr($tax_rate); ?>" step="0.01" min="0"
        max="100" class="form-control w-auto" />
    <span class="text-muted">%</span>
</div>
<p class="form-text text-muted mt-1">
    <?php esc_html_e('Enter the general tax rate as a percentage (e.g., 8.5 for 8.5%). Set to 0 to disable tax.', 'velvet-chili-restaurant-pos'); ?>
</p>
<?php
    }

    public function shop_name_callback()
    {
        $shop_name = get_option('vcrpos_shop_name', '');
        ?>
<input type="text" name="vcrpos_settings[shop_name]" value="<?php echo esc_attr($shop_name); ?>"
    class="form-control w-50"
    placeholder="<?php esc_attr_e('Enter restaurant name', 'velvet-chili-restaurant-pos'); ?>">
<?php
    }

    public function shop_address_callback()
    {
        $shop_address = get_option('vcrpos_shop_address', '');
        ?>
<textarea name="vcrpos_settings[shop_address]" rows="3" class="form-control w-75"
    placeholder="<?php esc_attr_e('Enter full address', 'velvet-chili-restaurant-pos'); ?>"><?php echo esc_textarea($shop_address); ?></textarea>
<?php
    }

    public function shop_phone_callback()
    {
        $shop_phone = get_option('vcrpos_shop_phone', '');
        ?>
<input type="text" name="vcrpos_settings[shop_phone]" value="<?php echo esc_attr($shop_phone); ?>"
    class="form-control w-50" placeholder="<?php esc_attr_e('Enter phone number', 'velvet-chili-restaurant-pos'); ?>">
<?php
    }

    public function render_page()
    {
        if (!Velvet_Chili_Restaurant_POS_Helpers::current_user_can('vcrpos_manage_settings')) {
            wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'velvet-chili-restaurant-pos'));
        }

        // Show settings errors (success messages)
        settings_errors('vcrpos_settings');
        ?>
<div class="wrap">
    <h1 class="wp-heading-inline mb-3">
        <?php esc_html_e('Restaurant POS Settings', 'velvet-chili-restaurant-pos'); ?></h1>
    <hr class="wp-header-end">

    <div class="row">
        <!-- Settings Form -->
        <div class="col-lg-8">
            <div class="bg-light p-4 rounded shadow-sm border mb-4">
                <form method="post" action="options.php" class="mb-0">
                    <?php
                            settings_fields('vcrpos_settings_group');
                            do_settings_sections('velvet-chili-restaurant-pos-settings');
                            ?>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <?php esc_html_e('Save Settings', 'velvet-chili-restaurant-pos'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Settings Preview Section -->
        <div class="col-lg-4">
            <div class="bg-light p-4 rounded shadow-sm border">
                <h3 class="fs-5 fw-semibold mb-3">
                    <?php esc_html_e('Settings Preview', 'velvet-chili-restaurant-pos'); ?></h3>

                <div class="mb-3">
                    <p class="mb-1">
                        <strong><?php esc_html_e('Current Date Format:', 'velvet-chili-restaurant-pos'); ?></strong>
                        <?php echo esc_html(Velvet_Chili_Restaurant_POS_Helpers::get_current_date()); ?>
                    </p>
                    <p class="mb-1">
                        <strong><?php esc_html_e('Currency Format:', 'velvet-chili-restaurant-pos'); ?></strong>
                        <?php echo esc_html(Velvet_Chili_Restaurant_POS_Helpers::format_currency(100)); ?>
                    </p>
                    <p class="mb-1">
                        <strong><?php esc_html_e('VAT Rate:', 'velvet-chili-restaurant-pos'); ?></strong>
                        <span class="badge bg-info"><?php echo esc_html(get_option('vcrpos_vat_rate', '0')); ?>%</span>
                        <?php if (Velvet_Chili_Restaurant_POS_Helpers::is_vat_enabled()): ?>
                        <span
                            class="badge bg-success ms-1"><?php esc_html_e('Enabled', 'velvet-chili-restaurant-pos'); ?></span>
                        <?php else: ?>
                        <span
                            class="badge bg-secondary ms-1"><?php esc_html_e('Disabled', 'velvet-chili-restaurant-pos'); ?></span>
                        <?php endif; ?>
                    </p>
                    <p class="mb-1">
                        <strong><?php esc_html_e('Tax Rate:', 'velvet-chili-restaurant-pos'); ?></strong>
                        <span class="badge bg-info"><?php echo esc_html(get_option('vcrpos_tax_rate', '0')); ?>%</span>
                        <?php
                                $tax_rate = floatval(get_option('vcrpos_tax_rate', '0'));
                                if ($tax_rate > 0): ?>
                        <span
                            class="badge bg-success ms-1"><?php esc_html_e('Enabled', 'velvet-chili-restaurant-pos'); ?></span>
                        <?php else: ?>
                        <span
                            class="badge bg-secondary ms-1"><?php esc_html_e('Disabled', 'velvet-chili-restaurant-pos'); ?></span>
                        <?php endif; ?>
                    </p>
                </div>

                <?php if (Velvet_Chili_Restaurant_POS_Helpers::is_vat_enabled()): ?>
                <div class="mb-3 p-3 bg-white rounded border">
                    <h4 class="fs-6 fw-semibold mb-2">
                        <?php esc_html_e('VAT Calculation Example', 'velvet-chili-restaurant-pos'); ?></h4>
                    <p class="mb-1">
                        <small
                            class="text-muted"><?php esc_html_e('On $100:', 'velvet-chili-restaurant-pos'); ?></small>
                    </p>
                    <?php
                                $totals = Velvet_Chili_Restaurant_POS_Helpers::calculate_totals(100);
                                ?>
                    <p class="mb-0">
                        <span
                            class="text-success fw-bold"><?php echo esc_html(Velvet_Chili_Restaurant_POS_Helpers::format_currency($totals['total'])); ?></span>
                        <small
                            class="text-muted">(<?php echo esc_html(Velvet_Chili_Restaurant_POS_Helpers::format_currency($totals['subtotal'])); ?>
                            +
                            <?php echo esc_html(Velvet_Chili_Restaurant_POS_Helpers::format_currency($totals['vat_amount'])); ?>
                            VAT)</small>
                    </p>
                </div>
                <?php endif; ?>

                <?php
                        $tax_rate = floatval(get_option('vcrpos_tax_rate', '0'));
                        if ($tax_rate > 0): ?>
                <div class="p-3 bg-white rounded border">
                    <h4 class="fs-6 fw-semibold mb-2">
                        <?php esc_html_e('Tax Calculation Example', 'velvet-chili-restaurant-pos'); ?></h4>
                    <p class="mb-1">
                        <small
                            class="text-muted"><?php esc_html_e('On $100:', 'velvet-chili-restaurant-pos'); ?></small>
                    </p>
                    <?php
                                $tax_amount = (100 * $tax_rate) / 100;
                                $total_with_tax = 100 + $tax_amount;
                                ?>
                    <p class="mb-0">
                        <span
                            class="text-success fw-bold"><?php echo esc_html(Velvet_Chili_Restaurant_POS_Helpers::format_currency($total_with_tax)); ?></span>
                        <small
                            class="text-muted">(<?php echo esc_html(Velvet_Chili_Restaurant_POS_Helpers::format_currency(100)); ?>
                            +
                            <?php echo esc_html(Velvet_Chili_Restaurant_POS_Helpers::format_currency($tax_amount)); ?>
                            Tax)</small>
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
    }
}