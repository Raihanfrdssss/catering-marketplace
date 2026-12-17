<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_request_a_reset_link(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_valid_token_resets_password_and_cannot_be_reused(): void
    {
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);
        $data = ['token' => $token, 'email' => $user->email, 'password' => 'new-password123', 'password_confirmation' => 'new-password123'];
        $this->post('/reset-password', $data)->assertRedirect('/login');
        $this->assertTrue(Hash::check('new-password123', $user->fresh()->password));
        $this->post('/reset-password', $data)->assertSessionHasErrors('email');
    }

    public function test_invalid_token_does_not_change_password(): void
    {
        $user = User::factory()->create(['password' => 'old-password123']);
        $this->post('/reset-password', ['token' => 'invalid', 'email' => $user->email, 'password' => 'new-password123', 'password_confirmation' => 'new-password123'])->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('old-password123', $user->fresh()->password));
    }
}
