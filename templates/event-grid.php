<?php
/**
 * Venue Family — Event Grid Template
 *
 * Can be overridden in theme: your-theme/venue-family/event-grid.php
 *
 * @var array<int, array<string, mixed>> $events
 * @var array<string, mixed> $args
 */

if (!defined('ABSPATH')) {
    exit;
}

$cols = !empty($args['columns']) ? (int) $args['columns'] : 3;
$cols_class = 'vf-cols-' . min(4, max(1, $cols));
?>
<div class="vf-events-grid <?php echo esc_attr($cols_class); ?>">
    <?php foreach ($events as $event) : ?>
        <?php
        $card_template = $this->get_template_path('event-card.php');
        if (file_exists($card_template)) {
            include $card_template;
        }
        ?>
    <?php endforeach; ?>
</div>
