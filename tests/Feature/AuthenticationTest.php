<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_resident_can_register_their_household(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Aisyah Rahman',
            'block_number' => 3,
            'house_number' => '12A',
            'email' => 'aisyah@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::firstWhere('email', 'aisyah@example.com');
        $this->assertSame(UserRole::Resident, $user->role);
        $this->assertSame('Block 3 · No. 12A', $user->household_label);
    }

    public function test_registration_cannot_choose_a_staff_role(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Sneaky',
            'block_number' => 1,
            'house_number' => '1',
            'email' => 'sneaky@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'role' => 'admin',
        ]);

        $this->assertSame(UserRole::Resident, User::firstWhere('email', 'sneaky@example.com')->role);
    }

    public function test_users_can_sign_in_and_out(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))
            ->post(route('login.store'), ['email' => $user->email, 'password' => 'wrong'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_profile_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('profile.update'), ['name' => 'New Name', 'email' => $user->email, 'block_number' => 4, 'house_number' => '9'])
            ->assertSessionHasNoErrors();

        $this->assertSame('New Name', $user->fresh()->name);
        $this->assertSame(4, $user->fresh()->block_number);
    }
}
