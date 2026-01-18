<?php

namespace Database\Factories;

use App\Enums\PropertyStatus;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    protected $model = Property::class;

    public function definition(): array
    {
        $streets = ['Kalverstraat', 'Damrak', 'Leidsestraat', 'Nieuwendijk', 'Overtoom'];
        $cities = ['Amsterdam', 'Utrecht', 'Rotterdam', 'Den Haag', 'Eindhoven', 'Enschede', 'Almelo'];

        $street = $this->faker->randomElement($streets);
        $houseNumber = $this->faker->numberBetween(1, 250);
        $houseNumberAddition = $this->faker->optional(0.2)->randomElement(['A', 'B', 'bis']);
        $city = $this->faker->randomElement($cities);

        return [
            'title' => "Woning aan {$street} in {$city}",
            'price_cents' => $this->faker->numberBetween(175_000, 850_000) * 100,
            'status' => $this->faker->randomElement(PropertyStatus::values()),
            'description' => $this->faker->text(200),
            'street' => $street,
            'house_number' => $houseNumber,
            'house_number_addition' => $houseNumberAddition,
            'postal_code' => $this->faker->numerify('####').$this->faker->lexify('??'),
            'city' => $city,
        ];
    }
}
