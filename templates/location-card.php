<?php
/**
 * Venue Family — Location Card Template
 *
 * Can be overridden in theme: your-theme/venue-family/location-card.php
 *
 * @var array<string, mixed> $location
 * @var array<string, mixed> $args
 */

if (!defined('ABSPATH')) {
    exit;
}

$name = $location['name'] ?? '';
$stub = $location['stub'] ?? '';
$capacity = $location['capacity'] ?? null;
$price_per_hour = $location['price_per_hour'] ?? null;
$address = $location['address'] ?? '';
$city = $location['city'] ?? '';
$state = $location['state'] ?? '';
$image_url = $location['image_url'] ?? ($location['cover_image_url'] ?? '');
$features = $location['features'] ?? ($location['amenities'] ?? []);

$full_address = trim(implode(', ', array_filter([$address, $city, $state])));

$inquiry_form = $args['inquiry_form_slug'] ?? 'rental-inquiry';
$org_slug = $args['organization'] ?? $this->api->get_organization_slug();
$inquiry_url = "{$this->api->get_api_base_url()}/embed/{$org_slug}/forms/{$inquiry_form}?location=" . urlencode($stub);
?>
<article class="vf-location-card">
    <?php if (!empty($image_url)) : ?>
        <div class="vf-card-media">
            <img class="vf-card-image" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy">
        </div>
    <?php endif; ?>

    <div class="vf-card-body">
        <h3 class="vf-card-title"><?php echo esc_html($name); ?></h3>

        <?php if (!empty($full_address)) : ?>
            <div class="vf-location-address">📍 <?php echo esc_html($full_address); ?></div>
        <?php endif; ?>

        <div class="vf-location-specs">
            <?php if ($capacity) : ?>
                <div class="vf-spec-item">
                    <span class="vf-spec-label"><?php esc_html_e('Capacity', 'venue-family'); ?>:</span>
                    <span class="vf-spec-val"><?php echo esc_html((string) $capacity); ?> <?php esc_html_e('guests', 'venue-family'); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($price_per_hour !== null && (float)$price_per_hour > 0) : ?>
                <div class="vf-spec-item">
                    <span class="vf-spec-label"><?php esc_html_e('Rate', 'venue-family'); ?>:</span>
                    <span class="vf-spec-val">$<?php echo esc_html(number_format((float)$price_per_hour, 2)); ?> / hr</span>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($features) && is_array($features)) : ?>
            <div class="vf-card-tags">
                <?php foreach (array_slice($features, 0, 4) as $feat) : ?>
                    <span class="vf-tag-badge">✓ <?php echo esc_html(is_array($feat) ? ($feat['name'] ?? '') : $feat); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="vf-card-footer">
            <a href="<?php echo esc_url($inquiry_url); ?>" class="vf-btn" target="_blank" rel="noopener noreferrer">
                <?php esc_html_e('Inquire About Rental', 'venue-family'); ?> →
            </a>
        </div>
    </div>
</article>
