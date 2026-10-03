<?php

namespace Database\Factories;

use App\Models\VisitorLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\VisitorLog>
 */
class VisitorLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = VisitorLog::class;

    public function definition()
    {
        return [
            'user_ip' => $this->faker->ipv4,
            'user_agent' => $this->faker->userAgent,
            'browser_name' => $this->faker->randomElement(['Chrome', 'Firefox', 'Safari']),
            'device_type' => $this->faker->randomElement(['Desktop', 'Mobile', 'Tablet']),
            'platform_name' => $this->faker->randomElement(['Windows', 'Linux', 'macOS']),
            'platform_version' => $this->faker->randomDigit,
            'country_name' => $this->faker->country,
            'country_code' => $this->faker->countryCode,
            'region_name' => $this->faker->state,
            'region_code' => $this->faker->stateAbbr,
            'zip_code' => $this->faker->postcode,
            'iso_code' => $this->faker->countryISOAlpha3,
            'postal_code' => $this->faker->postcode,
            'latitude' => $this->faker->latitude,
            'longitude' => $this->faker->longitude,
            'metro_code' => $this->faker->randomNumber(3),
            'is_bot' => $this->faker->boolean(10), // 10% chance of being a bot
            'visited_url' => $this->faker->url,
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
