<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Venue Family — Elementor Page Builder Integration
 */
class Venue_Family_Elementor
{
    private Venue_Family_API_Client $api;
    private Venue_Family_Shortcodes $shortcodes;

    public function __construct(Venue_Family_API_Client $api, Venue_Family_Shortcodes $shortcodes)
    {
        $this->api = $api;
        $this->shortcodes = $shortcodes;

        add_action('elementor/elements/categories_registered', [$this, 'add_elementor_category']);
        add_action('elementor/widgets/register', [$this, 'register_elementor_widgets']);
    }

    public function add_elementor_category($elements_manager): void
    {
        $elements_manager->add_category(
            'venue-family',
            [
                'title' => __('Venue Family', 'venue-family'),
                'icon'  => 'fa fa-calendar',
            ]
        );
    }

    public function register_elementor_widgets($widgets_manager): void
    {
        if (!class_exists('\Elementor\Widget_Base')) {
            return;
        }

        require_once __DIR__ . '/elementor/class-vf-elementor-events.php';
        require_once __DIR__ . '/elementor/class-vf-elementor-calendar.php';
        require_once __DIR__ . '/elementor/class-vf-elementor-tickets.php';
        require_once __DIR__ . '/elementor/class-vf-elementor-form.php';
        require_once __DIR__ . '/elementor/class-vf-elementor-locations.php';

        $widgets_manager->register(new \Venue_Family_Elementor_Events($this->shortcodes));
        $widgets_manager->register(new \Venue_Family_Elementor_Calendar($this->shortcodes));
        $widgets_manager->register(new \Venue_Family_Elementor_Tickets($this->shortcodes));
        $widgets_manager->register(new \Venue_Family_Elementor_Form($this->shortcodes));
        $widgets_manager->register(new \Venue_Family_Elementor_Locations($this->shortcodes));
    }
}
