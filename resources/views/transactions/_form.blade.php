<input type="hidden" name="type" value="{{ $type }}">

<div class="field">
    <label for="amount">Amount (₹)</label>
    <input id="amount" name="amount" type="number" step="0.01" min="0.01"
           value="{{ old('amount', $transaction?->amount) }}" required inputmode="decimal">
    @error('amount') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label for="category_id">Category</label>
    <select id="category_id" name="category_id" required>
        <option value="">Choose a category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $transaction?->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label for="transaction_date">Date</label>
    <input id="transaction_date" name="transaction_date" type="date"
           value="{{ old('transaction_date', $transaction?->transaction_date?->toDateString() ?? now()->toDateString()) }}"
           max="{{ now()->toDateString() }}" required>
    @error('transaction_date') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label for="payment_method">Payment method</label>
    <select id="payment_method" name="payment_method" required>
        <option value="">Choose a method</option>
        @foreach ($paymentMethods as $method)
            <option value="{{ $method }}" @selected(old('payment_method', $transaction?->payment_method) === $method)>
                {{ $method }}
            </option>
        @endforeach
    </select>
    @error('payment_method') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label for="description">Notes (optional)</label>
    <textarea id="description" name="description" rows="3" maxlength="500">{{ old('description', $transaction?->description) }}</textarea>
    @error('description') <p class="error">{{ $message }}</p> @enderror
</div>