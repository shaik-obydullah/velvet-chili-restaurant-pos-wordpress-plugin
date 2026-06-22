<?php
/**
 * Fired during plugin deactivation
 *
 * @package Velvet_Chili_Restaurant_POS
 * @since   1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class Velvet_Chili_Restaurant_POS_Deactivator
{
    /**
     * Plugin deactivation callback
     */
    public static function deactivate()
    {
        flush_rewrite_rules();
    }
}