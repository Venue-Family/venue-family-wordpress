<?php
/**
 * Venue Family — Single Event Showcase Template
 *
 * Can be overridden in theme: your-theme/venue-family/event-single.php
 *
 * @var array<string, mixed> $event
 * @var array<string, mixed> $args
 */

if (!defined('ABSPATH')) {
    exit;
}

$title = $event['name'] ?? ($event['title'] ?? '');
$subtitle = $event['subtitle'] ?? '';
$description = $event['description'] ?? '';
$image_url = $event['image_url'] ?? ($event['cover_image_url'] ?? '');
$slug = $event['slug'] ?? '';
$org_slug = $args['organization'] ?? $this->api->get_organization_slug();
$ticket_url = "{$this->api->get_api_base_url()}/embed/{$org_slug}/events/{$slug}/tickets";
?>
<div class="vf-single-event">
    <?php if (!empty($image_url)) : ?>
        <div class="vf-single-hero" style="margin-bottom: 24px;">
            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" style="width:100%; border-radius: var(--vf-radius); max-height: 480px; object-fit: cover;">
        </div>
    <?php endif; ?>

    <h1 class="vf-single-title" style="margin-bottom: 8px;"><?php echo esc_html($title); ?></h1>

    <?php if (!empty($subtitle)) : ?>
        <p class="vf-single-subtitle" style="font-size: 18px; color: var(--vf-text-secondary); margin-bottom: 20px;"><?php echo esc_html($subtitle); ?></p>
    <?php endif; ?>

    <?php if (!empty($description)) : ?>
        <div class="vf-single-description" style="line-height: 1.7; margin-bottom: 30px;">
            <?php echo wpautop(wp_kses_post($description)); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($slug)) : ?>
        <div class="vf-single-cta" style="margin: 30px 0;">
            <a href="<?php echo esc_url($ticket_url); ?>" class="vf-btn" style="padding: 12px 24px; font-size: 16px;" target="_blank" rel="noopener noreferrer">
                <?php esc_html_e('Select Tickets & Register', 'venue-family'); ?> →
            </a>
        </div>
    <?php endif; ?>
</div>
