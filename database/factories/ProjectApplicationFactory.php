<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Project;
use App\Models\ProjectApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProjectApplication>
 */
class ProjectApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => function (): int {
                $creator = User::factory()->create();

                return Project::create([
                    'project_code' => fake()->unique()->uuid(),
                    'project_name' => fake()->sentence(3),
                    'contract_value' => 0,
                    'status' => 'draft',
                    'progress_percentage' => 0,
                    'created_by' => $creator->id,
                ])->id;
            },
            'company_id' => fn (): int => Company::create([
                'company_code' => fake()->unique()->uuid(),
                'company_name' => fake()->company(),
                'email' => fake()->unique()->safeEmail(),
                'status' => 'active',
            ])->id,
            'submitted_by' => null,
            'proposal_path' => 'test-proposals/'.fake()->uuid().'.pdf',
        ];
    }
}
