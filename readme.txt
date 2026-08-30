=== Venue Family — Theaters, Studios & Event Spaces ===
Contributors: venuefamily
Tags: events, calendar, tickets, ticketing, venue management, theater, bookings, waivers, elementor, gutenberg
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Official WordPress integration for Venue Family. Embed live calendars, event listings, ticket checkouts, dynamic forms, spaces directories, and attendance kiosks on your website.

== Description ==

Venue Family is the multi-tenant operating system for community art centers, dance collectives, and independent theaters.

This official WordPress plugin turns your website into an automated digital box office in minutes:

* **Zero-Friction Embeds:** Drop live calendar schedules, upcoming event listings, ticket checkouts, spaces directories, or intake waivers onto any page.
* **Intelligent Auto-Resizing:** Built-in `postMessage` protocol automatically adjusts iframe heights as content expands, eliminating double scrollbars.
* **Google Event SEO (Schema.org):** Injects structured `Event` JSON-LD data into `<head>` automatically for rich search results.
* **Conversion Tracking:** Automatically bridges ticket purchases and lead generation events to Google Analytics 4 (`gtag`), Google Tag Manager (`dataLayer`), and Meta Pixel (`fbq`).
* **Native Gutenberg Blocks:** 8 visual blocks for event grids, calendars, forms, checkouts, and spaces directories.
* **Dedicated Elementor Widgets:** 5 custom Elementor widgets available directly in the Elementor builder panel.
* **Full Shortcode Support:** Works seamlessly with Classic Editor, Elementor, Divi, Beaver Builder, and Bricks.

== Installation ==

1. Upload the `venue-family` plugin folder to your `/wp-content/plugins/` directory, or install directly through WordPress Plugins screen.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to **Settings → Venue Family** and enter your **Organization Slug** (e.g. `the-418-project`).
4. Click **Test Connection** to verify your setup.
5. Add Venue Family blocks, Elementor widgets, or shortcodes to your pages!

== Shortcodes ==

* `[venue_family_events]` — Native event grid/list view with SEO schema.
* `[venue_family_calendar]` — Interactive calendar schedule embed.
* `[venue_family_tickets event="slug"]` — Inline ticket checkout embed.
* `[venue_family_form slug="form-slug"]` — Dynamic intake form / waiver embed.
* `[venue_family_locations]` — Spaces & rental venue directory with specs and inquiry buttons.
* `[venue_family_widget limit="5"]` — Compact sidebar/footer upcoming events widget.
* `[venue_family_signin]` — Lobby attendance check-in kiosk.
* `[venue_family_orders]` — Customer order lookup & ticket viewer.
* `[venue_family_reviews]` — Venue & event review submission form.
* `[venue_family_volunteering]` — Volunteer shifts & crew sign-up sheet.
* `[venue_family_dashboard]` — Member portal dashboard embed.

== Gutenberg Blocks ==

* **Venue Family — Event Listings** (`venue-family/event-list`)
* **Venue Family — Interactive Calendar** (`venue-family/calendar`)
* **Venue Family — Ticket Checkout** (`venue-family/tickets`)
* **Venue Family — Dynamic Form & Waiver** (`venue-family/form`)
* **Venue Family — Spaces & Locations** (`venue-family/locations`)
* **Venue Family — Compact Events Widget** (`venue-family/widget`)
* **Venue Family — Attendee Sign-In Kiosk** (`venue-family/signin`)
* **Venue Family — Customer Orders Lookup** (`venue-family/orders`)

== Elementor Widgets ==

* **Venue Family: Event Listings**
* **Venue Family: Interactive Calendar**
* **Venue Family: Ticket Checkout**
* **Venue Family: Dynamic Form & Waiver**
* **Venue Family: Spaces & Locations**

== Frequently Asked Questions ==

= Where do I find my Organization Slug? =
Your Organization Slug is the identifier found in your Venue Family dashboard URL (e.g. `https://venuefamily.com/organizations/my-venue` has the slug `my-venue`).

= Does ticket checkout work on mobile devices? =
Yes! All Venue Family embeds and checkout flows are 100% responsive and touch-optimized for tablets, smartphones, and desktop viewports.

= Can I customize the colors to match my theme? =
Yes. You can select your Brand Accent Color in **Settings → Venue Family**, add Custom CSS in the settings page, or customize template files in your theme (`your-theme/venue-family/event-card.php`).

== Changelog ==

= 1.0.0 =
* Initial official release.
* Support for 8 Gutenberg blocks, 5 Elementor widgets, and 11 Shortcodes.
* Spaces & locations directory with rental inquiry CTAs.
* Automatic iframe resizing and modal scroll protocol.
* Google Event SEO Schema.org JSON-LD generator.
* GA4, Google Tag Manager, and Meta Pixel e-commerce conversion bridge.
