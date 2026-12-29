<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * The sign in, sign up and account flows this application actually ships.
 * (The stock Breeze tests asserted routes the project replaced.)
 */
class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_the_login_screen_renders(): void
    {
        $this->get('/login')->assertStatus(200)->assertSee('Sign in', false);
    }

    public function test_a_user_can_sign_in_and_sign_out(): void
    {
        $user = User::where('rule_id', 2)->first();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Aa@11111',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_a_wrong_password_is_rejected(): void
    {
        $user = User::where('rule_id', 2)->first();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'not-the-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_a_new_reader_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'New Reader',
            'email' => 'new.reader@example.com',
            'phone' => '01000000001',
            'password' => 'Aa@11111',
            'password_confirmation' => 'Aa@11111',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'new.reader@example.com', 'rule_id' => 1]);
    }

    public function test_a_reader_can_update_their_profile(): void
    {
        $user = User::where('rule_id', 1)->first();

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => 'Renamed Reader',
                'email' => $user->email,
                'phone' => $user->phone ?: '01000000002',
            ])
            ->assertRedirect();

        $this->assertSame('Renamed Reader', $user->fresh()->name);
    }

    public function test_a_user_can_change_their_password(): void
    {
        $user = User::where('rule_id', 1)->first();
        $user->update(['password' => Hash::make('Current@123')]);

        $this->actingAs($user)
            ->put('/password', [
                'current_password' => 'Current@123',
                'password' => 'NewPass@123',
                'password_confirmation' => 'NewPass@123',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('NewPass@123', $user->fresh()->password));
    }
}
