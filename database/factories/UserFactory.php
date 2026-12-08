<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name'      => fake()->name(),
            'email'     => fake()->unique()->safeEmail(),
            'password'  => 'Password123',          // يُجزَّأ عبر cast "hashed"
            'role_id'   => fn () => $this->roleId(Role::CHECKIN),
            'is_active' => true,
        ];
    }

    public function withRole(string $roleName): static
    {
        return $this->state(fn () => ['role_id' => $this->roleId($roleName)]);
    }

    public function admin(): static
    {
        return $this->withRole(Role::ADMIN);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }

    private function roleId(string $name): int
    {
        return Role::firstOrCreate(['name' => $name], ['display_name' => Role::LABELS[$name]])->id;
    }
}
