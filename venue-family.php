<?php
/**
 * Plugin Name:       Venue Family — Theaters, Studios & Event Spaces
 * Plugin URI:        https://venuefamily.com/wordpress
 * Description:       Official WordPress integration for Venue Family. Embed live calendars, event listings, ticket checkouts, dynamic forms, spaces directory, and attendance kiosks on your website.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            Venue Family Cooperative
 * Author URI:        https://venuefamily.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       venue-family
 * Domain Path:       /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

// Define Plugin Constants
define('VENUE_FAMILY_VERSION', '1.0.0');
define('VENUE_FAMILY_FILE', __FILE__);
define('VENUE_FAMILY_DIR', plugin_dir_path(__FILE__));
define('VENUE_FAMILY_URL', plugin_dir_url(__FILE__));
define('VENUE_FAMILY_DEFAULT_API_URL', 'https://venuefamily.com');

/**
 * Main Venue Family Plugin Class
 */
final class Venue_Family_Plugin
{
    private static ?Venue_Family_Plugin $instance = null;

    public Venue_Family_API_Client $api;
    public Venue_Family_Admin $admin;
    public Venue_Family_Shortcodes $shortcodes;
    public Venue_Family_SEO $seo;
    public Venue_Family_Analytics $analytics;
    public Venue_Family_Blocks $blocks;
    public ?Venue_Family_Elementor $elementor = null;

    public static function instance(): Venue_Family_Plugin
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        $this->load_dependencies();
        $this->init_hooks();
    }

    private function load_dependencies(): void
    {
        require_once VENUE_FAMILY_DIR . 'includes/class-vf-api-client.php';
        require_once VENUE_FAMILY_DIR . 'includes/class-vf-seo.php';
        require_once VENUE_FAMILY_DIR . 'includes/class-vf-analytics.php';
        require_once VENUE_FAMILY_DIR . 'includes/class-vf-shortcodes.php';
        require_once VENUE_FAMILY_DIR . 'includes/class-vf-blocks.php';
        require_once VENUE_FAMILY_DIR . 'includes/class-vf-widget.php';
        require_once VENUE_FAMILY_DIR . 'includes/class-vf-elementor.php';

        if (is_admin()) {
            require_once VENUE_FAMILY_DIR . 'includes/class-vf-admin.php';
        }
    }

    private function init_hooks(): void
    {
        add_action('plugins_loaded', [$this, 'load_textdomain']);
        add_action('init', [$this, 'init_components']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);
        add_action('widgets_init', [$this, 'register_widgets']);

        register_activation_hook(VENUE_FAMILY_FILE, [$this, 'on_activate']);
        register_deactivation_hook(VENUE_FAMILY_FILE, [$this, 'on_deactivate']);
    }

    public function load_textdomain(): void
    {
        load_plugin_textdomain(
            'venue-family',
            false,
            dirname(plugin_basename(VENUE_FAMILY_FILE)) . '/languages/'
        );
    }

    public function init_components(): void
    {
        $this->api = new Venue_Family_API_Client();
        $this->seo = new Venue_Family_SEO($this->api);
        $this->analytics = new Venue_Family_Analytics();
        $this->shortcodes = new Venue_Family_Shortcodes($this->api, $this->seo);
        $this->blocks = new Venue_Family_Blocks($this->api, $this->shortcodes);
        $this->elementor = new Venue_Family_Elementor($this->api, $this->shortcodes);

        if (is_admin()) {
            $this->admin = new Venue_Family_Admin($this->api);
        }
    }

    public function enqueue_frontend_assets(): void
    {
        wp_register_style(
            'venue-family-public',
            VENUE_FAMILY_URL . 'assets/css/venue-family-public.css',
            [],
            VENUE_FAMILY_VERSION
        );

        wp_register_script(
            'venue-family-resizer',
            VENUE_FAMILY_URL . 'assets/js/embed-resizer.js',
            [],
            VENUE_FAMILY_VERSION,
            ['strategy' => 'defer', 'in_footer' => true]
        );

        $options = get_option('venue_family_options', []);
        $accent_color = !empty($options['accent_color']) ? sanitize_hex_color($options['accent_color']) : '#2563eb';
        $custom_css = ":root { --vf-accent-color: {$accent_color}; }";

        if (!empty($options['custom_css'])) {
            $custom_css .= "\n" . wp_strip_all_tags($options['custom_css']);
        }

        wp_add_inline_style('venue-family-public', $custom_css);

        $api_base = !empty($options['api_base_url']) ? esc_url_raw($options['api_base_url']) : VENUE_FAMILY_DEFAULT_API_URL;
        $origin = parse_url($api_base, PHP_URL_SCHEME) . '://' . parse_url($api_base, PHP_URL_HOST);
        if ($port = parse_url($api_base, PHP_URL_PORT)) {
            $origin .= ':' . $port;
        }

        wp_localize_script('venue-family-resizer', 'venueFamilyConfig', [
            'origin' => $origin,
            'ga4Tracking' => !empty($options['enable_ga4_tracking']),
            'gtmTracking' => !empty($options['enable_gtm_tracking']),
            'metaPixelTracking' => !empty($options['enable_meta_pixel']),
        ]);
    }

    public function register_widgets(): void
    {
        register_widget('Venue_Family_Widget');
    }

    public function on_activate(): void
    {
        $defaults = [
            'organization_slug' => '',
            'api_base_url' => VENUE_FAMILY_DEFAULT_API_URL,
            'api_key' => '',
            'default_layout' => 'grid',
            'accent_color' => '#2563eb',
            'enable_schema_seo' => true,
            'enable_ga4_tracking' => true,
            'enable_gtm_tracking' => false,
            'enable_meta_pixel' => false,
            'cache_ttl' => 900, // 15 minutes
            'custom_css' => '',
        ];

        if (false === get_option('venue_family_options')) {
            add_option('venue_family_options', $defaults);
        }
    }

    public function on_deactivate(): void
    {
        // Flush all transients cached by this plugin
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_vf_%' OR option_name LIKE '_transient_timeout_vf_%'");
    }
}

function venue_family(): Venue_Family_Plugin
{
    return Venue_Family_Plugin::instance();
}

venue_family();
