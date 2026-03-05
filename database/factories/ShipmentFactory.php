<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shipment>
 */
class ShipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tracking_number' => 'TRK'.rand(10000,99999),

            'sender_name' => fake()->name(),

            'sender_address' => fake()->address(),

            'receiver_name' => fake()->name(),

            'receiver_address' => fake()->address(),

            'destination_city' => fake()->city(),

            'status' => fake()->randomElement([
                'Pending',
                'In Transit',
                'Delivered'
            ])
        ];
    }
}
