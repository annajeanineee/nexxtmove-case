<?php

namespace Tests\Feature\Api\Property;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListPropertiesControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_paginated_list_of_properties(): void
    {
        Property::factory()->count(5)->create();

        $response = $this->getJson(route('properties.index'));

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'price' => ['cents', 'formatted'],
                        'address' => ['city', 'street', 'full'],
                        'status',
                    ],
                ],
                'links',
                'meta' => [
                    'current_page',
                    'last_page',
                    'total',
                ],
            ]);
    }

    public function test_filters_properties_by_city(): void
    {
        Property::factory()->create(['city' => 'Amsterdam']);
        Property::factory()->create(['city' => 'Rotterdam']);

        $response = $this->getJson(route('properties.index', ['city' => 'Amsterdam']));

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.address.city', 'Amsterdam');
    }
}
