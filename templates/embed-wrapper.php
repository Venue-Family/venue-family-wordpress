<?php
/**
 * Venue Family — Standardized Embed Iframe Wrapper Template
 *
 * Can be overridden in theme: your-theme/venue-family/embed-wrapper.php
 *
 * @var string $iframe_id
 * @var string $url
 * @var int $height
 * @var string $title
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="vf-embed-container">
    <iframe
        id="<?php echo esc_attr($iframe_id); ?>"
        class="vf-embed-frame"
        src="<?php echo esc_url($url); ?>"
        style="width: 100%; min-height: <?php echo esc_attr((string) $height); ?>px; border: none; overflow: hidden;"
        allow="clipboard-write"
        loading="lazy"
        title="<?php echo esc_attr($title); ?>"
    ></iframe>
</div>
