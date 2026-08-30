<?php

namespace VenueFamily\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Venue_Family_API_Client;
use Venue_Family_SEO;
use Venue_Family_Shortcodes;

class ShortcodesTest extends TestCase
{
    private Venue_Family_API_Client $api;
    private Venue_Family_SEO $seo;
    private Venue_Family_Shortcodes $shortcodes;

    protected function setUp(): void
    {
        parent::setUp();
        $GLOBALS['vf_test_options'] = [];
        $GLOBALS['vf_test_transients'] = [];
        $this->api = new Venue_Family_API_Client(['organization_slug' => 'the-418-project']);
        $this->seo = new Venue_Family_SEO($this->api);
        $this->shortcodes = new Venue_Family_Shortcodes($this->api, $this->seo);
    }

    public function test_calendar_shortcode_renders_iframe(): void
    {
        $output = $this->shortcodes->render_calendar(['height' => 800]);

        $this->assertStringContainsString('<iframe', $output);
        $this->assertStringContainsString('https://venuefamily.com/embed/the-418-project/events', $output);
        $this->assertStringContainsString('min-height: 800px', $output);
        $this->assertStringContainsString('allow="clipboard-write"', $output);
    }

    public function test_tickets_shortcode_requires_event_slug(): void
    {
        $output = $this->shortcodes->render_tickets([]);
        $this->assertStringContainsString('Error: Please specify an event slug', $output);
    }

    public function test_tickets_shortcode_renders_iframe_with_slug(): void
    {
        $output = $this->shortcodes->render_tickets(['event' => 'friday-dance']);
        $this->assertStringContainsString('<iframe', $output);
        $this->assertStringContainsString('/embed/the-418-project/events/friday-dance/tickets', $output);
    }

    public function test_form_shortcode_renders_iframe_with_slug(): void
    {
        $output = $this->shortcodes->render_form(['slug' => 'liability-waiver']);
        $this->assertStringContainsString('<iframe', $output);
        $this->assertStringContainsString('/embed/the-418-project/forms/liability-waiver', $output);
    }

    public function test_signin_shortcode_renders_iframe(): void
    {
        $output = $this->shortcodes->render_signin();
        $this->assertStringContainsString('<iframe', $output);
        $this->assertStringContainsString('/embed/the-418-project/sign-in', $output);
    }

    public function test_orders_shortcode_renders_iframe(): void
    {
        $output = $this->shortcodes->render_orders();
        $this->assertStringContainsString('<iframe', $output);
        $this->assertStringContainsString('/embed/the-418-project/orders', $output);
    }

    public function test_reviews_shortcode_renders_iframe(): void
    {
        $output = $this->shortcodes->render_reviews();
        $this->assertStringContainsString('<iframe', $output);
        $this->assertStringContainsString('/embed/reviews', $output);
    }

    public function test_volunteering_shortcode_renders_iframe(): void
    {
        $output = $this->shortcodes->render_volunteering();
        $this->assertStringContainsString('<iframe', $output);
        $this->assertStringContainsString('/embed/the-418-project/volunteering', $output);
    }

    public function test_dashboard_shortcode_renders_iframe(): void
    {
        $output = $this->shortcodes->render_dashboard();
        $this->assertStringContainsString('<iframe', $output);
        $this->assertStringContainsString('/embed/the-418-project/dashboard', $output);
    }
}
