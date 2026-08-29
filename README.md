# Venue Family WordPress Plugin

Official WordPress integration for Venue Family.

---

## Features

- **Gutenberg Blocks**: 5 native block types (`event-list`, `calendar`, `tickets`, `form`, `widget`).
- **Shortcodes**: 7 full shortcodes for all page builders (Elementor, Divi, Classic Editor).
- **Auto-Resizing & Scroll**: Zero-dependency `window.postMessage` bridge for dynamic height adjustments and in-embed modal scrolling.
- **Conversion Tracking**: Automated integration with Google Analytics 4 (`gtag`), Google Tag Manager (`dataLayer`), and Meta Pixel (`fbq`).
- **Google Event SEO**: Automatically injects Schema.org JSON-LD structured data into `<head>`.
- **Transients Caching**: Intelligent 15-minute cached responses with admin "Clear Cache" button.
- **Theme Overrides**: Customizable template architecture in `your-theme/venue-family/`.

---

## Directory Structure

```
packages/venue-family-wordpress/
├── venue-family.php                  # Main plugin header & lifecycle hooks
├── readme.txt                        # WordPress.org standard metadata
├── README.md                         # Developer documentation
├── composer.json                     # PHP dependencies & test runner
├── package.json                      # npm scripts & test tools
├── .wp-env.json                      # wp-env Docker test environment
├── includes/
│   ├── class-vf-admin.php            # Settings page & AJAX actions
│   ├── class-vf-api-client.php       # HTTP client with transient caching
│   ├── class-vf-seo.php              # Schema.org JSON-LD generator
│   ├── class-vf-analytics.php        # Conversion tracking bridge
│   ├── class-vf-shortcodes.php       # Shortcode handlers & template loader
│   ├── class-vf-blocks.php           # Gutenberg block registrations
│   └── class-vf-widget.php           # Classic WordPress widget
├── assets/
│   ├── js/
│   │   ├── embed-resizer.js          # postMessage event listener
│   │   ├── admin.js                  # Settings page scripts
│   │   └── blocks.js                 # Gutenberg blocks definition
│   └── css/
│       ├── admin.css                 # Admin styles
│       └── venue-family-public.css   # Responsive public cards & grids
├── templates/
│   ├── event-grid.php
│   ├── event-list.php
│   ├── event-card.php
│   ├── event-single.php
│   └── embed-wrapper.php
└── tests/
    ├── phpunit.xml
    ├── bootstrap.php
    ├── Unit/                         # Isolated PHPUnit tests
    └── E2E/                          # Playwright browser tests
```

---

## Testing & Quality Assurance

### 1. Isolated Unit Tests (PHPUnit)
```bash
cd packages/venue-family-wordpress
composer install
composer test
```

### 2. Live WordPress Docker Test Environment (`wp-env`)
```bash
cd packages/venue-family-wordpress
npm install
npx wp-env start
```
This boots a live WordPress instance at `http://localhost:8888` with the plugin pre-activated (credentials: `admin` / `password`).

### 3. Playwright E2E Browser & Iframe Tests
```bash
cd packages/venue-family-wordpress
npx playwright test
```

---

## Packaging for Release

To generate a clean `.zip` archive for distribution or WordPress.org submission:

```bash
zip -r venue-family.zip . -x "node_modules/*" "vendor/*" "tests/*" ".git*" ".wp-env.json" "package*.json" "composer*.json" "phpunit.xml"
```
