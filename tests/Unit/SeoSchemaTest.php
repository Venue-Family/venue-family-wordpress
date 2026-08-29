<?php

namespace VenueFamily\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Venue_Family_API_Client;
use Venue_Family_SEO;

class SeoSchemaTest extends TestCase
{
    private Venue_Family_API_Client $api;
    private Venue_Family_SEO $seo;

    protected function setUp(): void
    {
        parent::setUp();
        $this->api = new Venue_Family_API_Client(['organization_slug' => 'the-418-project']);
        $this->seo = new Venue_Family_SEO($this->api);
    }

    public function test_schema_generation_conforms_to_schema_org(): void
    {
        $event = [
            'id' => 42,
            'name' => 'Community Ecstatic Dance',
            'description' => 'A wonderful mindful movement session in Santa Cruz.',
            'ticket_price' => '15.00',
            'slug' => 'community-ecstatic-dance',
            'image_url' => 'https://venuefamily.com/media/dance.jpg',
            'locations' => [
                [
                    'name' => 'Main Theater',
                    'address' => '418 Front St',
                    'city' => 'Santa Cruz',
                    'state' => 'CA',
                    'zip' => '95060',
                ]
            ],
            'next_date' => [
                'date' => '2026-09-04',
                'event_start' => '19:00:00',
                'event_end' => '21:30:00',
                'locations' => [
                    [
                        'name' => 'Main Theater',
                        'address' => '418 Front St',
                        'city' => 'Santa Cruz',
                        'state' => 'CA',
                        'zip' => '95060',
                    ]
                ]
            ],
            'performers' => [
                ['name' => 'DJ Solstice']
            ],
        ];

        $schema = $this->seo->generate_event_schema($event);

        $this->assertNotNull($schema);
        $this->assertSame('https://schema.org', $schema['@context']);
        $this->assertSame('Event', $schema['@type']);
        $this->assertSame('Community Ecstatic Dance', $schema['name']);
        $this->assertStringContainsString('2026-09-04', $schema['startDate']);
        $this->assertStringContainsString('2026-09-04', $schema['endDate']);
        $this->assertSame('Place', $schema['location']['@type']);
        $this->assertSame('Main Theater', $schema['location']['name']);
        $this->assertSame('Santa Cruz', $schema['location']['address']['addressLocality']);
        $this->assertSame('Offer', $schema['offers']['@type']);
        $this->assertSame('15.00', $schema['offers']['price']);
        $this->assertSame('USD', $schema['offers']['priceCurrency']);
        $this->assertSame('PerformingGroup', $schema['performer']['@type']);
        $this->assertSame('DJ Solstice', $schema['performer']['name']);
    }

    public function test_empty_event_returns_null_schema(): void
    {
        $schema = $this->seo->generate_event_schema([]);
        $this->assertNull($schema);
    }
}
