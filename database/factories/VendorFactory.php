<?php

namespace Database\Factories;

use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

class VendorFactory extends Factory
{
    protected $model = Vendor::class;

    public function definition(): array
    {
        $name = $this->faker->company();
        return [
            'name' => $name,
            'vendor_code' => 'VDR-' . $this->faker->unique()->numberBetween(1000, 9999),
            'slug' => \Illuminate\Support\Str::slug($name),
            'tax_id' => $this->faker->regexify('[0-9]{15}'),
            'contact_name' => $this->faker->name(),
            'contact_email' => $this->faker->companyEmail(),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'website' => $this->faker->url(),
            'payment_term_id' => null,
            'is_recurring' => $this->faker->boolean(30),
            'status' => $this->faker->randomElement(['Registered', 'Draft']),
        ];
    }
}
