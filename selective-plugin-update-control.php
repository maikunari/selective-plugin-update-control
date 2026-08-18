<?php
/*
Plugin Name: Selective Plugin Update Control
Plugin URI: https://github.com/maikunari/selective-plugin-update-control
Description: Allows selective disabling of plugin updates, giving administrators control over which plugins receive updates.
Version: 1.1.0
Requires at least: 5.0
Requires PHP: 7.2
Author: maikunari
Author URI: https://github.com/maikunari
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: selective-plugin-update-control
*/

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class Selective_Plugin_Update_Control {
    private $option_name = 'disabled_plugin_updates';

    public function __construct() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_filter('site_transient_update_plugins', [$this, 'disable_plugin_updates']);
        add_filter('plugin_action_links', [$this, 'add_notification_indicator'], 10, 4);
        add_filter('network_admin_plugin_action_links', [$this, 'add_notification_indicator'], 10, 4);
        add_action('admin_enqueue_scripts', [$this, 'add_indicator_styles']);
    }

    // Add admin menu page
    public function add_admin_menu() {
        add_options_page(
            __('Plugin Update Control', 'selective-plugin-update-control'),
            __('Plugin Updates', 'selective-plugin-update-control'),
            'manage_options',
            'plugin-update-control',
            [$this, 'render_admin_page']
        );
    }

    // Register settings
    public function register_settings() {
        register_setting('plugin_update_control_group', $this->option_name, [
            'type' => 'array',
            'sanitize_callback' => [$this, 'sanitize_disabled_plugins'],
            'default' => [],
        ]);
    }

    // Only accept an array keyed by installed plugin files
    public function sanitize_disabled_plugins($input) {
        if (!is_array($input)) {
            return [];
        }
        if (!function_exists('get_plugins')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }
        $sanitized = [];
        foreach (array_keys(get_plugins()) as $plugin_file) {
            if (isset($input[$plugin_file])) {
                $sanitized[$plugin_file] = 1;
            }
        }
        return $sanitized;
    }

    // Render admin page
    public function render_admin_page() {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html__('Plugin Update Control', 'selective-plugin-update-control'); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('plugin_update_control_group');
                do_settings_sections('plugin_update_control_group');
                
                $disabled_plugins = get_option($this->option_name, []);
                $plugins = get_plugins();
                ?>
                <table class="form-table">
                    <tr>
                        <th><?php echo esc_html__('Plugin', 'selective-plugin-update-control'); ?></th>
                        <th><?php echo esc_html__('Disable Updates', 'selective-plugin-update-control'); ?></th>
                    </tr>
                    <?php foreach ($plugins as $plugin_file => $plugin_data): ?>
                        <tr>
                            <td>
                                <?php echo esc_html($plugin_data['Name']); ?>
                            </td>
                            <td>
                                <input type="checkbox" 
                                       name="<?php echo esc_attr($this->option_name); ?>[<?php echo esc_attr($plugin_file); ?>]"
                                       value="1" 
                                       <?php checked(isset($disabled_plugins[$plugin_file])); ?>>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    // Filter to disable updates for selected plugins
    public function disable_plugin_updates($value) {
        if (!isset($value) || !is_object($value)) {
            return $value;
        }

        $disabled_plugins = get_option($this->option_name, []);

        if (is_array($disabled_plugins) && !empty($disabled_plugins) && isset($value->response)) {
            foreach (array_keys($disabled_plugins) as $plugin_file) {
                unset($value->response[$plugin_file]);
            }
        }

        return $value;
    }

    public function add_notification_indicator($actions, $plugin_file, $plugin_data, $context) {
        $disabled_plugins = get_option($this->option_name, []);
        if (isset($disabled_plugins[$plugin_file])) {
            $indicator = '<span class="update-disabled-indicator" title="' . esc_attr__('Updates disabled', 'selective-plugin-update-control') . '">●</span>';
            return array_merge($actions, ['indicator' => $indicator]);
        }
        return $actions;
    }

    public function add_indicator_styles() {
        $screen = get_current_screen();
        if ($screen && ($screen->base === 'plugins' || $screen->id === 'plugins' || $screen->id === 'plugins-network')) {
            wp_add_inline_style('wp-admin', ".update-disabled-indicator { color: red !important; font-size: 16px; margin-right: 10px; cursor: help; }");
        }
    }
}

// Initialize the plugin
new Selective_Plugin_Update_Control();
