<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_profile_and_email_is_lowercased(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profile', [
            'name' => 'New Name',
            'email' => 'NEW@Example.com',
            'currency' => 'INR',
        ])->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('New Name', $user->name);
        $this->assertSame('new@example.com', $user->email);
    }

    public function test_email_must_be_unique_but_own_email_is_allowed(): void
    {
        $user = User::factory()->create(['email' => 'me@example.com']);
        User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs($user)->put('/profile', [
            'name' => 'Me', 'email' => 'taken@example.com', 'currency' => 'INR',
        ])->assertSessionHasErrors('email');

        $this->actingAs($user)->put('/profile', [
            'name' => 'Me', 'email' => 'me@example.com', 'currency' => 'INR',
        ])->assertSessionHasNoErrors();
    }

    public function test_unsupported_currency_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profile', [
            'name' => 'Me', 'email' => $user->email, 'currency' => 'XYZ',
        ])->assertSessionHasErrors('currency');
    }

    public function test_password_change_requires_correct_current_password(): void
    {
        $user = User::factory()->create(['password' => 'OldSecret1']);

        $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'WrongPass1',
            'password' => 'NewSecret2',
            'password_confirmation' => 'NewSecret2',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('OldSecret1', $user->fresh()->password));
    }

    public function test_password_can_be_changed(): void
    {
        $user = User::factory()->create(['password' => 'OldSecret1']);

        $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'OldSecret1',
            'password' => 'NewSecret2',
            'password_confirmation' => 'NewSecret2',
        ])->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check('NewSecret2', $user->fresh()->password));
    }

    public function test_reset_link_is_sent_and_response_does_not_reveal_unknown_emails(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'known@example.com']);

        $known = $this->post('/forgot-password', ['email' => 'known@example.com']);
        $unknown = $this->post('/forgot-password', ['email' => 'nobody@example.com']);

        Notification::assertSentTo($user, ResetPassword::class);
        Notification::assertCount(1);
        $this->assertSame(session('status'), 'If that email is registered, a reset link has been sent.');
        $known->assertSessionHas('status');
        $unknown->assertSessionHas('status');
    }

    public function test_password_can_be_reset_once_with_a_valid_token(): void
    {
        $user = User::factory()->create(['email' => 'known@example.com']);
        $token = Password::createToken($user);

        $payload = [
            'token' => $token,
            'email' => 'known@example.com',
            'password' => 'BrandNew123',
            'password_confirmation' => 'BrandNew123',
        ];

        $this->post('/reset-password', $payload)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('BrandNew123', $user->fresh()->password));

        $this->post('/reset-password', $payload)->assertSessionHasErrors('email');
    }
}