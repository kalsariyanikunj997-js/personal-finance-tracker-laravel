<div class="field">
    <label for="category_id">Expense category</label>
    <select id="category_id" name="category_id" required>
        <option value="">Choose a category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $budget?->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label for="budget_month">Month</label>
    <input id="budget_month" name="budget_month" type="month"
           value="{{ old('budget_month') ? substr(old('budget_month'), 0, 7) : ($budget?->budget_month?->format('Y-m') ?? $month) }}"
           required>
    @error('budget_month') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label for="amount">Budget amount (₹)</label>
    <input id="amount" name="amount" type="number" step="0.01" min="0.01"
           value="{{ old('amount', $budget?->amount) }}" required inputmode="decimal">
    @error('amount') <p class="error">{{ $message }}</p> @enderror
</div>