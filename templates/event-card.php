<?php
/**
 * Venue Family — Event Card Component Template
 *
 * Can be overridden in theme: your-theme/venue-family/event-card.php
 *
 * @var array<string, mixed> $event
 * @var array<string, mixed> $args
 */

if (!defined('ABSPATH')) {
    exit;
}

$title = $event['name'] ?? ($event['title'] ?? '');
$slug = $event['slug'] ?? '';
$subtitle = $event['subtitle'] ?? '';
$summary = $event['summary'] ?? (!empty($event['description']) ? wp_trim_words($event['description'], 18) : '');
$image_url = $event['image_url'] ?? ($event['cover_image_url'] ?? '');
$next_date = $event['next_date'] ?? ($event['upcoming_dates'][0] ?? null);

$date_formatted = '';
if (!empty($next_date['date'])) {
    $timestamp = strtotime($next_date['date']);
    $date_formatted = date_i18n(get_option('date_format', 'M j, Y'), $timestamp);
    if (!empty($next_date['event_start'])) {
        $date_formatted .= ' · ' . date_i18n(get_option('time_format', 'g:i a'), strtotime($next_date['event_start']));
    }
}

$location = $next_date['locations'][0] ?? ($event['locations'][0] ?? null);
$location_name = $location['name'] ?? '';

$ticketing = $event['ticketing'] ?? null;
$price = $event['ticket_price'] ?? ($ticketing['starting_price'] ?? null);

$org_slug = $args['organization'] ?? $this->api->get_organization_slug();
$ticket_url = "{$this->api->get_api_base_url()}/embed/{$org_slug}/events/{$slug}/tickets";
?>
<article class="vf-event-card">
    <?php if (!empty($image_url) && ($args['show_images'] ?? 'true') !== 'false') : ?>
        <div class="vf-card-media">
            <img class="vf-card-image" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
        </div>
    <?php endif; ?>

    <div class="vf-card-body">
        <?php if (!empty($date_formatted)) : ?>
            <div class="vf-card-meta">
                <span><?php echo esc_html($date_formatted); ?></span>
            </div>
        <?php endif; ?>

        <h3 class="vf-card-title">
            <?php echo esc_html($title); ?>
        </h3>

        <?php if (!empty($subtitle)) : ?>
            <div class="vf-card-subtitle"><?php echo esc_html($subtitle); ?></div>
        <?php endif; ?>

        <?php if (!empty($location_name)) : ?>
            <div class="vf-list-venue" style="margin-bottom: 8px;">📍 <?php echo esc_html($location_name); ?></div>
        <?php endif; ?>

        <?php if (!empty($summary)) : ?>
            <div class="vf-card-summary"><?php echo esc_html($summary); ?></div>
        <?php endif; ?>

        <?php if (!empty($event['tags']) && is_array($event['tags'])) : ?>
            <div class="vf-card-tags">
                <?php foreach (array_slice($event['tags'], 0, 3) as $tag) : ?>
                    <span class="vf-tag-badge"><?php echo esc_html($tag['name'] ?? $tag); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="vf-card-footer">
            <div class="vf-card-price">
                <?php if ($price !== null && (float)$price > 0) : ?>
                    $<?php echo esc_html(number_format((float)$price, 2)); ?>
                <?php elseif ($price !== null && (float)$price === 0.0) : ?>
                    <?php esc_html_e('Free', 'venue-family'); ?>
                <?php endif; ?>
            </div>

            <?php if (!empty($slug)) : ?>
                <a href="<?php echo esc_url($ticket_url); ?>" class="vf-btn" target="_blank" rel="noopener noreferrer">
                    <?php esc_html_e('Get Tickets', 'venue-family'); ?> →
                </a>
            <?php endif; ?>
        </div>
    </div>
</article>
