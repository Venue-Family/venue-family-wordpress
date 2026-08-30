<?php

if (!defined('ABSPATH')) {
    exit;
}

class Venue_Family_Elementor_Events extends \Elementor\Widget_Base
{
    private Venue_Family_Shortcodes $shortcodes;

    public function __construct(Venue_Family_Shortcodes $shortcodes, array $data = [], $args = null)
    {
        $this->shortcodes = $shortcodes;
        parent::__construct($data, $args);
    }

    public function get_name(): string
    {
        return 'venue_family_events';
    }

    public function get_title(): string
    {
        return __('Venue Family: Event Listings', 'venue-family');
    }

    public function get_icon(): string
    {
        return 'eicon-calendar';
    }

    public function get_categories(): array
    {
        return ['venue-family'];
    }

    protected function register_controls(): void
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('Event Listings Settings', 'venue-family'),
            ]
        );

        $this->add_control(
            'filter',
            [
                'label'   => __('Filter Preset', 'venue-family'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'upcoming',
                'options' => [
                    'upcoming'  => __('Upcoming Events', 'venue-family'),
                    'past'      => __('Past Events (Archive)', 'venue-family'),
                    'recurring' => __('Recurring Series & Classes', 'venue-family'),
                    'all'       => __('All Events', 'venue-family'),
                ],
            ]
        );

        $this->add_control(
            'view',
            [
                'label'   => __('Layout Style', 'venue-family'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'grid',
                'options' => [
                    'grid' => __('Responsive Card Grid', 'venue-family'),
                    'list' => __('Chronological Rows List', 'venue-family'),
                ],
            ]
        );

        $this->add_control(
            'columns',
            [
                'label'     => __('Grid Columns', 'venue-family'),
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'min'       => 1,
                'max'       => 4,
                'default'   => 3,
                'condition' => ['view' => 'grid'],
            ]
        );

        $this->add_control(
            'limit',
            [
                'label'   => __('Event Count Limit', 'venue-family'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'min'     => 1,
                'max'     => 50,
                'default' => 12,
            ]
        );

        $this->add_control(
            'type',
            [
                'label'       => __('Event Type (Optional)', 'venue-family'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'e.g. performance, class, workshop',
            ]
        );

        $this->add_control(
            'location',
            [
                'label'       => __('Location Stub (Optional)', 'venue-family'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'e.g. main-theater',
            ]
        );

        $this->add_control(
            'show_filters',
            [
                'label'        => __('Show Search & Filter Bar', 'venue-family'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __('Yes', 'venue-family'),
                'label_off'    => __('No', 'venue-family'),
                'return_value' => 'true',
                'default'      => 'false',
            ]
        );

        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        echo $this->shortcodes->render_events($settings);
    }
}
