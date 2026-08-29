=== Venue Family — Theaters, Studios & Event Spaces ===
Contributors: venuefamily
Tags: events, calendar, tickets, ticketing, venue management, theater, bookings, waivers
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Official WordPress integration for Venue Family. Embed live calendars, event listings, ticket checkouts, dynamic forms, and attendance kiosks on your website.

== Description ==

Venue Family is the multi-tenant operating system for community art centers, dance collectives, and independent theaters.

This official WordPress plugin turns your website into an automated digital box office in minutes:

* **Zero-Friction Embeds:** Drop live calendar schedules, upcoming event listings, ticket checkouts, or intake waivers onto any page.
* **Intelligent Auto-Resizing:** Built-in `postMessage` protocol automatically adjusts iframe heights as content expands, eliminating double scrollbars.
* **Google Event SEO (Schema.org):** Injects structured `Event` JSON-LD data into `<head>` automatically for rich search results.
* **Conversion Tracking:** Automatically bridges ticket purchases and lead generation events to Google Analytics 4 (`gtag`), Google Tag Manager (`dataLayer`), and Meta Pixel (`fbq`).
* **Native Gutenberg Blocks:** Visual controls for event grids, calendars, forms, and checkouts.
* **Full Shortcode Support:** Works seamlessly with Classic Editor, Elementor, Divi, and Beaver Builder.

== Installation ==

1. Upload the `venue-family` plugin folder to your `/wp-content/plugins/` directory, or install directly through WordPress Plugins screen.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to **Settings → Venue Family** and enter your **Organization Slug** (e.g. `the-418-project`).
4. Click **Test Connection** to verify your setup.
5. Add Venue Family blocks or shortcodes to your pages!

== Shortcodes ==

* `[venue_family_events]` — Native event grid/list view with SEO schema.
* `[venue_family_calendar]` — Interactive calendar schedule embed.
* `[venue_family_tickets event="slug"]` — Inline ticket checkout embed.
* `[venue_family_form slug="form-slug"]` — Dynamic intake form / waiver embed.
* `[venue_family_widget limit="5"]` — Compact sidebar/footer upcoming events widget.
* `[venue_family_signin]` — Lobby attendance check-in kiosk.
* `[venue_family_orders]` — Customer order lookup & ticket viewer.

== Frequently Asked Questions ==

= Where do I find my Organization Slug? =
Your Organization Slug is the identifier found in your Venue Family dashboard URL (e.g. `https://venuefamily.com/organizations/my-venue` has the slug `my-venue`).

= Does ticket checkout work on mobile devices? =
Yes! All Venue Family embeds and checkout flows are 100% responsive and touch-optimized for tablets, smartphones, and desktop viewports.

= Can I customize the colors to match my theme? =
Yes. You can select your Brand Accent Color in **Settings → Venue Family**, or customize template files in your theme (`your-theme/venue-family/event-card.php`).

== Changelog ==

= 1.0.0 =
* Initial official release.
* Support for Gutenberg blocks and Shortcodes.
* Automatic iframe resizing and modal scroll protocol.
* Google Event SEO Schema.org JSON-LD generator.
* GA4, Google Tag Manager, and Meta Pixel e-commerce conversion bridge.
