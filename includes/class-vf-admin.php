<?php

if (!defined('ABSPATH')) {
    exit;
}

class Venue_Family_Admin
{
    private Venue_Family_API_Client $api;

    public function __construct(Venue_Family_API_Client $api)
    {
        $this->api = $api;

        add_action('admin_menu', [$this, 'add_settings_page']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);

        // AJAX handlers
        add_action('wp_ajax_vf_test_connection', [$this, 'ajax_test_connection']);
        add_action('wp_ajax_vf_flush_cache', [$this, 'ajax_flush_cache']);
    }

    public function add_settings_page(): void
    {
        add_options_page(
            __('Venue Family Settings', 'venue-family'),
            __('Venue Family', 'venue-family'),
            'manage_options',
            'venue-family',
            [$this, 'render_settings_page']
        );
    }

    public function register_settings(): void
    {
        register_setting('venue_family_options_group', 'venue_family_options', [
            'sanitize_callback' => [$this, 'sanitize_options'],
            'default'           => [],
        ]);

        // General Settings Section
        add_settings_section(
            'vf_general_section',
            __('Connection & Organization', 'venue-family'),
            [$this, 'render_general_section_intro'],
            'venue-family'
        );

        add_settings_field('organization_slug', __('Organization Slug', 'venue-family'), [$this, 'field_organization_slug'], 'venue-family', 'vf_general_section');
        add_settings_field('api_base_url', __('Venue Family Base URL', 'venue-family'), [$this, 'field_api_base_url'], 'venue-family', 'vf_general_section');
        add_settings_field('api_key', __('API Bearer Token (Optional)', 'venue-family'), [$this, 'field_api_key'], 'venue-family', 'vf_general_section');

        // Display & Styling Section
        add_settings_section(
            'vf_display_section',
            __('Display & Appearance', 'venue-family'),
            [$this, 'render_display_section_intro'],
            'venue-family'
        );

        add_settings_field('default_layout', __('Default Events Layout', 'venue-family'), [$this, 'field_default_layout'], 'venue-family', 'vf_display_section');
        add_settings_field('accent_color', __('Brand Accent Color', 'venue-family'), [$this, 'field_accent_color'], 'venue-family', 'vf_display_section');
        add_settings_field('cache_ttl', __('Cache Expiration (Seconds)', 'venue-family'), [$this, 'field_cache_ttl'], 'venue-family', 'vf_display_section');

        // SEO & Analytics Section
        add_settings_section(
            'vf_seo_analytics_section',
            __('SEO & Analytics Tracking', 'venue-family'),
            [$this, 'render_seo_analytics_intro'],
            'venue-family'
        );

        add_settings_field('enable_schema_seo', __('Google Event SEO (Schema.org)', 'venue-family'), [$this, 'field_enable_schema_seo'], 'venue-family', 'vf_seo_analytics_section');
        add_settings_field('enable_ga4_tracking', __('Google Analytics 4 (gtag)', 'venue-family'), [$this, 'field_enable_ga4_tracking'], 'venue-family', 'vf_seo_analytics_section');
        add_settings_field('enable_gtm_tracking', __('Google Tag Manager (dataLayer)', 'venue-family'), [$this, 'field_enable_gtm_tracking'], 'venue-family', 'vf_seo_analytics_section');
        add_settings_field('enable_meta_pixel', __('Meta (Facebook) Pixel', 'venue-family'), [$this, 'field_enable_meta_pixel'], 'venue-family', 'vf_seo_analytics_section');
    }

    public function sanitize_options(array $input): array
    {
        $sanitized = [];
        $sanitized['organization_slug']   = sanitize_title($input['organization_slug'] ?? '');
        $sanitized['api_base_url']        = esc_url_raw($input['api_base_url'] ?? VENUE_FAMILY_DEFAULT_API_URL);
        $sanitized['api_key']             = sanitize_text_field($input['api_key'] ?? '');
        $sanitized['default_layout']      = in_array($input['default_layout'] ?? '', ['grid', 'list'], true) ? $input['default_layout'] : 'grid';
        $sanitized['accent_color']        = !empty($input['accent_color']) ? sanitize_hex_color($input['accent_color']) : '#2563eb';
        $sanitized['cache_ttl']           = max(0, (int) ($input['cache_ttl'] ?? 900));
        $sanitized['enable_schema_seo']   = !empty($input['enable_schema_seo']);
        $sanitized['enable_ga4_tracking'] = !empty($input['enable_ga4_tracking']);
        $sanitized['enable_gtm_tracking'] = !empty($input['enable_gtm_tracking']);
        $sanitized['enable_meta_pixel']   = !empty($input['enable_meta_pixel']);

        return $sanitized;
    }

    public function enqueue_admin_assets(string $hook): void
    {
        if ($hook !== 'settings_page_venue-family') {
            return;
        }

        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('wp-color-picker');

        wp_enqueue_style(
            'venue-family-admin',
            VENUE_FAMILY_URL . 'assets/css/admin.css',
            [],
            VENUE_FAMILY_VERSION
        );

        wp_enqueue_script(
            'venue-family-admin',
            VENUE_FAMILY_URL . 'assets/js/admin.js',
            ['jquery', 'wp-color-picker'],
            VENUE_FAMILY_VERSION,
            true
        );

        wp_localize_script('venue-family-admin', 'vfAdminData', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('vf_admin_nonce'),
            'strings' => [
                'testing' => __('Testing connection...', 'venue-family'),
                'flushing' => __('Flushing cache...', 'venue-family'),
            ],
        ]);
    }

    public function render_general_section_intro(): void
    {
        echo '<p>' . esc_html__('Configure your Venue Family organization credentials and API endpoints.', 'venue-family') . '</p>';
    }

    public function render_display_section_intro(): void
    {
        echo '<p>' . esc_html__('Customize how events and embeds look on your WordPress site.', 'venue-family') . '</p>';
    }

    public function render_seo_analytics_intro(): void
    {
        echo '<p>' . esc_html__('Automate structured event schema for Google and bridge checkout conversions to your marketing pixels.', 'venue-family') . '</p>';
    }

    public function field_organization_slug(): void
    {
        $opts = get_option('venue_family_options', []);
        $val = $opts['organization_slug'] ?? '';
        echo '<input type="text" name="venue_family_options[organization_slug]" value="' . esc_attr($val) . '" class="regular-text" placeholder="e.g. the-418-project">';
        echo '<p class="description">' . esc_html__('Your organization identifier in Venue Family (found in your Venue Family dashboard URL).', 'venue-family') . '</p>';
    }

    public function field_api_base_url(): void
    {
        $opts = get_option('venue_family_options', []);
        $val = $opts['api_base_url'] ?? VENUE_FAMILY_DEFAULT_API_URL;
        echo '<input type="url" name="venue_family_options[api_base_url]" value="' . esc_attr($val) . '" class="regular-text">';
        echo '<p class="description">' . esc_html__('Default is https://venuefamily.com. Change only for staging or local testing.', 'venue-family') . '</p>';
    }

    public function field_api_key(): void
    {
        $opts = get_option('venue_family_options', []);
        $val = $opts['api_key'] ?? '';
        echo '<input type="password" name="venue_family_options[api_key]" value="' . esc_attr($val) . '" class="regular-text">';
        echo '<p class="description">' . esc_html__('Optional. Required only if you have enabled private API access under Venue Family Settings → API.', 'venue-family') . '</p>';
    }

    public function field_default_layout(): void
    {
        $opts = get_option('venue_family_options', []);
        $val = $opts['default_layout'] ?? 'grid';
        ?>
        <select name="venue_family_options[default_layout]">
            <option value="grid" <?php selected($val, 'grid'); ?>><?php esc_html_e('Responsive Grid Cards', 'venue-family'); ?></option>
            <option value="list" <?php selected($val, 'list'); ?>><?php esc_html_e('Chronological List Rows', 'venue-family'); ?></option>
        </select>
        <?php
    }

    public function field_accent_color(): void
    {
        $opts = get_option('venue_family_options', []);
        $val = $opts['accent_color'] ?? '#2563eb';
        echo '<input type="text" name="venue_family_options[accent_color]" value="' . esc_attr($val) . '" class="vf-color-field" data-default-color="#2563eb">';
    }

    public function field_cache_ttl(): void
    {
        $opts = get_option('venue_family_options', []);
        $val = $opts['cache_ttl'] ?? 900;
        echo '<input type="number" name="venue_family_options[cache_ttl]" value="' . esc_attr((string) $val) . '" min="0" step="60" class="small-text"> ' . esc_html__('seconds (900 = 15 minutes, 0 = disabled)', 'venue-family');
    }

    public function field_enable_schema_seo(): void
    {
        $opts = get_option('venue_family_options', []);
        $checked = !empty($opts['enable_schema_seo']);
        echo '<label><input type="checkbox" name="venue_family_options[enable_schema_seo]" value="1" ' . checked($checked, true, false) . '> ' . esc_html__('Automatically write Schema.org JSON-LD Event metadata to <head> for Google Search and Maps.', 'venue-family') . '</label>';
    }

    public function field_enable_ga4_tracking(): void
    {
        $opts = get_option('venue_family_options', []);
        $checked = !empty($opts['enable_ga4_tracking']);
        echo '<label><input type="checkbox" name="venue_family_options[enable_ga4_tracking]" value="1" ' . checked($checked, true, false) . '> ' . esc_html__('Dispatch purchase conversion events to Google Analytics 4 (gtag).', 'venue-family') . '</label>';
    }

    public function field_enable_gtm_tracking(): void
    {
        $opts = get_option('venue_family_options', []);
        $checked = !empty($opts['enable_gtm_tracking']);
        echo '<label><input type="checkbox" name="venue_family_options[enable_gtm_tracking]" value="1" ' . checked($checked, true, false) . '> ' . esc_html__('Push purchase and lead events to window.dataLayer for Google Tag Manager.', 'venue-family') . '</label>';
    }

    public function field_enable_meta_pixel(): void
    {
        $opts = get_option('venue_family_options', []);
        $checked = !empty($opts['enable_meta_pixel']);
        echo '<label><input type="checkbox" name="venue_family_options[enable_meta_pixel]" value="1" ' . checked($checked, true, false) . '> ' . esc_html__('Dispatch Purchase conversion events to Meta Pixel (fbq).', 'venue-family') . '</label>';
    }

    public function render_settings_page(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap vf-admin-wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

            <div class="vf-admin-header-card">
                <div class="vf-admin-header-content">
                    <h2><?php esc_html_e('Venue Family Integration Hub', 'venue-family'); ?></h2>
                    <p><?php esc_html_e('Connect your WordPress website to Venue Family to seamlessly showcase events, sell tickets without high fees, and embed intake waivers.', 'venue-family'); ?></p>
                </div>
                <div class="vf-admin-actions">
                    <button type="button" id="vf-test-connection-btn" class="button button-secondary">
                        <span class="dashicons dashicons-admin-plugins"></span> <?php esc_html_e('Test Connection', 'venue-family'); ?>
                    </button>
                    <button type="button" id="vf-flush-cache-btn" class="button button-secondary">
                        <span class="dashicons dashicons-update"></span> <?php esc_html_e('Clear Cached Events', 'venue-family'); ?>
                    </button>
                </div>
            </div>

            <div id="vf-ajax-feedback" class="notice notice-info inline" style="display:none;"><p></p></div>

            <form action="options.php" method="post">
                <?php
                settings_fields('venue_family_options_group');
                do_settings_sections('venue-family');
                submit_button(__('Save Settings', 'venue-family'));
                ?>
            </form>

            <hr>

            <div class="vf-shortcode-reference">
                <h3><?php esc_html_e('Quick Shortcode Reference', 'venue-family'); ?></h3>
                <table class="widefat striped">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Shortcode', 'venue-family'); ?></th>
                            <th><?php esc_html_e('Description', 'venue-family'); ?></th>
                            <th><?php esc_html_e('Parameters', 'venue-family'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>[venue_family_events]</code></td>
                            <td><?php esc_html_e('Native SEO-friendly upcoming events grid/list with Google Schema.', 'venue-family'); ?></td>
                            <td><code>view="grid|list" limit="12" filter="upcoming|past" type="show"</code></td>
                        </tr>
                        <tr>
                            <td><code>[venue_family_calendar]</code></td>
                            <td><?php esc_html_e('Interactive calendar schedule embed with auto-resizing.', 'venue-family'); ?></td>
                            <td><code>height="700" type="class"</code></td>
                        </tr>
                        <tr>
                            <td><code>[venue_family_tickets event="slug"]</code></td>
                            <td><?php esc_html_e('Inline ticket checkout flow directly in your page.', 'venue-family'); ?></td>
                            <td><code>event="event-slug" height="850"</code></td>
                        </tr>
                        <tr>
                            <td><code>[venue_family_form slug="slug"]</code></td>
                            <td><?php esc_html_e('Rental inquiry or dynamic liability waiver embed.', 'venue-family'); ?></td>
                            <td><code>slug="waiver-form-slug" height="600"</code></td>
                        </tr>
                        <tr>
                            <td><code>[venue_family_widget]</code></td>
                            <td><?php esc_html_e('Compact sidebar or footer upcoming events widget.', 'venue-family'); ?></td>
                            <td><code>limit="5" height="450"</code></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
    }

    public function ajax_test_connection(): void
    {
        check_ajax_referer('vf_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('Unauthorized permission.', 'venue-family')]);
        }

        $result = $this->api->test_connection();
        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }

    public function ajax_flush_cache(): void
    {
        check_ajax_referer('vf_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('Unauthorized permission.', 'venue-family')]);
        }

        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_vf_%' OR option_name LIKE '_transient_timeout_vf_%'");

        wp_send_json_success(['message' => __('All Venue Family cached events, locations, and transient responses were cleared successfully.', 'venue-family')]);
    }
}
