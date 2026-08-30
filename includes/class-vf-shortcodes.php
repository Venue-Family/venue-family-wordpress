<?php

if (!defined('ABSPATH')) {
    exit;
}

class Venue_Family_Shortcodes
{
    private Venue_Family_API_Client $api;
    private Venue_Family_SEO $seo;

    public function __construct(Venue_Family_API_Client $api, Venue_Family_SEO $seo)
    {
        $this->api = $api;
        $this->seo = $seo;
        $this->register_shortcodes();
    }

    private function register_shortcodes(): void
    {
        add_shortcode('venue_family_events', [$this, 'render_events']);
        add_shortcode('venue_family_calendar', [$this, 'render_calendar']);
        add_shortcode('venue_family_event', [$this, 'render_single_event']);
        add_shortcode('venue_family_tickets', [$this, 'render_tickets']);
        add_shortcode('venue_family_form', [$this, 'render_form']);
        add_shortcode('venue_family_widget', [$this, 'render_widget']);
        add_shortcode('venue_family_signin', [$this, 'render_signin']);
        add_shortcode('venue_family_orders', [$this, 'render_orders']);
        add_shortcode('venue_family_locations', [$this, 'render_locations']);
        add_shortcode('venue_family_reviews', [$this, 'render_reviews']);
        add_shortcode('venue_family_volunteering', [$this, 'render_volunteering']);
        add_shortcode('venue_family_dashboard', [$this, 'render_dashboard']);
    }

    public function get_template_path(string $template_name): string
    {
        $theme_template = locate_template(['venue-family/' . $template_name, $template_name]);
        if ($theme_template) {
            return $theme_template;
        }

        return VENUE_FAMILY_DIR . 'templates/' . $template_name;
    }

    /**
     * [venue_family_events] — Native API grid or list view with optional filters.
     *
     * @param array<string, mixed> $atts
     * @return string
     */
    public function render_events(array $atts = []): string
    {
        $options = get_option('venue_family_options', []);
        $default_layout = $options['default_layout'] ?? 'grid';

        $args = shortcode_atts([
            'organization' => $this->api->get_organization_slug(),
            'filter'       => 'upcoming',
            'limit'        => 12,
            'type'         => '',
            'category'     => '',
            'location'     => '',
            'tags'         => '',
            'view'         => $default_layout,
            'columns'      => 3,
            'show_images'  => 'true',
            'show_filters' => 'false',
        ], $atts, 'venue_family_events');

        // Allow frontend query overrides if filter bar is active
        if (!empty($_GET['vf_search'])) {
            $args['search'] = sanitize_text_field($_GET['vf_search']);
        }
        if (!empty($_GET['vf_type'])) {
            $args['type'] = sanitize_text_field($_GET['vf_type']);
        }

        wp_enqueue_style('venue-family-public');
        wp_enqueue_script('venue-family-resizer');

        $api_params = [
            'organization' => $args['organization'],
            'filter'       => $args['filter'],
            'limit'        => (int) $args['limit'],
            'type'         => $args['type'],
            'category'     => $args['category'],
            'location'     => $args['location'],
            'tags'         => $args['tags'],
            'search'       => $args['search'] ?? null,
        ];

        $response = $this->api->get_events($api_params);

        if (is_wp_error($response)) {
            if (current_user_can('manage_options')) {
                return '<div class="vf-notice vf-notice-error"><p>' . esc_html($response->get_error_message()) . '</p></div>';
            }
            return '<p class="vf-empty-state">' . esc_html__('No upcoming events scheduled at this time.', 'venue-family') . '</p>';
        }

        $events = $response['data'] ?? [];

        // Queue SEO metadata in head
        foreach ($events as $event) {
            $this->seo->queue_event_schema($event);
        }

        ob_start();
        $template = ($args['view'] === 'list') ? 'event-list.php' : 'event-grid.php';
        $template_file = $this->get_template_path($template);

        if (file_exists($template_file)) {
            include $template_file;
        }

        return (string) ob_get_clean();
    }

    /**
     * [venue_family_locations] — Native spaces & rental venue directory.
     *
     * @param array<string, mixed> $atts
     * @return string
     */
    public function render_locations(array $atts = []): string
    {
        $args = shortcode_atts([
            'organization'      => $this->api->get_organization_slug(),
            'columns'           => 3,
            'inquiry_form_slug' => 'rental-inquiry',
        ], $atts, 'venue_family_locations');

        wp_enqueue_style('venue-family-public');
        wp_enqueue_script('venue-family-resizer');

        $response = $this->api->get_locations(['organization' => $args['organization']]);

        if (is_wp_error($response)) {
            if (current_user_can('manage_options')) {
                return '<div class="vf-notice vf-notice-error"><p>' . esc_html($response->get_error_message()) . '</p></div>';
            }
            return '<p class="vf-empty-state">' . esc_html__('No venue spaces found.', 'venue-family') . '</p>';
        }

        $locations = $response['data'] ?? [];
        if (empty($locations)) {
            return '<p class="vf-empty-state">' . esc_html__('No venue spaces available at this time.', 'venue-family') . '</p>';
        }

        ob_start();
        $template_file = $this->get_template_path('location-grid.php');
        if (file_exists($template_file)) {
            include $template_file;
        }

        return (string) ob_get_clean();
    }

    /**
     * [venue_family_calendar] — Embedded interactive schedule.
     */
    public function render_calendar(array $atts = []): string
    {
        $args = shortcode_atts([
            'organization' => $this->api->get_organization_slug(),
            'height'       => 700,
            'type'         => '',
            'limit'        => 10,
        ], $atts, 'venue_family_calendar');

        $query = [];
        if (!empty($args['type'])) {
            $query['type'] = $args['type'];
        }
        if (!empty($args['limit'])) {
            $query['limit'] = $args['limit'];
        }

        $url = "{$this->api->get_api_base_url()}/embed/{$args['organization']}/events";
        if (!empty($query)) {
            $url = add_query_arg($query, $url);
        }

        return $this->render_embed_iframe($url, (int) $args['height'], __('Venue Family Calendar', 'venue-family'));
    }

    /**
     * [venue_family_tickets] — Inline ticket checkout embed.
     */
    public function render_tickets(array $atts = []): string
    {
        $args = shortcode_atts([
            'event'        => '',
            'organization' => $this->api->get_organization_slug(),
            'height'       => 850,
        ], $atts, 'venue_family_tickets');

        if (empty($args['event'])) {
            return '<div class="vf-notice vf-notice-error"><p>' . esc_html__('Error: Please specify an event slug in [venue_family_tickets event="..."]', 'venue-family') . '</p></div>';
        }

        $url = "{$this->api->get_api_base_url()}/embed/{$args['organization']}/events/{$args['event']}/tickets";
        return $this->render_embed_iframe($url, (int) $args['height'], __('Venue Family Ticket Checkout', 'venue-family'));
    }

    /**
     * [venue_family_form] — Dynamic intake form / waiver embed.
     */
    public function render_form(array $atts = []): string
    {
        $args = shortcode_atts([
            'slug'         => '',
            'organization' => $this->api->get_organization_slug(),
            'height'       => 600,
        ], $atts, 'venue_family_form');

        if (empty($args['slug'])) {
            return '<div class="vf-notice vf-notice-error"><p>' . esc_html__('Error: Please specify a form slug in [venue_family_form slug="..."]', 'venue-family') . '</p></div>';
        }

        $url = "{$this->api->get_api_base_url()}/embed/{$args['organization']}/forms/{$args['slug']}";
        return $this->render_embed_iframe($url, (int) $args['height'], __('Venue Family Form', 'venue-family'));
    }

    /**
     * [venue_family_widget] — Compact sidebar events widget.
     */
    public function render_widget(array $atts = []): string
    {
        $args = shortcode_atts([
            'organization' => $this->api->get_organization_slug(),
            'limit'        => 5,
            'type'         => '',
            'height'       => 450,
        ], $atts, 'venue_family_widget');

        $query = ['limit' => (int) $args['limit']];
        if (!empty($args['type'])) {
            $query['type'] = $args['type'];
        }

        $url = add_query_arg($query, "{$this->api->get_api_base_url()}/embed/{$args['organization']}/widget");
        return $this->render_embed_iframe($url, (int) $args['height'], __('Venue Family Widget', 'venue-family'));
    }

    /**
     * [venue_family_signin] — Attendee kiosk check-in embed.
     */
    public function render_signin(array $atts = []): string
    {
        $args = shortcode_atts([
            'organization' => $this->api->get_organization_slug(),
            'height'       => 650,
        ], $atts, 'venue_family_signin');

        $url = "{$this->api->get_api_base_url()}/embed/{$args['organization']}/sign-in";
        return $this->render_embed_iframe($url, (int) $args['height'], __('Venue Family Sign-In', 'venue-family'));
    }

    /**
     * [venue_family_orders] — Attendee order and tickets lookup embed.
     */
    public function render_orders(array $atts = []): string
    {
        $args = shortcode_atts([
            'organization' => $this->api->get_organization_slug(),
            'height'       => 750,
        ], $atts, 'venue_family_orders');

        $url = "{$this->api->get_api_base_url()}/embed/{$args['organization']}/orders";
        return $this->render_embed_iframe($url, (int) $args['height'], __('Venue Family Orders', 'venue-family'));
    }

    /**
     * [venue_family_reviews] — Organization/location review form embed.
     */
    public function render_reviews(array $atts = []): string
    {
        $args = shortcode_atts([
            'organization' => $this->api->get_organization_slug(),
            'type'         => 'organization',
            'height'       => 600,
        ], $atts, 'venue_family_reviews');

        $query = [
            'type' => $args['type'],
        ];

        $url = add_query_arg($query, "{$this->api->get_api_base_url()}/embed/reviews");
        return $this->render_embed_iframe($url, (int) $args['height'], __('Venue Family Reviews', 'venue-family'));
    }

    /**
     * [venue_family_volunteering] — Volunteering shifts embed.
     */
    public function render_volunteering(array $atts = []): string
    {
        $args = shortcode_atts([
            'organization' => $this->api->get_organization_slug(),
            'height'       => 850,
        ], $atts, 'venue_family_volunteering');

        $url = "{$this->api->get_api_base_url()}/embed/{$args['organization']}/volunteering";
        return $this->render_embed_iframe($url, (int) $args['height'], __('Venue Family Volunteering', 'venue-family'));
    }

    /**
     * [venue_family_dashboard] — Member dashboard embed.
     */
    public function render_dashboard(array $atts = []): string
    {
        $args = shortcode_atts([
            'organization' => $this->api->get_organization_slug(),
            'height'       => 800,
        ], $atts, 'venue_family_dashboard');

        $url = "{$this->api->get_api_base_url()}/embed/{$args['organization']}/dashboard";
        return $this->render_embed_iframe($url, (int) $args['height'], __('Venue Family Member Dashboard', 'venue-family'));
    }

    /**
     * [venue_family_event] — Single event details showcase.
     */
    public function render_single_event(array $atts = []): string
    {
        $args = shortcode_atts([
            'slug'         => '',
            'organization' => $this->api->get_organization_slug(),
        ], $atts, 'venue_family_event');

        if (empty($args['slug'])) {
            return '<div class="vf-notice vf-notice-error"><p>' . esc_html__('Error: Please specify an event slug in [venue_family_event slug="..."]', 'venue-family') . '</p></div>';
        }

        wp_enqueue_style('venue-family-public');
        wp_enqueue_script('venue-family-resizer');

        $response = $this->api->get_event($args['slug'], $args['organization']);
        if (is_wp_error($response)) {
            return '<div class="vf-notice vf-notice-error"><p>' . esc_html($response->get_error_message()) . '</p></div>';
        }

        $event = $response['data'] ?? [];
        if (empty($event)) {
            return '<p class="vf-empty-state">' . esc_html__('Event not found.', 'venue-family') . '</p>';
        }

        $this->seo->queue_event_schema($event);

        ob_start();
        $template_file = $this->get_template_path('event-single.php');
        if (file_exists($template_file)) {
            include $template_file;
        }

        return (string) ob_get_clean();
    }

    private function render_embed_iframe(string $url, int $height, string $title): string
    {
        wp_enqueue_style('venue-family-public');
        wp_enqueue_script('venue-family-resizer');

        $iframe_id = 'vf-embed-' . wp_unique_id();
        
        ob_start();
        $template_file = $this->get_template_path('embed-wrapper.php');
        if (file_exists($template_file)) {
            include $template_file;
        } else {
            ?>
            <div class="vf-embed-container">
                <iframe
                    id="<?php echo esc_attr($iframe_id); ?>"
                    class="vf-embed-frame"
                    src="<?php echo esc_url($url); ?>"
                    style="width: 100%; min-height: <?php echo esc_attr((string) $height); ?>px; border: none; overflow: hidden;"
                    allow="clipboard-write"
                    loading="lazy"
                    title="<?php echo esc_attr($title); ?>"
                ></iframe>
            </div>
            <?php
        }

        return (string) ob_get_clean();
    }
}
