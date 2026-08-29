<?php
/**
 * Venue Family — Event List Template
 *
 * Can be overridden in theme: your-theme/venue-family/event-list.php
 *
 * @var array<int, array<string, mixed>> $events
 * @var array<string, mixed> $args
 */

if (!defined('ABSPATH')) {
    exit;
}

$org_slug = $args['organization'] ?? $this->api->get_organization_slug();
?>
<div class="vf-events-list">
    <?php foreach ($events as $event) : ?>
        <?php
        $title = $event['name'] ?? ($event['title'] ?? '');
        $slug = $event['slug'] ?? '';
        $next_date = $event['next_date'] ?? ($event['upcoming_dates'][0] ?? null);
        
        $month = 'TBD';
        $day = '--';
        $time_str = '';
        if (!empty($next_date['date'])) {
            $ts = strtotime($next_date['date']);
            $month = date_i18n('M', $ts);
            $day = date_i18n('j', $ts);
            if (!empty($next_date['event_start'])) {
                $time_str = date_i18n(get_option('time_format', 'g:i a'), strtotime($next_date['event_start']));
            }
        }

        $location = $next_date['locations'][0] ?? ($event['locations'][0] ?? null);
        $location_name = $location['name'] ?? '';

        $ticket_url = "{$this->api->get_api_base_url()}/embed/{$org_slug}/events/{$slug}/tickets";
        ?>
        <div class="vf-list-row">
            <div class="vf-list-date">
                <span class="vf-date-month"><?php echo esc_html($month); ?></span>
                <span class="vf-date-day"><?php echo esc_html($day); ?></span>
            </div>

            <div class="vf-list-info">
                <h4 class="vf-list-title">
                    <?php echo esc_html($title); ?>
                </h4>
                <?php if (!empty($time_str) || !empty($location_name)) : ?>
                    <div class="vf-list-venue">
                        <?php if (!empty($time_str)) : ?>
                            <span>⏰ <?php echo esc_html($time_str); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($time_str) && !empty($location_name)) : ?> · <?php endif; ?>
                        <?php if (!empty($location_name)) : ?>
                            <span>📍 <?php echo esc_html($location_name); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="vf-list-actions">
                <?php if (!empty($slug)) : ?>
                    <a href="<?php echo esc_url($ticket_url); ?>" class="vf-btn" target="_blank" rel="noopener noreferrer">
                        <?php esc_html_e('Tickets', 'venue-family'); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
