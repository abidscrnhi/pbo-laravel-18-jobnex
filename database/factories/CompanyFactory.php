<?php
namespace Database\Factories;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
class CompanyFactory extends Factory {
    public function definition(): array {
        return ['user_id'=>User::factory()->hrd(),'name'=>fake()->company(),'description'=>fake()->paragraph(),
            'industry'=>'Teknologi Informasi','location'=>fake()->city(),'email'=>fake()->companyEmail(),'phone'=>fake()->phoneNumber()];
    }
}
