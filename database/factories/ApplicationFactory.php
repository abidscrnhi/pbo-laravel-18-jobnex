<?php
namespace Database\Factories;
use App\Models\{User,JobVacancy};
use Illuminate\Database\Eloquent\Factories\Factory;
class ApplicationFactory extends Factory {
    public function definition(): array {
        return ['user_id'=>User::factory(),'job_vacancy_id'=>JobVacancy::factory(),
            'cover_letter'=>fake()->paragraph(),'status'=>'applied','applied_at'=>now()];
    }
}
