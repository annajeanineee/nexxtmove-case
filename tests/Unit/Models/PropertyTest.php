<?php

namespace Tests\Unit\Models;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyTest extends TestCase
{
    use RefreshDatabase;

    public function test_formats_price_correctly_in_euro_format(): void
    {
        $property = Property::factory()->make(['price_cents' => 25000000]);

        $this->assertEquals('€ 250.000,00', $property->formatted_price);
    }

    public function test_generates_full_address_with_all_fields(): void
    {
        $property = Property::factory()->make([
            'street' => 'De Singel',
            'house_number' => 20,
            'house_number_addition' => null,
            'postal_code' => '7722RR',
            'city' => 'Dalfsen',
        ]);

        $this->assertEquals('De Singel 20, 7722RR, Dalfsen', $property->full_address);
    }

    public function test_filters_by_city_using_scope(): void
    {
        Property::factory()->create(['city' => 'Amsterdam']);
        Property::factory()->create(['city' => 'Rotterdam']);

        $results = Property::city('Amsterdam')->get();

        $this->assertCount(1, $results);
        $this->assertEquals('Amsterdam', $results->first()->city);
    }
}
