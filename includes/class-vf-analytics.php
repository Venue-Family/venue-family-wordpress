<?php

if (!defined('ABSPATH')) {
    exit;
}

class Venue_Family_Analytics
{
    private array $options;

    public function __construct(?array $options = null)
    {
        $this->options = $options ?? get_option('venue_family_options', []);
    }

    public function is_ga4_enabled(): bool
    {
        return !empty($this->options['enable_ga4_tracking']);
    }

    public function is_gtm_enabled(): bool
    {
        return !empty($this->options['enable_gtm_tracking']);
    }

    public function is_meta_pixel_enabled(): bool
    {
        return !empty($this->options['enable_meta_pixel']);
    }

    /**
     * Get tracking configuration for client-side JS localization.
     *
     * @return array<string, mixed>
     */
    public function get_client_config(): array
    {
        return [
            'ga4'  => $this->is_ga4_enabled(),
            'gtm'  => $this->is_gtm_enabled(),
            'meta' => $this->is_meta_pixel_enabled(),
        ];
    }
}
