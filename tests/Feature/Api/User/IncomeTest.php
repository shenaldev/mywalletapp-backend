<?php

use App\Models\Income;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

describe('authentication', function () {
    it('returns 401 for every income endpoint without a token', function (string $method, string $uri) {
        $this->json($method, $uri)->assertUnauthorized();
    })->with([
        'index' => ['GET', '/api/v1/user/incomes?year=2026&month=1'],
        'store' => ['POST', '/api/v1/user/incomes'],
        'show' => ['GET', '/api/v1/user/incomes/1'],
        'update' => ['PUT', '/api/v1/user/incomes/1'],
        'destroy' => ['DELETE', '/api/v1/user/incomes/1'],
        'search' => ['GET', '/api/v1/user/incomes/search?query=salary'],
    ]);
});

describe('index', function () {
    it('returns only the users incomes for the month, oldest first, with their total', function () {
        $user = actAsUser();
        $later = Income::factory()->for($user)->create(['date' => '2026-03-31', 'amount' => 250.50]);
        $earlier = Income::factory()->for($user)->create(['date' => '2026-03-01', 'amount' => 1000]);
        Income::factory()->for($user)->create(['date' => '2026-02-28', 'amount' => 999]);
        Income::factory()->for($user)->create(['date' => '2026-04-01', 'amount' => 999]);
        Income::factory()->for(User::factory())->create(['date' => '2026-03-15', 'amount' => 999]);

        $response = $this->getJson('/api/v1/user/incomes?year=2026&month=3');

        $response->assertOk()
            ->assertJsonCount(2, 'incomes')
            ->assertJsonPath('incomes.0.id', $earlier->id)
            ->assertJsonPath('incomes.1.id', $later->id);
        expect((float) $response->json('total'))->toBe(1250.5);
    });

    it('returns an empty list and a zero total for a month without incomes', function () {
        actAsUser();

        $response = $this->getJson('/api/v1/user/incomes?year=2026&month=3');

        $response->assertOk()->assertJsonCount(0, 'incomes');
        expect((float) $response->json('total'))->toBe(0.0);
    });

    it('returns 422 when year and month are missing', function () {
        actAsUser();

        $this->getJson('/api/v1/user/incomes')
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'year' => 'The year field is required.',
                'month' => 'The month field is required.',
            ]);
    });

    it('returns 422 for an out of range year or month', function (string $query, string $field, string $message) {
        actAsUser();

        $this->getJson("/api/v1/user/incomes?{$query}")
            ->assertUnprocessable()
            ->assertJsonValidationErrors([$field => $message]);
    })->with([
        'year before 2000' => ['year=1999&month=1', 'year', 'The year field must be at least 2000.'],
        'year after 2100' => ['year=2101&month=1', 'year', 'The year field must not be greater than 2100.'],
        'month 0' => ['year=2026&month=0', 'month', 'The month field must be at least 1.'],
        'month 13' => ['year=2026&month=13', 'month', 'The month field must not be greater than 12.'],
    ]);
});

describe('store', function () {
    it('creates the income in the users default currency with a squished source and its note', function () {
        $user = actAsUser('EUR');

        $response = $this->postJson('/api/v1/user/incomes', [
            'source' => '  Monthly   salary ',
            'amount' => 1500.75,
            'date' => '2026-03-15T10:30:00Z',
            'note' => 'March pay',
        ]);

        $response->assertOk()
            ->assertJsonPath('income.source', 'Monthly salary')
            ->assertJsonPath('income.currency', 'EUR')
            ->assertJsonPath('income.note.note', 'March pay');

        $income = $user->incomes()->sole();
        expect($income->source)->toBe('Monthly salary')
            ->and((float) $income->amount)->toBe(1500.75)
            ->and($income->date)->toBe('2026-03-15')
            ->and($income->currency)->toBe('EUR')
            ->and($income->income_note->note)->toBe('March pay');
    });

    it('creates the income without a note when none is given', function () {
        $user = actAsUser();

        $this->postJson('/api/v1/user/incomes', [
            'source' => 'Freelance',
            'amount' => 200,
            'date' => '2026-03-15',
        ])
            ->assertOk()
            ->assertJsonPath('income.note', null);

        $this->assertModelExists($user->incomes()->sole());
        $this->assertDatabaseCount('income_notes', 0);
    });

    it('ignores a user_id in the payload and assigns the authenticated user', function () {
        $user = actAsUser();
        $otherUser = User::factory()->create();

        $this->postJson('/api/v1/user/incomes', [
            'source' => 'Freelance',
            'amount' => 200,
            'date' => '2026-03-15',
            'user_id' => $otherUser->id,
        ])->assertOk();

        expect($user->incomes()->count())->toBe(1)
            ->and($otherUser->incomes()->count())->toBe(0);
    });

    it('returns 422 with required messages for an empty payload', function () {
        actAsUser();

        $this->postJson('/api/v1/user/incomes', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'source' => 'The source field is required.',
                'amount' => 'The amount field is required.',
                'date' => 'The date field is required.',
            ]);

        $this->assertDatabaseCount('incomes', 0);
    });

    it('returns 422 for invalid field values', function (array $override, string $field, string $message) {
        actAsUser();

        $this->postJson('/api/v1/user/incomes', [
            'source' => 'Freelance',
            'amount' => 200,
            'date' => '2026-03-15',
            ...$override,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([$field => $message]);

        $this->assertDatabaseCount('incomes', 0);
    })->with([
        'source too short' => [['source' => 'ab'], 'source', 'The source field must be at least 3 characters.'],
        'source too long' => [['source' => str_repeat('a', 201)], 'source', 'The source field must not be greater than 200 characters.'],
        'amount not numeric' => [['amount' => 'lots'], 'amount', 'The amount field must be a number.'],
        'amount negative' => [['amount' => -1], 'amount', 'The amount field must be at least 0.'],
        'date not a date' => [['date' => 'yesterday-ish'], 'date', 'The date field must be a valid date.'],
        'note too long' => [['note' => str_repeat('a', 241)], 'note', 'The note field must not be greater than 240 characters.'],
    ]);
});

describe('show', function () {
    it('returns the income with its note', function () {
        $user = actAsUser();
        $income = Income::factory()->for($user)->create(['source' => 'Salary']);
        $income->income_note()->create(['note' => 'March pay']);

        $this->getJson("/api/v1/user/incomes/{$income->id}")
            ->assertOk()
            ->assertJsonPath('id', $income->id)
            ->assertJsonPath('source', 'Salary')
            ->assertJsonPath('income_note.note', 'March pay');
    });

    it('returns 403 for another users income', function () {
        actAsUser();
        $income = Income::factory()->for(User::factory())->create();

        $this->getJson("/api/v1/user/incomes/{$income->id}")
            ->assertForbidden()
            ->assertJsonPath('message', 'Unauthorized');
    });

    it('returns 404 for an income that does not exist', function () {
        actAsUser();

        $this->getJson('/api/v1/user/incomes/999')->assertNotFound();
    });
});

describe('update', function () {
    it('updates the income and creates its note', function () {
        $user = actAsUser();
        $income = Income::factory()->for($user)->create(['source' => 'Salary', 'amount' => 100, 'date' => '2026-03-01']);

        $this->putJson("/api/v1/user/incomes/{$income->id}", [
            'source' => '  Bonus   payment ',
            'amount' => 450.25,
            'date' => '2026-03-20',
            'note' => 'Year end',
        ])
            ->assertOk()
            ->assertExactJson(['message' => 'Income updated successful.']);

        $income->refresh();
        expect($income->source)->toBe('Bonus payment')
            ->and((float) $income->amount)->toBe(450.25)
            ->and($income->date)->toBe('2026-03-20')
            ->and($income->income_note->note)->toBe('Year end');
    });

    it('replaces an existing note instead of adding a second one', function () {
        $user = actAsUser();
        $income = Income::factory()->for($user)->create();
        $income->income_note()->create(['note' => 'Old note']);

        $this->putJson("/api/v1/user/incomes/{$income->id}", [
            'source' => 'Salary',
            'amount' => 100,
            'date' => '2026-03-01',
            'note' => 'New note',
        ])->assertOk();

        $this->assertDatabaseCount('income_notes', 1);
        $this->assertDatabaseHas('income_notes', ['income_id' => $income->id, 'note' => 'New note']);
    });

    it('removes the note when none is given', function () {
        $user = actAsUser();
        $income = Income::factory()->for($user)->create();
        $income->income_note()->create(['note' => 'Old note']);

        $this->putJson("/api/v1/user/incomes/{$income->id}", [
            'source' => 'Salary',
            'amount' => 100,
            'date' => '2026-03-01',
        ])->assertOk();

        $this->assertDatabaseCount('income_notes', 0);
    });

    it('returns 403 and leaves another users income unchanged', function () {
        actAsUser();
        $income = Income::factory()->for(User::factory())->create(['source' => 'Their salary']);

        $this->putJson("/api/v1/user/incomes/{$income->id}", [
            'source' => 'Hijacked',
            'amount' => 1,
            'date' => '2026-03-01',
        ])->assertForbidden();

        expect($income->refresh()->source)->toBe('Their salary');
    });

    it('returns 422 with required messages for an empty payload', function () {
        $user = actAsUser();
        $income = Income::factory()->for($user)->create(['source' => 'Salary']);

        $this->putJson("/api/v1/user/incomes/{$income->id}", [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'source' => 'The source field is required.',
                'amount' => 'The amount field is required.',
                'date' => 'The date field is required.',
            ]);

        expect($income->refresh()->source)->toBe('Salary');
    });
});

describe('destroy', function () {
    it('deletes the income and its note', function () {
        $user = actAsUser();
        $income = Income::factory()->for($user)->create();
        $note = $income->income_note()->create(['note' => 'March pay']);

        $this->deleteJson("/api/v1/user/incomes/{$income->id}")
            ->assertOk()
            ->assertExactJson(['message' => 'Income deleted successful.']);

        $this->assertModelMissing($income);
        $this->assertModelMissing($note);
    });

    it('returns 403 and keeps another users income', function () {
        actAsUser();
        $income = Income::factory()->for(User::factory())->create();

        $this->deleteJson("/api/v1/user/incomes/{$income->id}")->assertForbidden();

        $this->assertModelExists($income);
    });
});

describe('search', function () {
    it('returns the users incomes whose source matches, newest first', function () {
        $user = actAsUser();
        $older = Income::factory()->for($user)->create(['source' => 'Salary March', 'date' => '2026-03-01']);
        $newer = Income::factory()->for($user)->create(['source' => 'Salary April', 'date' => '2026-04-01']);
        Income::factory()->for($user)->create(['source' => 'Freelance', 'date' => '2026-04-02']);
        Income::factory()->for(User::factory())->create(['source' => 'Salary', 'date' => '2026-04-03']);

        $this->getJson('/api/v1/user/incomes/search?query=salary')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.id', $newer->id)
            ->assertJsonPath('1.id', $older->id);
    });

    it('filters by the given date range', function (string $range, array $expectedSources) {
        $user = actAsUser();
        Income::factory()->for($user)->create(['source' => 'Salary Jan', 'date' => '2026-01-15']);
        Income::factory()->for($user)->create(['source' => 'Salary Feb', 'date' => '2026-02-15']);
        Income::factory()->for($user)->create(['source' => 'Salary Mar', 'date' => '2026-03-15']);

        $response = $this->getJson("/api/v1/user/incomes/search?query=salary&{$range}");

        $response->assertOk();
        expect(collect($response->json())->pluck('source')->all())->toBe($expectedSources);
    })->with([
        'from and to' => ['from=2026-02-01&to=2026-02-28', ['Salary Feb']],
        'from only' => ['from=2026-02-01', ['Salary Mar', 'Salary Feb']],
        'to only' => ['to=2026-02-28', ['Salary Feb', 'Salary Jan']],
    ]);

    it('returns at most 30 results', function () {
        $user = actAsUser();
        Income::factory()->for($user)->count(31)->create(['source' => 'Salary']);

        $this->getJson('/api/v1/user/incomes/search?query=salary')
            ->assertOk()
            ->assertJsonCount(30);
    });

    it('returns 422 when the query is missing', function () {
        actAsUser();

        $this->getJson('/api/v1/user/incomes/search')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['query' => 'The query field is required.']);
    });
});
