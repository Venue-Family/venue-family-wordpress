<?php

namespace VenueFamily\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Venue_Family_Analytics;

class AnalyticsTest extends TestCase
{
    public function test_analytics_flags_respected(): void
    {
        $analytics = new Venue_Family_Analytics([
            'enable_ga4_tracking' => true,
            'enable_gtm_tracking' => true,
            'enable_meta_pixel' => false,
        ]);

        $this->assertTrue($analytics->is_ga4_enabled());
        $this->assertTrue($analytics->is_gtm_enabled());
        $this->assertFalse($analytics->is_meta_pixel_enabled());

        $client_config = $analytics->get_client_config();
        $this->assertSame([
            'ga4' => true,
            'gtm' => true,
            'meta' => false,
        ], $client_config);
    }
}
