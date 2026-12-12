<?php
namespace Database\Factories;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
class JobVacancyFactory extends Factory {
    public function definition(): array {
        return ['company_id'=>Company::factory(),'title'=>fake()->jobTitle(),'description'=>fake()->paragraph(3),
            'requirements'=>fake()->paragraph(2),'location'=>fake()->city(),'job_type'=>'Full-time',
            'salary_min'=>3000000,'salary_max'=>8000000,'deadline'=>now()->addDays(30),'status'=>'open','quota'=>1];
    }
}
