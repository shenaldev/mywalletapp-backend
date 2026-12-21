<?php

use App\Models\Category;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
 // ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

/**
 * Create a user with a profile in the given currency and authenticate as them through Sanctum.
 */
function actAsUser(string $currency = 'USD'): User
{
    $user = User::factory()->create();
    UserProfile::create(['user_id' => $user->id, 'default_currency' => $currency]);

    Sanctum::actingAs($user);

    return $user;
}

/**
 * Create a primary category, or a custom one when an owner is given.
 */
function createPaymentCategory(string $name = 'Food', ?User $owner = null): Category
{
    return Category::create([
        'name' => $name,
        'slug' => str($name)->slug()->value(),
        'primary' => $owner === null,
        'user_id' => $owner?->id,
    ]);
}

/**
 * Create a payment method.
 */
function createPaymentMethod(string $name = 'Cash'): PaymentMethod
{
    return PaymentMethod::forceCreate(['name' => $name, 'slug' => str($name)->slug()->value()]);
}

/**
 * Create a payment for the user, with a category and payment method unless given.
 *
 * @param  array<string, mixed>  $attributes
 */
function createPayment(User $user, array $attributes = []): Payment
{
    return Payment::factory()->for($user)->create([
        'category_id' => $attributes['category_id'] ?? createPaymentCategory('Category '.Str::random(8))->id,
        'payment_method_id' => $attributes['payment_method_id'] ?? createPaymentMethod()->id,
        ...$attributes,
    ]);
}
