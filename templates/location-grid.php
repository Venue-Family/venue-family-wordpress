<?php
/**
 * Venue Family — Locations / Spaces Grid Template
 *
 * Can be overridden in theme: your-theme/venue-family/location-grid.php
 *
 * @var array<int, array<string, mixed>> $locations
 * @var array<string, mixed> $args
 */

if (!defined('ABSPATH')) {
    exit;
}

$cols = !empty($args['columns']) ? (int) $args['columns'] : 3;
$cols_class = 'vf-cols-' . min(4, max(1, $cols));
?>
<div class="vf-locations-grid <?php echo esc_attr($cols_class); ?>">
    <?php foreach ($locations as $location) : ?>
        <?php
        $card_template = $this->get_template_path('location-card.php');
        if (file_exists($card_template)) {
            include $card_template;
        }
        ?>
    <?php endforeach; ?>
</div>
