<?php

namespace RY\General\V20261201;

defined('ABSPATH') or exit;

abstract class AbstractLinkServer
{
    protected string $api_url = 'https://ry-plugin.com/wp-json/ry/v2/';

    protected string $plugin_slug;

    abstract protected function get_base_info();

    public function send_tracking(): void
    {
        @set_time_limit(30); // phpcs:ignore Squiz.PHP.DiscouragedFunctions.Discouraged

        wp_remote_post($this->api_url . 'tracking', [
            'timeout' => 20,
            'httpversion' => '1.1',
            'user-agent' => apply_filters('http_headers_useragent', 'RY/' . gmdate('Y.m')),
            'headers' => [
                'Content-Type' => 'application/json;charset=' . get_bloginfo('charset'),
            ],
            'body' => wp_json_encode([
                'domain' => get_option('siteurl'),
                'email' => apply_filters('ry-plugin/tracker_admin_email', get_option('admin_email')),
                'wp' => $this->get_wp_info(),
                'server' => $this->get_server_info(),
                'theme' => $this->get_theme_info(),
                'plugin' => $this->get_plugin_info(),
            ]),
        ]);
    }

    private function get_wp_info(): array
    {
        $info = [];
        $info['version'] = get_bloginfo('version');
        $info['locale'] = get_locale();
        $info['timezone'] = wp_timezone_string();
        $info['debug'] = (defined('WP_DEBUG') && WP_DEBUG) ? 'Yes' : 'No';

        return $info;
    }

    private function get_server_info(): array
    {
        global $wpdb;

        $info = [];
        $info['php_version'] = PHP_VERSION;
        $info['php_timezone'] = date_default_timezone_get();
        $info['db_version'] = $wpdb->get_var('SELECT VERSION()'); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery , WordPress.DB.DirectDatabaseQuery.NoCaching

        return $info;
    }

    private function get_theme_info(): array
    {
        $info = [];
        $theme = wp_get_theme();
        do {
            $info[] = [
                'name' => $theme->get('Name'),
                'version' => $theme->get('Version'),
                'slug' => $theme->get_stylesheet(),
                'parent' => $theme->parent() ? $theme->parent()->get('Name') : '',
            ];
        } while ($theme = $theme->parent());

        return $info;
    }

    private function get_plugin_info(): array
    {
        if (! function_exists('get_plugins')) {
            include ABSPATH . '/wp-admin/includes/plugin.php';
        }
        $plugins = get_plugins();
        $info = [];
        foreach ($plugins as $plugin_file => $plugin) {
            if (is_plugin_active($plugin_file)) {
                $info[] = [
                    'name' => $plugin['Name'],
                    'version' => $plugin['Version'],
                    'slug' => str_contains($plugin_file, '/') ? dirname($plugin_file) : $plugin_file,
                ];
            }
        }

        return $info;
    }
}
