<?php

if (!defined('ABSPATH')) {
    exit;
}

class Venue_Family_Elementor_Locations extends \Elementor\Widget_Base
{
    private Venue_Family_Shortcodes $shortcodes;

    public function __construct(Venue_Family_Shortcodes $shortcodes, array $data = [], $args = null)
    {
        $this->shortcodes = $shortcodes;
        parent::__construct($data, $args);
    }

    public function get_name(): string
    {
        return 'venue_family_locations';
    }

    public function get_title(): string
    {
        return __('Venue Family: Spaces & Locations', 'venue-family');
    }

    public function get_icon(): string
    {
        return 'eicon-map-pin';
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
                'label' => __('Locations Settings', 'venue-family'),
            ]
        );

        $this->add_control(
            'columns',
            [
                'label'   => __('Grid Columns', 'venue-family'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'min'     => 1,
                'max'     => 4,
                'default' => 3,
            ]
        );

        $this->add_control(
            'inquiry_form_slug',
            [
                'label'       => __('Rental Inquiry Form Slug', 'venue-family'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'e.g. rental-inquiry',
                'default'     => 'rental-inquiry',
            ]
        );

        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        echo $this->shortcodes->render_locations($settings);
    }
}
