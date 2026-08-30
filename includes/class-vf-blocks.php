<?php

if (!defined('ABSPATH')) {
    exit;
}

class Venue_Family_Blocks
{
    private Venue_Family_API_Client $api;
    private Venue_Family_Shortcodes $shortcodes;

    public function __construct(Venue_Family_API_Client $api, Venue_Family_Shortcodes $shortcodes)
    {
        $this->api = $api;
        $this->shortcodes = $shortcodes;

        add_filter('block_categories_all', [$this, 'register_block_category'], 10, 2);
        add_action('init', [$this, 'register_blocks']);
        add_action('enqueue_block_editor_assets', [$this, 'enqueue_editor_assets']);
    }

    public function register_block_category(array $categories, $block_editor_context): array
    {
        return array_merge(
            [
                [
                    'slug'  => 'venue-family',
                    'title' => __('Venue Family', 'venue-family'),
                    'icon'  => 'calendar-alt',
                ],
            ],
            $categories
        );
    }

    public function register_blocks(): void
    {
        if (!function_exists('register_block_type')) {
            return;
        }

        // 1. Events List / Grid Block
        register_block_type('venue-family/event-list', [
            'api_version'     => 2,
            'title'           => __('Venue Family — Event Listings', 'venue-family'),
            'category'        => 'venue-family',
            'icon'            => 'calendar-alt',
            'description'     => __('Display upcoming public events in a responsive card grid or list with SEO schema.', 'venue-family'),
            'attributes'      => [
                'organization' => ['type' => 'string', 'default' => ''],
                'filter'       => ['type' => 'string', 'default' => 'upcoming'],
                'view'         => ['type' => 'string', 'default' => 'grid'],
                'limit'        => ['type' => 'number', 'default' => 12],
                'columns'      => ['type' => 'number', 'default' => 3],
                'type'         => ['type' => 'string', 'default' => ''],
                'location'     => ['type' => 'string', 'default' => ''],
                'show_filters' => ['type' => 'string', 'default' => 'false'],
            ],
            'render_callback' => [$this, 'render_block_event_list'],
        ]);

        // 2. Calendar Embed Block
        register_block_type('venue-family/calendar', [
            'api_version'     => 2,
            'title'           => __('Venue Family — Interactive Calendar', 'venue-family'),
            'category'        => 'venue-family',
            'icon'            => 'calendar',
            'description'     => __('Embed the interactive Venue Family calendar schedule with auto-resizing.', 'venue-family'),
            'attributes'      => [
                'organization' => ['type' => 'string', 'default' => ''],
                'height'       => ['type' => 'number', 'default' => 700],
                'type'         => ['type' => 'string', 'default' => ''],
            ],
            'render_callback' => [$this, 'render_block_calendar'],
        ]);

        // 3. Ticket Checkout Block
        register_block_type('venue-family/tickets', [
            'api_version'     => 2,
            'title'           => __('Venue Family — Ticket Checkout', 'venue-family'),
            'category'        => 'venue-family',
            'icon'            => 'tickets-alt',
            'description'     => __('Embed inline ticket purchase checkout for a specific event.', 'venue-family'),
            'attributes'      => [
                'organization' => ['type' => 'string', 'default' => ''],
                'event'        => ['type' => 'string', 'default' => ''],
                'height'       => ['type' => 'number', 'default' => 850],
            ],
            'render_callback' => [$this, 'render_block_tickets'],
        ]);

        // 4. Form Embed Block
        register_block_type('venue-family/form', [
            'api_version'     => 2,
            'title'           => __('Venue Family — Dynamic Form & Waiver', 'venue-family'),
            'category'        => 'venue-family',
            'icon'            => 'feedback',
            'description'     => __('Embed rental inquiries, sign-up forms, or liability waivers.', 'venue-family'),
            'attributes'      => [
                'organization' => ['type' => 'string', 'default' => ''],
                'slug'         => ['type' => 'string', 'default' => ''],
                'height'       => ['type' => 'number', 'default' => 600],
            ],
            'render_callback' => [$this, 'render_block_form'],
        ]);

        // 5. Locations Directory Block
        register_block_type('venue-family/locations', [
            'api_version'     => 2,
            'title'           => __('Venue Family — Spaces & Locations', 'venue-family'),
            'category'        => 'venue-family',
            'icon'            => 'location-alt',
            'description'     => __('Display rental spaces, capacities, hourly rates, and inquiry actions.', 'venue-family'),
            'attributes'      => [
                'organization'      => ['type' => 'string', 'default' => ''],
                'columns'           => ['type' => 'number', 'default' => 3],
                'inquiry_form_slug' => ['type' => 'string', 'default' => 'rental-inquiry'],
            ],
            'render_callback' => [$this, 'render_block_locations'],
        ]);

        // 6. Compact Widget Block
        register_block_type('venue-family/widget', [
            'api_version'     => 2,
            'title'           => __('Venue Family — Compact Events Widget', 'venue-family'),
            'category'        => 'venue-family',
            'icon'            => 'list-view',
            'description'     => __('Compact events row suitable for sidebars, footers, or narrow columns.', 'venue-family'),
            'attributes'      => [
                'organization' => ['type' => 'string', 'default' => ''],
                'limit'        => ['type' => 'number', 'default' => 5],
                'height'       => ['type' => 'number', 'default' => 450],
            ],
            'render_callback' => [$this, 'render_block_widget'],
        ]);

        // 7. Attendee Sign-In Kiosk
        register_block_type('venue-family/signin', [
            'api_version'     => 2,
            'title'           => __('Venue Family — Attendee Sign-In Kiosk', 'venue-family'),
            'category'        => 'venue-family',
            'icon'            => 'id-alt',
            'description'     => __('Lobby check-in kiosk for attendance and sign-in sheets.', 'venue-family'),
            'attributes'      => [
                'organization' => ['type' => 'string', 'default' => ''],
                'height'       => ['type' => 'number', 'default' => 650],
            ],
            'render_callback' => [$this, 'render_block_signin'],
        ]);

        // 8. Orders Lookup
        register_block_type('venue-family/orders', [
            'api_version'     => 2,
            'title'           => __('Venue Family — Customer Orders Lookup', 'venue-family'),
            'category'        => 'venue-family',
            'icon'            => 'cart',
            'description'     => __('Ticket buyer order and ticket lookup sheet.', 'venue-family'),
            'attributes'      => [
                'organization' => ['type' => 'string', 'default' => ''],
                'height'       => ['type' => 'number', 'default' => 750],
            ],
            'render_callback' => [$this, 'render_block_orders'],
        ]);
    }

    public function enqueue_editor_assets(): void
    {
        wp_enqueue_script(
            'venue-family-blocks',
            VENUE_FAMILY_URL . 'assets/js/blocks.js',
            ['wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-i18n'],
            VENUE_FAMILY_VERSION,
            true
        );

        wp_localize_script('venue-family-blocks', 'vfBlockData', [
            'defaultOrg' => $this->api->get_organization_slug(),
        ]);
    }

    public function render_block_event_list(array $attributes): string
    {
        return $this->shortcodes->render_events($attributes);
    }

    public function render_block_calendar(array $attributes): string
    {
        return $this->shortcodes->render_calendar($attributes);
    }

    public function render_block_tickets(array $attributes): string
    {
        return $this->shortcodes->render_tickets($attributes);
    }

    public function render_block_form(array $attributes): string
    {
        return $this->shortcodes->render_form($attributes);
    }

    public function render_block_locations(array $attributes): string
    {
        return $this->shortcodes->render_locations($attributes);
    }

    public function render_block_widget(array $attributes): string
    {
        return $this->shortcodes->render_widget($attributes);
    }

    public function render_block_signin(array $attributes): string
    {
        return $this->shortcodes->render_signin($attributes);
    }

    public function render_block_orders(array $attributes): string
    {
        return $this->shortcodes->render_orders($attributes);
    }
}
