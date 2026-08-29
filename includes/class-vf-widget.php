<?php

if (!defined('ABSPATH')) {
    exit;
}

class Venue_Family_Widget extends WP_Widget
{
    public function __construct()
    {
        parent::__construct(
            'venue_family_widget',
            __('Venue Family: Events Widget', 'venue-family'),
            [
                'description' => __('Display upcoming events from your Venue Family organization.', 'venue-family'),
                'customize_selective_refresh' => true,
            ]
        );
    }

    public function widget($args, $instance): void
    {
        $title = !empty($instance['title']) ? $instance['title'] : __('Upcoming Events', 'venue-family');
        $title = apply_filters('widget_title', $title, $instance, $this->id_base);
        $limit = !empty($instance['limit']) ? (int) $instance['limit'] : 5;
        $org   = !empty($instance['organization']) ? sanitize_title($instance['organization']) : '';

        echo $args['before_widget'];

        if (!empty($title)) {
            echo $args['before_title'] . esc_html($title) . $args['after_title'];
        }

        $shortcode = sprintf('[venue_family_widget limit="%d"', $limit);
        if (!empty($org)) {
            $shortcode .= sprintf(' organization="%s"', esc_attr($org));
        }
        $shortcode .= ']';

        echo do_shortcode($shortcode);

        echo $args['after_widget'];
    }

    public function form($instance): void
    {
        $title = !empty($instance['title']) ? $instance['title'] : __('Upcoming Events', 'venue-family');
        $limit = !empty($instance['limit']) ? (int) $instance['limit'] : 5;
        $org   = !empty($instance['organization']) ? $instance['organization'] : '';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'venue-family'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('limit')); ?>"><?php esc_html_e('Number of events to show:', 'venue-family'); ?></label>
            <input class="tiny-text" id="<?php echo esc_attr($this->get_field_id('limit')); ?>" name="<?php echo esc_attr($this->get_field_name('limit')); ?>" type="number" step="1" min="1" max="20" value="<?php echo esc_attr((string) $limit); ?>" size="3">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('organization')); ?>"><?php esc_html_e('Organization Slug (optional override):', 'venue-family'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('organization')); ?>" name="<?php echo esc_attr($this->get_field_name('organization')); ?>" type="text" value="<?php echo esc_attr($org); ?>" placeholder="Leave blank to use default">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance): array
    {
        $instance = [];
        $instance['title']        = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['limit']        = (!empty($new_instance['limit'])) ? max(1, min(20, (int) $new_instance['limit'])) : 5;
        $instance['organization'] = (!empty($new_instance['organization'])) ? sanitize_title($new_instance['organization']) : '';

        return $instance;
    }
}
