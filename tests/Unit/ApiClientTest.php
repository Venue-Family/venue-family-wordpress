<?php

namespace VenueFamily\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Venue_Family_API_Client;

class ApiClientTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $GLOBALS['vf_test_options'] = [];
        $GLOBALS['vf_test_transients'] = [];
    }

    public function test_options_accessors(): void
    {
        $client = new Venue_Family_API_Client([
            'organization_slug' => 'the-418-project',
            'api_base_url' => 'https://staging.venuefamily.com/',
            'api_key' => 'secret_token_123',
            'cache_ttl' => 600,
        ]);

        $this->assertSame('the-418-project', $client->get_organization_slug());
        $this->assertSame('https://staging.venuefamily.com', $client->get_api_base_url());
        $this->assertSame('secret_token_123', $client->get_api_key());
        $this->assertSame(600, $client->get_cache_ttl());
    }

    public function test_missing_organization_returns_error(): void
    {
        $client = new Venue_Family_API_Client([
            'organization_slug' => '',
        ]);

        $result = $client->get_events();
        $this->assertTrue(is_wp_error($result));
        $this->assertSame('missing_org', $result->get_error_code());
    }

    public function test_transient_cache_storage(): void
    {
        $client = new Venue_Family_API_Client([
            'organization_slug' => 'demo-venue',
            'cache_ttl' => 900,
        ]);

        // Manually seed transient
        $query_params = [
            'filter' => 'upcoming',
            'limit' => 10,
        ];
        $cache_key = 'vf_events_' . md5('demo-venue_' . serialize($query_params));
        set_transient($cache_key, ['data' => [['id' => 101, 'title' => 'Cached Concert']]], 900);

        $result = $client->get_events(['limit' => 10]);
        $this->assertIsArray($result);
        $this->assertSame('Cached Concert', $result['data'][0]['title']);
    }
}
