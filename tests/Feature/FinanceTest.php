<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\FinanceTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanceTest extends TestCase
{
    use RefreshDatabase;

    private function userWithCategories(): User
    {
        $user = User::factory()->create();
        $user->createDefaultCategories();

        return $user;
    }

    private function category(User $user, string $name, string $type): Category
    {
        return $user->categories()->where('name', $name)->where('type', $type)->firstOrFail();
    }

    private function transactionData(Category $category, array $overrides = []): array
    {
        return array_merge([
            'type' => $category->type,
            'category_id' => $category->id,
            'amount' => '250.50',
            'transaction_date' => now()->toDateString(),
            'payment_method' => 'Cash',
            'description' => 'Test note',
        ], $overrides);
    }

    // ---------- Transactions ----------

    public function test_user_can_create_an_expense(): void
    {
        $user = $this->userWithCategories();
        $food = $this->category($user, 'Food', 'expense');

        $this->actingAs($user)->post('/transactions', $this->transactionData($food))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'category_id' => $food->id,
            'amount' => '250.50',
        ]);
    }

    public function test_user_can_create_income(): void
    {
        $user = $this->userWithCategories();
        $salary = $this->category($user, 'Salary', 'income');

        $this->actingAs($user)->post('/transactions', $this->transactionData($salary, ['amount' => '50000']))
            ->assertRedirect(route('dashboard'));

        $this->assertSame(1, $user->transactions()->where('type', 'income')->count());
    }

    public function test_invalid_amounts_are_rejected(): void
    {
        $user = $this->userWithCategories();
        $food = $this->category($user, 'Food', 'expense');

        foreach (['0', '-5', 'abc', '10.555'] as $amount) {
            $this->actingAs($user)->post('/transactions', $this->transactionData($food, ['amount' => $amount]))
                ->assertSessionHasErrors('amount');
        }

        $this->assertSame(0, FinanceTransaction::count());
    }

    public function test_category_of_wrong_type_is_rejected(): void
    {
        $user = $this->userWithCategories();
        $salary = $this->category($user, 'Salary', 'income');

        $this->actingAs($user)->post('/transactions', $this->transactionData($salary, ['type' => 'expense']))
            ->assertSessionHasErrors('category_id');
    }

    public function test_cannot_use_another_users_category(): void
    {
        $user = $this->userWithCategories();
        $other = $this->userWithCategories();
        $othersFood = $this->category($other, 'Food', 'expense');

        $this->actingAs($user)->post('/transactions', $this->transactionData($othersFood))
            ->assertSessionHasErrors('category_id');

        $this->assertSame(0, FinanceTransaction::count());
    }

    public function test_future_dates_are_rejected(): void
    {
        $user = $this->userWithCategories();
        $food = $this->category($user, 'Food', 'expense');

        $this->actingAs($user)->post('/transactions', $this->transactionData($food, [
            'transaction_date' => now()->addDay()->toDateString(),
        ]))->assertSessionHasErrors('transaction_date');
    }

    public function test_user_can_edit_and_delete_own_transaction(): void
    {
        $user = $this->userWithCategories();
        $food = $this->category($user, 'Food', 'expense');
        $transaction = $user->transactions()->create($this->transactionData($food));

        $this->actingAs($user)->put("/transactions/{$transaction->id}", $this->transactionData($food, ['amount' => '99.00']))
            ->assertRedirect(route('transactions.index'));
        $this->assertSame('99.00', $transaction->fresh()->amount);

        $this->actingAs($user)->delete("/transactions/{$transaction->id}")
            ->assertRedirect(route('transactions.index'));
        $this->assertModelMissing($transaction);
    }

    // ---------- Ownership ----------

    public function test_user_cannot_view_edit_or_delete_another_users_transaction(): void
    {
        $owner = $this->userWithCategories();
        $intruder = $this->userWithCategories();
        $food = $this->category($owner, 'Food', 'expense');
        $transaction = $owner->transactions()->create($this->transactionData($food));
        $intruderFood = $this->category($intruder, 'Food', 'expense');

        $this->actingAs($intruder)->get("/transactions/{$transaction->id}/edit")->assertForbidden();
        $this->actingAs($intruder)->put("/transactions/{$transaction->id}", $this->transactionData($intruderFood))->assertForbidden();
        $this->actingAs($intruder)->get("/transactions/{$transaction->id}/delete")->assertForbidden();
        $this->actingAs($intruder)->delete("/transactions/{$transaction->id}")->assertForbidden();

        $this->assertModelExists($transaction);
    }

    public function test_transaction_list_only_shows_own_records(): void
    {
        $owner = $this->userWithCategories();
        $other = $this->userWithCategories();
        $owner->transactions()->create($this->transactionData($this->category($owner, 'Food', 'expense'), ['description' => 'MINE-ONLY']));
        $other->transactions()->create($this->transactionData($this->category($other, 'Food', 'expense'), ['description' => 'THEIRS-ONLY']));

        $this->actingAs($owner)->get('/transactions')
            ->assertSee('MINE-ONLY')
            ->assertDontSee('THEIRS-ONLY');
    }

    public function test_csv_export_contains_only_own_rows_and_neutralises_formulas(): void
    {
        $owner = $this->userWithCategories();
        $other = $this->userWithCategories();
        $owner->transactions()->create($this->transactionData($this->category($owner, 'Food', 'expense'), ['description' => '=1+1']));
        $other->transactions()->create($this->transactionData($this->category($other, 'Food', 'expense'), ['description' => 'THEIRS-ONLY']));

        $response = $this->actingAs($owner)->get('/transactions/export');
        $csv = $response->streamedContent();

        $response->assertOk();
        $this->assertStringContainsString("'=1+1", $csv);
        $this->assertStringNotContainsString('THEIRS-ONLY', $csv);
    }

    // ---------- Categories ----------

    public function test_duplicate_category_name_for_same_type_is_rejected(): void
    {
        $user = $this->userWithCategories();

        $this->actingAs($user)->post('/categories', ['name' => 'Food', 'type' => 'expense'])
            ->assertSessionHasErrors('name');
    }

    public function test_same_name_is_allowed_for_a_different_type(): void
    {
        $user = $this->userWithCategories();

        $this->actingAs($user)->post('/categories', ['name' => 'Food', 'type' => 'income'])
            ->assertSessionHasNoErrors();

        $this->assertSame(2, $user->categories()->where('name', 'Food')->count());
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $user = $this->userWithCategories();
        $food = $this->category($user, 'Food', 'expense');
        $user->transactions()->create($this->transactionData($food));

        $this->actingAs($user)->delete("/categories/{$food->id}")->assertSessionHasErrors('category');

        $this->assertModelExists($food);
    }

    public function test_unused_category_can_be_deleted(): void
    {
        $user = $this->userWithCategories();
        $travel = $this->category($user, 'Travel', 'expense');

        $this->actingAs($user)->delete("/categories/{$travel->id}")->assertRedirect(route('categories.index'));

        $this->assertModelMissing($travel);
    }

    public function test_user_cannot_modify_another_users_category(): void
    {
        $owner = $this->userWithCategories();
        $intruder = $this->userWithCategories();
        $food = $this->category($owner, 'Food', 'expense');

        $this->actingAs($intruder)->put("/categories/{$food->id}", ['name' => 'Hacked'])->assertForbidden();
        $this->actingAs($intruder)->delete("/categories/{$food->id}")->assertForbidden();

        $this->assertSame('Food', $food->fresh()->name);
    }

    // ---------- Budgets ----------

    public function test_budget_can_be_created_for_an_expense_category(): void
    {
        $user = $this->userWithCategories();
        $food = $this->category($user, 'Food', 'expense');

        $this->actingAs($user)->post('/budgets', [
            'category_id' => $food->id,
            'budget_month' => '2026-12',
            'amount' => '5000',
        ])->assertRedirect();

        $budget = $user->budgets()->firstOrFail();
        $this->assertSame('2026-12-01', $budget->budget_month->toDateString());
    }

    public function test_budget_cannot_use_an_income_category(): void
    {
        $user = $this->userWithCategories();
        $salary = $this->category($user, 'Salary', 'income');

        $this->actingAs($user)->post('/budgets', [
            'category_id' => $salary->id,
            'budget_month' => '2026-12',
            'amount' => '5000',
        ])->assertSessionHasErrors('category_id');
    }

    public function test_duplicate_monthly_budget_is_rejected(): void
    {
        $user = $this->userWithCategories();
        $food = $this->category($user, 'Food', 'expense');
        $data = ['category_id' => $food->id, 'budget_month' => '2026-12', 'amount' => '5000'];

        $this->actingAs($user)->post('/budgets', $data)->assertRedirect();
        $this->actingAs($user)->post('/budgets', $data)->assertSessionHasErrors('category_id');

        $this->assertSame(1, $user->budgets()->count());
    }

    public function test_user_cannot_modify_another_users_budget(): void
    {
        $owner = $this->userWithCategories();
        $intruder = $this->userWithCategories();
        $food = $this->category($owner, 'Food', 'expense');
        $budget = $owner->budgets()->create([
            'category_id' => $food->id,
            'budget_month' => '2026-12-01',
            'amount' => '5000',
        ]);

        $this->actingAs($intruder)->delete("/budgets/{$budget->id}")->assertForbidden();
        $this->assertModelExists($budget);
    }

    public function test_budget_spending_and_overspend_detection(): void
    {
        $user = $this->userWithCategories();
        $food = $this->category($user, 'Food', 'expense');
        $user->budgets()->create(['category_id' => $food->id, 'budget_month' => '2026-12-01', 'amount' => '1000']);
        $user->transactions()->create($this->transactionData($food, ['amount' => '1200', 'transaction_date' => '2026-12-05']));
        // Outside the month: must not be counted
        $user->transactions()->create($this->transactionData($food, ['amount' => '999', 'transaction_date' => '2026-11-30']));

        $rows = app(\App\Services\BudgetSummary::class)
            ->forMonth($user, \Carbon\Carbon::create(2026, 12, 1));

        $this->assertCount(1, $rows);
        $this->assertSame(1200.0, $rows[0]['spent']);
        $this->assertSame(-200.0, $rows[0]['remaining']);
        $this->assertTrue($rows[0]['over']);
    }

    // ---------- Dashboard ----------

    public function test_dashboard_totals_are_correct_and_user_scoped(): void
    {
        $user = $this->userWithCategories();
        $other = $this->userWithCategories();
        $user->transactions()->create($this->transactionData($this->category($user, 'Salary', 'income'), ['amount' => '1000']));
        $user->transactions()->create($this->transactionData($this->category($user, 'Food', 'expense'), ['amount' => '400']));
        $other->transactions()->create($this->transactionData($this->category($other, 'Salary', 'income'), ['amount' => '77777']));

        $this->actingAs($user)->get('/reports')
            ->assertOk()
            ->assertSee('1,000.00')
            ->assertSee('400.00')
            ->assertSee('600.00')
            ->assertDontSee('77,777');
    }
}