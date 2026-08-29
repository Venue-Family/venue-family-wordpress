<?php

if (!defined('ABSPATH')) {
    exit;
}

class Venue_Family_SEO
{
    private Venue_Family_API_Client $api;
    private array $events_for_head = [];

    public function __construct(Venue_Family_API_Client $api)
    {
        $this->api = $api;

        $options = get_option('venue_family_options', []);
        if (!empty($options['enable_schema_seo'])) {
            add_action('wp_head', [$this, 'output_head_schema'], 30);
        }
    }

    /**
     * Register an event to have its Schema.org metadata printed in <head>.
     *
     * @param array<string, mixed> $event
     */
    public function queue_event_schema(array $event): void
    {
        $id = $event['id'] ?? null;
        if ($id && !isset($this->events_for_head[$id])) {
            $this->events_for_head[$id] = $event;
        }
    }

    /**
     * Generate Schema.org JSON-LD structured data for an event.
     *
     * @param array<string, mixed> $event
     * @return array<string, mixed>|null
     */
    public function generate_event_schema(array $event): ?array
    {
        if (empty($event['name']) && empty($event['title'])) {
            return null;
        }

        $title = $event['name'] ?? $event['title'];
        $next_date = $event['next_date'] ?? ($event['upcoming_dates'][0] ?? null);

        // Derive start date
        $start_date = null;
        $end_date = null;
        if (!empty($next_date['date'])) {
            $start_time = !empty($next_date['event_start']) ? $next_date['event_start'] : (!empty($next_date['start_time']) ? $next_date['start_time'] : '19:00:00');
            $end_time = !empty($next_date['event_end']) ? $next_date['event_end'] : (!empty($next_date['end_time']) ? $next_date['end_time'] : '21:30:00');
            
            // Format ISO8601
            $start_date = date('c', strtotime($next_date['date'] . ' ' . $start_time));
            $end_date = date('c', strtotime($next_date['date'] . ' ' . $end_time));
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type'    => 'Event',
            'name'     => wp_strip_all_tags($title),
            'eventStatus' => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
        ];

        if (!empty($event['description'])) {
            $schema['description'] = wp_strip_all_tags($event['description']);
        }

        if ($start_date) {
            $schema['startDate'] = $start_date;
        }

        if ($end_date) {
            $schema['endDate'] = $end_date;
        }

        if (!empty($event['image_url'])) {
            $schema['image'] = esc_url_raw($event['image_url']);
        } elseif (!empty($event['cover_image_url'])) {
            $schema['image'] = esc_url_raw($event['cover_image_url']);
        }

        // Location data
        $location = $next_date['locations'][0] ?? ($event['locations'][0] ?? null);
        if ($location) {
            $place = [
                '@type' => 'Place',
                'name'  => $location['name'] ?? 'Venue',
            ];

            if (!empty($location['address']) || !empty($location['city'])) {
                $place['address'] = [
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => $location['address'] ?? '',
                    'addressLocality' => $location['city'] ?? '',
                    'addressRegion'   => $location['state'] ?? '',
                    'postalCode'      => $location['zip'] ?? '',
                    'addressCountry'  => 'US',
                ];
            }

            $schema['location'] = $place;
        }

        // Offers / Ticketing
        $ticketing = $event['ticketing'] ?? null;
        $price = $event['ticket_price'] ?? ($ticketing['starting_price'] ?? null);
        if ($price !== null) {
            $offer = [
                '@type'         => 'Offer',
                'price'         => number_format((float)$price, 2, '.', ''),
                'priceCurrency' => 'USD',
                'availability'  => 'https://schema.org/InStock',
            ];

            if (!empty($event['slug'])) {
                $org = $this->api->get_organization_slug();
                $offer['url'] = esc_url_raw("{$this->api->get_api_base_url()}/embed/{$org}/events/{$event['slug']}/tickets");
            }

            if ($start_date) {
                $offer['validFrom'] = date('c');
            }

            $schema['offers'] = $offer;
        }

        // Performers
        if (!empty($event['performers']) && is_array($event['performers'])) {
            $performers = [];
            foreach ($event['performers'] as $p) {
                if (!empty($p['name'])) {
                    $performers[] = [
                        '@type' => 'PerformingGroup',
                        'name'  => wp_strip_all_tags($p['name']),
                    ];
                }
            }
            if (!empty($performers)) {
                $schema['performer'] = count($performers) === 1 ? $performers[0] : $performers;
            }
        }

        return $schema;
    }

    /**
     * Print schema script tags into wp_head.
     */
    public function output_head_schema(): void
    {
        if (empty($this->events_for_head)) {
            return;
        }

        foreach ($this->events_for_head as $event) {
            $schema = $this->generate_event_schema($event);
            if ($schema) {
                echo "\n<!-- Venue Family Event Schema -->\n";
                echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "</script>\n";
            }
        }
    }
}
