<?php

if (!defined('ABSPATH')) {
    exit;
}

class Venue_Family_Elementor_Calendar extends \Elementor\Widget_Base
{
    private Venue_Family_Shortcodes $shortcodes;

    public function __construct(Venue_Family_Shortcodes $shortcodes, array $data = [], $args = null)
    {
        $this->shortcodes = $shortcodes;
        parent::__construct($data, $args);
    }

    public function get_name(): string
    {
        return 'venue_family_calendar';
    }

    public function get_title(): string
    {
        return __('Venue Family: Interactive Calendar', 'venue-family');
    }

    public function get_icon(): string
    {
        return 'eicon-calendar-alt';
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
                'label' => __('Calendar Settings', 'venue-family'),
            ]
        );

        $this->add_control(
            'height',
            [
                'label'   => __('Initial Height (px)', 'venue-family'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'min'     => 400,
                'max'     => 1400,
                'step'    => 50,
                'default' => 700,
            ]
        );

        $this->add_control(
            'type',
            [
                'label'       => __('Event Type Filter (Optional)', 'venue-family'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'e.g. show, class',
            ]
        );

        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        echo $this->shortcodes->render_calendar($settings);
    }
}
