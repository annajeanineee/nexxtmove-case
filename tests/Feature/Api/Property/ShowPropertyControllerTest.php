<?php

namespace Tests\Feature\Api\Property;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowPropertyControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_a_single_property_with_full_details(): void
    {
        $property = Property::factory()->create([
            'title' => 'Mooi kantoor aan De Singel 20',
            'city' => 'Dalfsen',
        ]);

        $response = $this->getJson(route('properties.show', $property));

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'price' => ['cents', 'formatted'],
                    'address' => ['city', 'street', 'full'],
                    'status',
                    'description',
                ],
            ])
            ->assertJsonPath('data.title', 'Mooi kantoor aan De Singel 20')
            ->assertJsonPath('data.address.city', 'Dalfsen');
    }

    public function test_returns_404_when_property_does_not_exist(): void
    {
        $response = $this->getJson(route('properties.show', ['property' => 99999]));

        $response->assertNotFound();
    }
}
