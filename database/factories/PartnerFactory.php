<?php

namespace Database\Factories;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Partner>
 */
class PartnerFactory extends Factory
{
     /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Partner::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'partner_name' => $this->faker->company(),
            'partner_image' => '/files/partners/1744252228-2hRmaAKX4Ho4PWL.svg',
            'partner_type' => Partner::GUARANTOR,
            'order_no' => $this->faker->randomNumber(5),
            'created_by' => 1,
            'last_updated_by' => 1,
        ];
    }
}
