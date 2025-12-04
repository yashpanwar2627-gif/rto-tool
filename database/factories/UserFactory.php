<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('Password1'),
            'remember_token' => Str::random(10),
            'role' => User::ROLE_CUSTOMER,
            'status' => User::STATUS_ACTIVE,
            'phone' => fake()->numerify('##########'),
            'address' => fake()->address(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
            'status' => User::STATUS_PENDING,
        ]);
    }

    /**
     * Set the user role.
     */
    public function role(string $role): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => $role,
        ]);
    }

    /**
     * Create a super admin user.
     */
    public function superAdmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_SUPER_ADMIN,
        ]);
    }

    /**
     * Create a state admin user.
     */
    public function adminState(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_ADMIN_STATE,
        ]);
    }

    /**
     * Create a district admin user.
     */
    public function adminDistrict(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_ADMIN_DISTRICT,
        ]);
    }

    /**
     * Create a document processor user.
     */
    public function documentProcessor(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_DOCUMENT_PROCESSOR,
        ]);
    }

    /**
     * Create a billing manager user.
     */
    public function billingManager(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_BILLING_MANAGER,
        ]);
    }

    /**
     * Create an accessories manager user.
     */
    public function accessoriesManager(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_ACCESSORIES_MANAGER,
        ]);
    }

    /**
     * Create a customer user.
     */
    public function customer(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_CUSTOMER,
        ]);
    }

    /**
     * Set the user status.
     */
    public function status(string $status): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => $status,
        ]);
    }

    /**
     * Create a suspended user.
     */
    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => User::STATUS_SUSPENDED,
        ]);
    }

    /**
     * Create an inactive user.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => User::STATUS_INACTIVE,
        ]);
    }
}
