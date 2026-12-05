<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function validRegistration(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Test User',
            'email' => 'Test@Example.com',
            'password' => 'Secret123',
            'password_confirmation' => 'Secret123',
        ], $overrides);
    }

    public function test_registration_creates_user_with_default_categories(): void
    {
        $response = $this->post('/register', $this->validRegistration());

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::firstWhere('email', 'test@example.com');
        $this->assertNotNull($user, 'Email should be stored in lowercase.');
        $this->assertSame(
            count(Category::DEFAULT_INCOME) + count(Category::DEFAULT_EXPENSE),
            $user->categories()->count()
        );
    }

    public function test_password_is_hashed(): void
    {
        $this->post('/register', $this->validRegistration());

        $user = User::firstWhere('email', 'test@example.com');
        $this->assertNotSame('Secret123', $user->password);
    }

    public function test_duplicate_email_is_rejected(): void
    {
        User::factory()->create(['email' => 'test@example.com']);

        $response = $this->post('/register', $this->validRegistration());

        $response->assertSessionHasErrors('email');
        $this->assertSame(1, User::count());
    }

    public function test_weak_password_is_rejected(): void
    {
        $response = $this->post('/register', $this->validRegistration([
            'password' => 'abc',
            'password_confirmation' => 'abc',
        ]));

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_user_can_log_in_with_correct_password(): void
    {
        $user = User::factory()->create(['password' => 'Secret123']);

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'Secret123']);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create(['password' => 'Secret123']);

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'Wrong1234']);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failures(): void
    {
        $user = User::factory()->create(['password' => 'Secret123']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'Wrong1234']);
        }

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'Secret123']);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_protected_pages_redirect_guests_to_login(): void
    {
        foreach (['/dashboard', '/transactions', '/categories', '/budgets', '/reports', '/profile'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }
}