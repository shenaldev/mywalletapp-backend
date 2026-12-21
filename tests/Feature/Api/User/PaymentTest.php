<?php

use App\Models\Category;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Str;

uses(LazilyRefreshDatabase::class);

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

describe('authentication', function () {
    it('returns 401 for every payment endpoint without a token', function (string $method, string $uri) {
        $this->json($method, $uri)->assertUnauthorized();
    })->with([
        'index' => ['GET', '/api/v1/user/payments?year=2026&month=1'],
        'store' => ['POST', '/api/v1/user/payments'],
        'show' => ['GET', '/api/v1/user/payments/1'],
        'update' => ['PUT', '/api/v1/user/payments/1'],
        'destroy' => ['DELETE', '/api/v1/user/payments/1'],
        'search' => ['GET', '/api/v1/user/payments/search?query=rent'],
    ]);
});

describe('index list view', function () {
    it('returns only the users payments for the month, latest first, with their total', function () {
        $user = actAsUser();
        $category = createPaymentCategory();
        $method = createPaymentMethod();
        $first = createPayment($user, ['date' => '2026-03-01', 'amount' => 100, 'category_id' => $category->id, 'payment_method_id' => $method->id]);
        $last = createPayment($user, ['date' => '2026-03-31', 'amount' => 50.25, 'category_id' => $category->id, 'payment_method_id' => $method->id]);
        createPayment($user, ['date' => '2026-02-28', 'category_id' => $category->id, 'payment_method_id' => $method->id]);
        createPayment($user, ['date' => '2026-04-01', 'category_id' => $category->id, 'payment_method_id' => $method->id]);
        createPayment(User::factory()->create(), ['date' => '2026-03-15', 'category_id' => $category->id, 'payment_method_id' => $method->id]);

        $response = $this->getJson('/api/v1/user/payments?year=2026&month=3&view=list');

        $response->assertOk()
            ->assertJsonCount(2, 'payments')
            ->assertJsonPath('payments.0.id', $last->id)
            ->assertJsonPath('payments.1.id', $first->id)
            ->assertJsonPath('payments.0.category.name', 'Food');
        expect((float) $response->json('total'))->toBe(150.25);
    });

    it('orders payments on the same date by newest id first', function () {
        $user = actAsUser();
        $older = createPayment($user, ['date' => '2026-03-10']);
        $newer = createPayment($user, ['date' => '2026-03-10']);

        $this->getJson('/api/v1/user/payments?year=2026&month=3&view=list')
            ->assertOk()
            ->assertJsonPath('payments.0.id', $newer->id)
            ->assertJsonPath('payments.1.id', $older->id);
    });
});

describe('index category view', function () {
    it('groups the users month payments under primary and own categories with totals', function () {
        $user = actAsUser();
        $food = createPaymentCategory('Food');
        $hobby = createPaymentCategory('Hobby', $user);
        createPaymentCategory('Other users category', User::factory()->create());
        $method = createPaymentMethod();
        createPayment($user, ['date' => '2026-03-01', 'amount' => 40, 'category_id' => $food->id, 'payment_method_id' => $method->id]);
        createPayment($user, ['date' => '2026-03-20', 'amount' => 60, 'category_id' => $food->id, 'payment_method_id' => $method->id]);
        createPayment($user, ['date' => '2026-03-05', 'amount' => 25.5, 'category_id' => $hobby->id, 'payment_method_id' => $method->id]);
        createPayment($user, ['date' => '2026-04-01', 'amount' => 999, 'category_id' => $food->id, 'payment_method_id' => $method->id]);
        createPayment(User::factory()->create(), ['date' => '2026-03-10', 'amount' => 999, 'category_id' => $food->id, 'payment_method_id' => $method->id]);

        $response = $this->getJson('/api/v1/user/payments?year=2026&month=3');

        $response->assertOk();
        $categories = collect($response->json('payments'))->keyBy('name');
        expect($categories->keys()->sort()->values()->all())->toBe(['Food', 'Hobby'])
            ->and($categories['Food']['payments'])->toHaveCount(2)
            ->and((float) $categories['Food']['total'])->toBe(100.0)
            ->and($categories['Hobby']['payments'])->toHaveCount(1)
            ->and((float) $categories['Hobby']['total'])->toBe(25.5)
            ->and((float) $response->json('total'))->toBe(125.5);
    });

    it('lists primary categories with no payments and a zero total for an empty month', function () {
        actAsUser();
        createPaymentCategory('Food');

        $response = $this->getJson('/api/v1/user/payments?year=2026&month=3&view=category');

        $response->assertOk()
            ->assertJsonCount(1, 'payments')
            ->assertJsonCount(0, 'payments.0.payments');
        expect((float) $response->json('payments.0.total'))->toBe(0.0)
            ->and((float) $response->json('total'))->toBe(0.0);
    });
});

describe('index validation', function () {
    it('returns 422 when year and month are missing', function () {
        actAsUser();

        $this->getJson('/api/v1/user/payments')
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'year' => 'The year field is required.',
                'month' => 'The month field is required.',
            ]);
    });

    it('returns 422 for invalid query values', function (string $query, string $field, string $message) {
        actAsUser();

        $this->getJson("/api/v1/user/payments?{$query}")
            ->assertUnprocessable()
            ->assertJsonValidationErrors([$field => $message]);
    })->with([
        'year before 2000' => ['year=1999&month=1', 'year', 'The year field must be at least 2000.'],
        'year after 2100' => ['year=2101&month=1', 'year', 'The year field must not be greater than 2100.'],
        'month 0' => ['year=2026&month=0', 'month', 'The month field must be at least 1.'],
        'month 13' => ['year=2026&month=13', 'month', 'The month field must not be greater than 12.'],
        'unknown view' => ['year=2026&month=1&view=chart', 'view', 'The selected view is invalid.'],
    ]);
});

describe('store', function () {
    it('creates the payment in the users default currency with a squished name and its note', function () {
        $user = actAsUser('EUR');
        $category = createPaymentCategory();
        $method = createPaymentMethod();

        $response = $this->postJson('/api/v1/user/payments', [
            'name' => '  Weekly   groceries ',
            'amount' => 85.4,
            'date' => '2026-03-15T18:00:00Z',
            'category_id' => $category->id,
            'payment_method_id' => $method->id,
            'note' => 'Supermarket',
        ]);

        $response->assertCreated()
            ->assertJsonPath('payment.name', 'Weekly groceries')
            ->assertJsonPath('payment.currency', 'EUR')
            ->assertJsonPath('note.note', 'Supermarket');

        $payment = $user->payments()->sole();
        expect($payment->name)->toBe('Weekly groceries')
            ->and((float) $payment->amount)->toBe(85.4)
            ->and($payment->date)->toBe('2026-03-15')
            ->and($payment->currency)->toBe('EUR')
            ->and($payment->category_id)->toBe($category->id)
            ->and($payment->payment_method_id)->toBe($method->id)
            ->and($payment->payment_note->note)->toBe('Supermarket');
    });

    it('creates the payment without a note when none is given', function () {
        $user = actAsUser();

        $this->postJson('/api/v1/user/payments', [
            'name' => 'Rent',
            'amount' => 1200,
            'date' => '2026-03-01',
            'category_id' => createPaymentCategory()->id,
            'payment_method_id' => createPaymentMethod()->id,
        ])
            ->assertCreated()
            ->assertJsonPath('note', null);

        $this->assertModelExists($user->payments()->sole());
        $this->assertDatabaseCount('payment_notes', 0);
    });

    it('ignores a user_id in the payload and assigns the authenticated user', function () {
        $user = actAsUser();
        $otherUser = User::factory()->create();

        $this->postJson('/api/v1/user/payments', [
            'name' => 'Rent',
            'amount' => 1200,
            'date' => '2026-03-01',
            'category_id' => createPaymentCategory()->id,
            'payment_method_id' => createPaymentMethod()->id,
            'user_id' => $otherUser->id,
        ])->assertCreated();

        expect($user->payments()->count())->toBe(1)
            ->and($otherUser->payments()->count())->toBe(0);
    });

    it('returns 422 with required messages for an empty payload', function () {
        actAsUser();

        $this->postJson('/api/v1/user/payments', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name' => 'The name field is required.',
                'amount' => 'The amount field is required.',
                'date' => 'The date field is required.',
                'category_id' => 'The category field is required.',
                'payment_method_id' => 'The payment method field is required.',
            ]);

        $this->assertDatabaseCount('payments', 0);
    });

    it('returns 422 for invalid field values', function (array $override, string $field, string $message) {
        actAsUser();

        $this->postJson('/api/v1/user/payments', [
            'name' => 'Rent',
            'amount' => 1200,
            'date' => '2026-03-01',
            'category_id' => createPaymentCategory()->id,
            'payment_method_id' => createPaymentMethod()->id,
            ...$override,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([$field => $message]);

        $this->assertDatabaseCount('payments', 0);
    })->with([
        'name too short' => [['name' => 'ab'], 'name', 'The name field must be at least 3 characters.'],
        'name too long' => [['name' => str_repeat('a', 201)], 'name', 'The name field must not be greater than 200 characters.'],
        'amount not numeric' => [['amount' => 'lots'], 'amount', 'The amount field must be a number.'],
        'amount negative' => [['amount' => -1], 'amount', 'The amount field must be at least 0.'],
        'date not a date' => [['date' => 'last-week'], 'date', 'The date field must be a valid date.'],
        'unknown category' => [['category_id' => 999], 'category_id', 'The selected category is invalid.'],
        'unknown payment method' => [['payment_method_id' => 999], 'payment_method_id', 'The selected payment method is invalid.'],
        'note too long' => [['note' => str_repeat('a', 241)], 'note', 'The note field must not be greater than 240 characters.'],
    ]);
});

describe('show', function () {
    it('returns the payment with its category, payment method and note', function () {
        $user = actAsUser();
        $payment = createPayment($user, [
            'name' => 'Rent',
            'category_id' => createPaymentCategory('Housing')->id,
            'payment_method_id' => createPaymentMethod('Card')->id,
        ]);
        $payment->payment_note()->create(['note' => 'March rent']);

        $this->getJson("/api/v1/user/payments/{$payment->id}")
            ->assertOk()
            ->assertJsonPath('id', $payment->id)
            ->assertJsonPath('name', 'Rent')
            ->assertJsonPath('category.name', 'Housing')
            ->assertJsonPath('payment_method.name', 'Card')
            ->assertJsonPath('payment_note.note', 'March rent');
    });

    it('returns 403 for another users payment', function () {
        actAsUser();
        $payment = createPayment(User::factory()->create());

        $this->getJson("/api/v1/user/payments/{$payment->id}")
            ->assertForbidden()
            ->assertJsonPath('message', 'Unauthorized');
    });

    it('returns 404 for a payment that does not exist', function () {
        actAsUser();

        $this->getJson('/api/v1/user/payments/999')->assertNotFound();
    });
});

describe('update', function () {
    it('updates the payment and creates its note', function () {
        $user = actAsUser();
        $payment = createPayment($user, ['name' => 'Rent', 'amount' => 1000, 'date' => '2026-03-01']);
        $category = createPaymentCategory('Housing');
        $method = createPaymentMethod('Card');

        $this->putJson("/api/v1/user/payments/{$payment->id}", [
            'name' => '  March   rent ',
            'amount' => 1100.5,
            'date' => '2026-03-02',
            'category_id' => $category->id,
            'payment_method_id' => $method->id,
            'note' => 'Paid late',
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Payment updated successfully')
            ->assertJsonPath('data.name', 'March rent');

        $payment->refresh();
        expect($payment->name)->toBe('March rent')
            ->and((float) $payment->amount)->toBe(1100.5)
            ->and($payment->date)->toBe('2026-03-02')
            ->and($payment->category_id)->toBe($category->id)
            ->and($payment->payment_method_id)->toBe($method->id)
            ->and($payment->payment_note->note)->toBe('Paid late');
    });

    it('replaces an existing note instead of adding a second one', function () {
        $user = actAsUser();
        $payment = createPayment($user);
        $payment->payment_note()->create(['note' => 'Old note']);

        $this->putJson("/api/v1/user/payments/{$payment->id}", [
            'name' => 'Rent',
            'amount' => 1000,
            'date' => '2026-03-01',
            'category_id' => $payment->category_id,
            'payment_method_id' => $payment->payment_method_id,
            'note' => 'New note',
        ])->assertOk();

        $this->assertDatabaseCount('payment_notes', 1);
        $this->assertDatabaseHas('payment_notes', ['payment_id' => $payment->id, 'note' => 'New note']);
    });

    it('removes the note when none is given', function () {
        $user = actAsUser();
        $payment = createPayment($user);
        $payment->payment_note()->create(['note' => 'Old note']);

        $this->putJson("/api/v1/user/payments/{$payment->id}", [
            'name' => 'Rent',
            'amount' => 1000,
            'date' => '2026-03-01',
            'category_id' => $payment->category_id,
            'payment_method_id' => $payment->payment_method_id,
        ])->assertOk();

        $this->assertDatabaseCount('payment_notes', 0);
    });

    it('returns 422 for a negative amount and leaves the payment unchanged', function () {
        $user = actAsUser();
        $payment = createPayment($user, ['amount' => 1000]);

        $this->putJson("/api/v1/user/payments/{$payment->id}", [
            'name' => 'Rent',
            'amount' => -5,
            'date' => '2026-03-01',
            'category_id' => $payment->category_id,
            'payment_method_id' => $payment->payment_method_id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['amount' => 'The amount field must be at least 0.']);

        expect((float) $payment->refresh()->amount)->toBe(1000.0);
    });

    it('returns 403 and leaves another users payment unchanged', function () {
        actAsUser();
        $payment = createPayment(User::factory()->create(), ['name' => 'Their rent']);

        $this->putJson("/api/v1/user/payments/{$payment->id}", [
            'name' => 'Hijacked',
            'amount' => 1,
            'date' => '2026-03-01',
            'category_id' => $payment->category_id,
            'payment_method_id' => $payment->payment_method_id,
        ])->assertForbidden();

        expect($payment->refresh()->name)->toBe('Their rent');
    });
});

describe('destroy', function () {
    it('deletes the payment and its note', function () {
        $user = actAsUser();
        $payment = createPayment($user);
        $note = $payment->payment_note()->create(['note' => 'March rent']);

        $this->deleteJson("/api/v1/user/payments/{$payment->id}")
            ->assertOk()
            ->assertExactJson(['message' => 'Payment deleted']);

        $this->assertModelMissing($payment);
        $this->assertModelMissing($note);
    });

    it('returns 403 and keeps another users payment', function () {
        actAsUser();
        $payment = createPayment(User::factory()->create());

        $this->deleteJson("/api/v1/user/payments/{$payment->id}")->assertForbidden();

        $this->assertModelExists($payment);
    });
});

describe('search', function () {
    it('returns the users payments whose name matches, newest first', function () {
        $user = actAsUser();
        $older = createPayment($user, ['name' => 'Rent March', 'date' => '2026-03-01']);
        $newer = createPayment($user, ['name' => 'Rent April', 'date' => '2026-04-01']);
        createPayment($user, ['name' => 'Groceries', 'date' => '2026-04-02']);
        createPayment(User::factory()->create(), ['name' => 'Rent', 'date' => '2026-04-03']);

        $this->getJson('/api/v1/user/payments/search?query=rent')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.id', $newer->id)
            ->assertJsonPath('1.id', $older->id);
    });

    it('filters by the given date range', function (string $range, array $expectedNames) {
        $user = actAsUser();
        createPayment($user, ['name' => 'Rent Jan', 'date' => '2026-01-15']);
        createPayment($user, ['name' => 'Rent Feb', 'date' => '2026-02-15']);
        createPayment($user, ['name' => 'Rent Mar', 'date' => '2026-03-15']);

        $response = $this->getJson("/api/v1/user/payments/search?query=rent&{$range}");

        $response->assertOk();
        expect(collect($response->json())->pluck('name')->all())->toBe($expectedNames);
    })->with([
        'from and to' => ['from=2026-02-01&to=2026-02-28', ['Rent Feb']],
        'from only' => ['from=2026-02-01', ['Rent Mar', 'Rent Feb']],
        'to only' => ['to=2026-02-28', ['Rent Feb', 'Rent Jan']],
    ]);

    it('returns at most 30 results', function () {
        $user = actAsUser();
        $category = createPaymentCategory();
        $method = createPaymentMethod();
        Payment::factory()->for($user)->count(31)->create([
            'name' => 'Rent',
            'category_id' => $category->id,
            'payment_method_id' => $method->id,
        ]);

        $this->getJson('/api/v1/user/payments/search?query=rent')
            ->assertOk()
            ->assertJsonCount(30);
    });

    it('returns 422 when the query is missing', function () {
        actAsUser();

        $this->getJson('/api/v1/user/payments/search')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['query' => 'The query field is required.']);
    });
});
