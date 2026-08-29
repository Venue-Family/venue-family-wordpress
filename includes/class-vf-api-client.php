<?php

if (!defined('ABSPATH')) {
    exit;
}

class Venue_Family_API_Client
{
    private array $options;

    public function __construct(?array $options = null)
    {
        $this->options = $options ?? get_option('venue_family_options', []);
    }

    public function get_organization_slug(): string
    {
        return sanitize_title($this->options['organization_slug'] ?? '');
    }

    public function get_api_base_url(): string
    {
        $url = !empty($this->options['api_base_url']) ? $this->options['api_base_url'] : VENUE_FAMILY_DEFAULT_API_URL;
        return untrailingslashit(esc_url_raw($url));
    }

    public function get_api_key(): string
    {
        return sanitize_text_field($this->options['api_key'] ?? '');
    }

    public function get_cache_ttl(): int
    {
        return isset($this->options['cache_ttl']) ? max(0, (int) $this->options['cache_ttl']) : 900;
    }

    /**
     * Fetch public events for the organization.
     *
     * @param array<string, mixed> $args
     * @return array<string, mixed>|WP_Error
     */
    public function get_events(array $args = []): array|WP_Error
    {
        $org_slug = !empty($args['organization']) ? sanitize_title($args['organization']) : $this->get_organization_slug();
        if (empty($org_slug)) {
            return new WP_Error('missing_org', __('Please configure an Organization Slug in Venue Family settings.', 'venue-family'));
        }

        $query_params = [
            'filter'     => !empty($args['filter']) ? sanitize_key($args['filter']) : 'upcoming',
            'limit'      => !empty($args['limit']) ? (int) $args['limit'] : 10,
            'type'       => !empty($args['type']) ? sanitize_text_field($args['type']) : null,
            'category'   => !empty($args['category']) ? sanitize_text_field($args['category']) : null,
            'location'   => !empty($args['location']) ? sanitize_text_field($args['location']) : null,
            'tags'       => !empty($args['tags']) ? sanitize_text_field($args['tags']) : null,
            'search'     => !empty($args['search']) ? sanitize_text_field($args['search']) : null,
            'start_date' => !empty($args['start_date']) ? sanitize_text_field($args['start_date']) : null,
            'end_date'   => !empty($args['end_date']) ? sanitize_text_field($args['end_date']) : null,
            'page'       => !empty($args['page']) ? (int) $args['page'] : null,
            'per_page'   => !empty($args['per_page']) ? (int) $args['per_page'] : null,
        ];

        // Strip null entries
        $query_params = array_filter($query_params, fn($v) => $v !== null && $v !== '');

        $cache_key = 'vf_events_' . md5($org_slug . '_' . serialize($query_params));
        $cache_ttl = $this->get_cache_ttl();

        if ($cache_ttl > 0 && !isset($args['bypass_cache'])) {
            $cached = get_transient($cache_key);
            if ($cached !== false && is_array($cached)) {
                return $cached;
            }
        }

        $endpoint = "/api/public/{$org_slug}/events";
        $response = $this->request('GET', $endpoint, $query_params);

        if (is_wp_error($response)) {
            return $response;
        }

        if ($cache_ttl > 0) {
            set_transient($cache_key, $response, $cache_ttl);
        }

        return $response;
    }

    /**
     * Fetch a single event by slug.
     *
     * @param string $event_slug
     * @param string|null $org_slug
     * @return array<string, mixed>|WP_Error
     */
    public function get_event(string $event_slug, ?string $org_slug = null): array|WP_Error
    {
        $org = $org_slug ? sanitize_title($org_slug) : $this->get_organization_slug();
        if (empty($org)) {
            return new WP_Error('missing_org', __('Please configure an Organization Slug.', 'venue-family'));
        }

        $event_slug = sanitize_title($event_slug);
        $cache_key = 'vf_event_' . md5($org . '_' . $event_slug);
        $cache_ttl = $this->get_cache_ttl();

        if ($cache_ttl > 0) {
            $cached = get_transient($cache_key);
            if ($cached !== false && is_array($cached)) {
                return $cached;
            }
        }

        $endpoint = "/api/public/{$org}/events/{$event_slug}";
        $response = $this->request('GET', $endpoint);

        if (is_wp_error($response)) {
            return $response;
        }

        if ($cache_ttl > 0) {
            set_transient($cache_key, $response, $cache_ttl);
        }

        return $response;
    }

    /**
     * Fetch venue locations.
     *
     * @param array<string, mixed> $args
     * @return array<string, mixed>|WP_Error
     */
    public function get_locations(array $args = []): array|WP_Error
    {
        $org = !empty($args['organization']) ? sanitize_title($args['organization']) : $this->get_organization_slug();
        if (empty($org)) {
            return new WP_Error('missing_org', __('Please configure an Organization Slug.', 'venue-family'));
        }

        $cache_key = 'vf_locations_' . md5($org);
        $cache_ttl = $this->get_cache_ttl();

        if ($cache_ttl > 0) {
            $cached = get_transient($cache_key);
            if ($cached !== false && is_array($cached)) {
                return $cached;
            }
        }

        $endpoint = "/api/public/{$org}/locations";
        $response = $this->request('GET', $endpoint, $args);

        if (is_wp_error($response)) {
            return $response;
        }

        if ($cache_ttl > 0) {
            set_transient($cache_key, $response, $cache_ttl);
        }

        return $response;
    }

    /**
     * Test API connection and organization availability.
     *
     * @return array<string, mixed>
     */
    public function test_connection(): array
    {
        $base = $this->get_api_base_url();
        $org = $this->get_organization_slug();

        // 1. Health check
        $health_resp = $this->request('GET', '/api/health');
        if (is_wp_error($health_resp)) {
            return [
                'success' => false,
                'message' => sprintf(__('Unable to connect to Venue Family server (%s): %s', 'venue-family'), esc_html($base), $health_resp->get_error_message()),
            ];
        }

        if (empty($org)) {
            return [
                'success' => true,
                'message' => __('Connected to Venue Family server, but Organization Slug is not yet configured.', 'venue-family'),
            ];
        }

        // 2. Organization check
        $events_resp = $this->get_events(['bypass_cache' => true, 'limit' => 1]);
        if (is_wp_error($events_resp)) {
            return [
                'success' => false,
                'message' => sprintf(__('Organization "%s" verification failed: %s', 'venue-family'), esc_html($org), $events_resp->get_error_message()),
            ];
        }

        return [
            'success' => true,
            'message' => sprintf(__('Successfully connected to Venue Family for "%s"!', 'venue-family'), esc_html($org)),
            'eventCount' => count($events_resp['data'] ?? []),
        ];
    }

    /**
     * Execute an HTTP request against the Venue Family API.
     *
     * @param string $method
     * @param string $endpoint
     * @param array<string, mixed> $params
     * @return array<string, mixed>|WP_Error
     */
    private function request(string $method, string $endpoint, array $params = []): array|WP_Error
    {
        $url = $this->get_api_base_url() . $endpoint;
        $headers = [
            'Accept' => 'application/json',
            'User-Agent' => 'Venue-Family-WordPress/' . VENUE_FAMILY_VERSION . ' (WordPress/' . get_bloginfo('version') . ')',
        ];

        $api_key = $this->get_api_key();
        if (!empty($api_key)) {
            $headers['Authorization'] = 'Bearer ' . $api_key;
        }

        $args = [
            'method'  => $method,
            'headers' => $headers,
            'timeout' => 15,
        ];

        if ($method === 'GET' && !empty($params)) {
            $url = add_query_arg($params, $url);
        } elseif ($method === 'POST') {
            $args['headers']['Content-Type'] = 'application/json';
            $args['body'] = wp_json_encode($params);
        }

        $response = wp_remote_request($url, $args);

        if (is_wp_error($response)) {
            return $response;
        }

        $status_code = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if ($status_code === 404) {
            return new WP_Error('not_found', __('Requested resource was not found on Venue Family.', 'venue-family'), ['status' => 404]);
        }

        if ($status_code === 403) {
            $err_msg = $data['error'] ?? __('Access to this Venue Family resource is forbidden or disabled.', 'venue-family');
            return new WP_Error('forbidden', $err_msg, ['status' => 403]);
        }

        if ($status_code === 429) {
            return new WP_Error('rate_limited', __('Venue Family API rate limit exceeded. Please wait a moment before trying again.', 'venue-family'), ['status' => 429]);
        }

        if ($status_code < 200 || $status_code >= 300) {
            $err_msg = $data['message'] ?? $data['error'] ?? sprintf(__('Venue Family API returned HTTP %d', 'venue-family'), $status_code);
            return new WP_Error('api_error', $err_msg, ['status' => $status_code]);
        }

        return is_array($data) ? $data : ['data' => $data];
    }
}
