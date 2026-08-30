<?php

if (!defined('ABSPATH')) {
    exit;
}

class Venue_Family_Elementor_Form extends \Elementor\Widget_Base
{
    private Venue_Family_Shortcodes $shortcodes;

    public function __construct(Venue_Family_Shortcodes $shortcodes, array $data = [], $args = null)
    {
        $this->shortcodes = $shortcodes;
        parent::__construct($data, $args);
    }

    public function get_name(): string
    {
        return 'venue_family_form';
    }

    public function get_title(): string
    {
        return __('Venue Family: Dynamic Form & Waiver', 'venue-family');
    }

    public function get_icon(): string
    {
        return 'eicon-form-horizontal';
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
                'label' => __('Form Settings', 'venue-family'),
            ]
        );

        $this->add_control(
            'slug',
            [
                'label'       => __('Form Slug (Required)', 'venue-family'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'e.g. rental-inquiry or liability-waiver',
            ]
        );

        $this->add_control(
            'height',
            [
                'label'   => __('Initial Height (px)', 'venue-family'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'min'     => 300,
                'max'     => 1200,
                'step'    => 50,
                'default' => 600,
            ]
        );

        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        echo $this->shortcodes->render_form($settings);
    }
}
