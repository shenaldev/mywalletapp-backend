<?php

use App\Models\Income;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('returns 401 without a token', function () {
    $this->getJson('/api/v1/user/report/2026')->assertUnauthorized();
});

it('returns 422 for an invalid year', function (string $year, string $message) {
    actAsUser();

    $this->getJson("/api/v1/user/report/{$year}")
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['year' => $message]);
})->with([
    'not a number' => ['abc', 'The year field must be an integer.'],
    'before 2000' => ['1999', 'The year field must be at least 2000.'],
    'after 2100' => ['2101', 'The year field must not be greater than 2100.'],
]);

it('totals the users payments by category for the year, including the first and last day', function () {
    $user = actAsUser();
    $food = createPaymentCategory('Food');
    $rent = createPaymentCategory('Rent');
    $hobby = createPaymentCategory('Hobby', $user);
    createPaymentCategory('Other users category', User::factory()->create());
    $method = createPaymentMethod();
    createPayment($user, ['date' => '2026-01-01', 'amount' => 10.10, 'category_id' => $food->id, 'payment_method_id' => $method->id]);
    createPayment($user, ['date' => '2026-01-01', 'amount' => 20.20, 'category_id' => $food->id, 'payment_method_id' => $method->id]);
    createPayment($user, ['date' => '2026-12-31', 'amount' => 30, 'category_id' => $food->id, 'payment_method_id' => $method->id]);
    createPayment($user, ['date' => '2026-06-15', 'amount' => 45.5, 'category_id' => $hobby->id, 'payment_method_id' => $method->id]);
    createPayment($user, ['date' => '2025-12-31', 'amount' => 999, 'category_id' => $food->id, 'payment_method_id' => $method->id]);
    createPayment($user, ['date' => '2027-01-01', 'amount' => 999, 'category_id' => $food->id, 'payment_method_id' => $method->id]);
    createPayment(User::factory()->create(), ['date' => '2026-06-15', 'amount' => 999, 'category_id' => $food->id, 'payment_method_id' => $method->id]);

    $response = $this->getJson('/api/v1/user/report/2026');

    $response->assertOk()
        ->assertJsonPath('payment_by_category', [
            ['id' => $food->id, 'name' => 'Food', 'slug' => 'food', 'icon' => null, 'total' => 60.3],
            ['id' => $rent->id, 'name' => 'Rent', 'slug' => 'rent', 'icon' => null, 'total' => 0],
            ['id' => $hobby->id, 'name' => 'Hobby', 'slug' => 'hobby', 'icon' => null, 'total' => 45.5],
        ])
        ->assertJsonPath('total_payment', 105.8);
});

it('totals the users payments by month with every month present', function () {
    $user = actAsUser();
    createPayment($user, ['date' => '2026-01-01', 'amount' => 100]);
    createPayment($user, ['date' => '2026-01-31', 'amount' => 50.25]);
    createPayment($user, ['date' => '2026-12-31', 'amount' => 20]);

    $response = $this->getJson('/api/v1/user/report/2026');

    $response->assertOk()
        ->assertJsonCount(12, 'payment_by_month')
        ->assertJsonPath('payment_by_month.0', ['month' => 1, 'total' => 150.25])
        ->assertJsonPath('payment_by_month.1', ['month' => 2, 'total' => 0])
        ->assertJsonPath('payment_by_month.11', ['month' => 12, 'total' => 20]);
});

it('totals the users incomes by month and for the year', function () {
    $user = actAsUser();
    Income::factory()->for($user)->create(['date' => '2026-01-01', 'amount' => 1000]);
    Income::factory()->for($user)->create(['date' => '2026-03-15', 'amount' => 250.5]);
    Income::factory()->for($user)->create(['date' => '2026-03-31', 'amount' => 49.5]);
    Income::factory()->for($user)->create(['date' => '2027-01-01', 'amount' => 999]);
    Income::factory()->for(User::factory())->create(['date' => '2026-03-15', 'amount' => 999]);

    $response = $this->getJson('/api/v1/user/report/2026');

    $response->assertOk()
        ->assertJsonCount(12, 'income_by_month')
        ->assertJsonPath('income_by_month.0', ['month' => 1, 'total' => 1000])
        ->assertJsonPath('income_by_month.2', ['month' => 3, 'total' => 300])
        ->assertJsonPath('income_by_month.11', ['month' => 12, 'total' => 0])
        ->assertJsonPath('total_income', 1300);
});

it('returns zero totals for a year without records', function () {
    actAsUser();
    createPaymentCategory('Food');

    $response = $this->getJson('/api/v1/user/report/2026');

    $response->assertOk()
        ->assertJsonPath('payment_by_category.0.total', 0)
        ->assertJsonPath('total_payment', 0)
        ->assertJsonPath('total_income', 0);
    expect(collect($response->json('payment_by_month'))->pluck('total')->unique()->all())->toBe([0])
        ->and(collect($response->json('income_by_month'))->pluck('total')->unique()->all())->toBe([0]);
});
