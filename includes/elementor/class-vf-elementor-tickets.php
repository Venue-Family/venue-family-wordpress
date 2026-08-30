<?php

if (!defined('ABSPATH')) {
    exit;
}

class Venue_Family_Elementor_Tickets extends \Elementor\Widget_Base
{
    private Venue_Family_Shortcodes $shortcodes;

    public function __construct(Venue_Family_Shortcodes $shortcodes, array $data = [], $args = null)
    {
        $this->shortcodes = $shortcodes;
        parent::__construct($data, $args);
    }

    public function get_name(): string
    {
        return 'venue_family_tickets';
    }

    public function get_title(): string
    {
        return __('Venue Family: Ticket Checkout', 'venue-family');
    }

    public function get_icon(): string
    {
        return 'eicon-cart';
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
                'label' => __('Checkout Settings', 'venue-family'),
            ]
        );

        $this->add_control(
            'event',
            [
                'label'       => __('Event Slug (Required)', 'venue-family'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'e.g. ecstatic-dance-friday',
            ]
        );

        $this->add_control(
            'height',
            [
                'label'   => __('Initial Height (px)', 'venue-family'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'min'     => 500,
                'max'     => 1600,
                'step'    => 50,
                'default' => 850,
            ]
        );

        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        echo $this->shortcodes->render_tickets($settings);
    }
}
