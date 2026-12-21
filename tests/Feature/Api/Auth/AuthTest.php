<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

describe('register', function () {
    it('creates the user with a USD profile and returns 201 with an encrypted token cookie', function () {
        $response = $this->postJson('/api/v1/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.email', 'jane@example.com')
            ->assertJsonPath('user.profile.default_currency', 'USD')
            ->assertJsonMissingPath('user.password')
            ->assertCookie('mywallet_token', $response->json('token'), encrypted: false);

        $user = User::where('email', 'jane@example.com')->sole();
        expect($user->name)->toBe('Jane Doe')
            ->and(Hash::check('secret-password', $user->password))->toBeTrue()
            ->and($user->tokens()->count())->toBe(1);
        $this->assertDatabaseHas('user_profiles', ['user_id' => $user->id, 'default_currency' => 'USD']);
    });

    it('returns a token that authenticates later requests', function () {
        $token = $this->postJson('/api/v1/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])->json('token');

        $this->withToken(Crypt::decryptString($token))
            ->getJson('/api/v1/check-token')
            ->assertOk()
            ->assertExactJson(['token' => true]);
    });

    it('returns 422 with required messages for an empty payload', function () {
        $this->postJson('/api/v1/register', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name' => 'The name field is required.',
                'email' => 'The email field is required.',
                'password' => 'The password field is required.',
            ]);

        $this->assertDatabaseCount('users', 0);
    });

    it('returns 422 when the email is already registered', function () {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->postJson('/api/v1/register', [
            'name' => 'Jane Doe',
            'email' => 'taken@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email' => 'The email has already been taken.']);

        $this->assertDatabaseCount('users', 1);
    });

    it('returns 422 when the password confirmation does not match', function () {
        $this->postJson('/api/v1/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'different-password',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['password' => 'The password field confirmation does not match.']);

        $this->assertDatabaseCount('users', 0);
    });

    it('returns 422 when the password is shorter than 8 characters', function () {
        $this->postJson('/api/v1/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'short',
            'password_confirmation' => 'short',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['password' => 'The password field must be at least 8 characters.']);

        $this->assertDatabaseCount('users', 0);
    });

    it('returns 422 when the name is shorter than 3 characters', function () {
        $this->postJson('/api/v1/register', [
            'name' => 'Jo',
            'email' => 'jane@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name' => 'The name field must be at least 3 characters.']);

        $this->assertDatabaseCount('users', 0);
    });

    it('does not let the client make itself an admin', function () {
        $this->postJson('/api/v1/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'is_admin' => true,
        ])->assertCreated();

        expect((bool) User::where('email', 'jane@example.com')->sole()->is_admin)->toBeFalse();
    });
});

describe('login', function () {
    it('returns 201 with the user, an encrypted token and the token cookie for valid credentials', function () {
        $user = User::factory()->create(['email' => 'jane@example.com']);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'jane@example.com',
            'password' => 'password',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonMissingPath('user.password')
            ->assertCookie('mywallet_token', $response->json('token'), encrypted: false);

        $plainToken = Crypt::decryptString($response->json('token'));
        expect($user->tokens()->sole()->id)->toBe((int) explode('|', $plainToken)[0]);
    });

    it('returns 401 and issues no token for a wrong password', function () {
        $user = User::factory()->create(['email' => 'jane@example.com']);

        $this->postJson('/api/v1/login', [
            'email' => 'jane@example.com',
            'password' => 'wrong-password',
        ])
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'The provided credentials do not match our records'])
            ->assertCookieMissing('mywallet_token');

        expect($user->tokens()->count())->toBe(0);
    });

    it('returns 401 for an email that is not registered', function () {
        $this->postJson('/api/v1/login', [
            'email' => 'nobody@example.com',
            'password' => 'password',
        ])
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'The provided credentials do not match our records']);
    });

    it('returns 422 with required messages for an empty payload', function () {
        $this->postJson('/api/v1/login', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'email' => 'The email field is required.',
                'password' => 'The password field is required.',
            ]);
    });

    it('returns 422 for an invalid email address', function () {
        $this->postJson('/api/v1/login', [
            'email' => 'not-an-email',
            'password' => 'password',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email' => 'The email field must be a valid email address.']);
    });

    it('returns 429 after 5 attempts per minute for the same email', function () {
        User::factory()->create(['email' => 'jane@example.com']);

        foreach (range(1, 5) as $attempt) {
            $this->postJson('/api/v1/login', [
                'email' => 'jane@example.com',
                'password' => 'wrong-password',
            ])->assertUnauthorized();
        }

        $this->postJson('/api/v1/login', [
            'email' => 'jane@example.com',
            'password' => 'password',
        ])->assertTooManyRequests();
    });
});

describe('authenticated access', function () {
    it('returns 401 from check-token without a token', function () {
        $this->getJson('/api/v1/check-token')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthenticated.');
    });

    it('returns 401 from check-token with an invalid bearer token', function () {
        $this->withToken('1|not-a-real-token')
            ->getJson('/api/v1/check-token')
            ->assertUnauthorized();
    });

    it('authenticates with the encrypted token cookie set at login', function () {
        User::factory()->create(['email' => 'jane@example.com']);
        $encryptedToken = $this->postJson('/api/v1/login', [
            'email' => 'jane@example.com',
            'password' => 'password',
        ])->json('token');

        $this->withCredentials()
            ->withUnencryptedCookie('mywallet_token', $encryptedToken)
            ->getJson('/api/v1/check-token')
            ->assertOk()
            ->assertExactJson(['token' => true]);
    });

    it('returns 401 when the token cookie cannot be decrypted', function () {
        $this->withCredentials()
            ->withUnencryptedCookie('mywallet_token', 'tampered-value')
            ->getJson('/api/v1/check-token')
            ->assertUnauthorized();
    });
});

describe('logout', function () {
    it('deletes every token of the user and clears the auth cookies', function () {
        $user = User::factory()->create();
        $user->createToken('other-device');
        $token = $user->createToken('authToken')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/v1/logout')
            ->assertOk()
            ->assertExactJson(['logout' => true])
            ->assertCookieExpired('mywallet_token')
            ->assertCookieExpired('my_wallet_session');

        expect($user->tokens()->count())->toBe(0);
    });

    it('returns 401 without a token', function () {
        $this->postJson('/api/v1/logout')->assertUnauthorized();
    });

    it('leaves other users tokens intact', function () {
        $otherUser = User::factory()->create();
        $otherUser->createToken('authToken');
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/logout')->assertOk();

        expect($otherUser->tokens()->count())->toBe(1);
    });
});

describe('remove cookies', function () {
    it('expires the token cookie without authentication', function () {
        $this->postJson('/api/remove-cookies')
            ->assertOk()
            ->assertExactJson(['success' => true])
            ->assertCookieExpired('mywallet_token');
    });
});
