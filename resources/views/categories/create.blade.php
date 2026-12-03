@extends('layouts.dashboard')

@section('title', 'Add category')

@section('content')
    <header class="page-header">
        <h1>Add category</h1>
        <p class="muted"><a href="{{ route('categories.index') }}">Back to categories</a></p>
    </header>

    <div class="card form-card">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf

            <div class="field">
                <label for="type">Type</label>
                <select id="type" name="type" required>
                    <option value="income" @selected(old('type', $type) === 'income')>Income</option>
                    <option value="expense" @selected(old('type', $type) === 'expense')>Expense</option>
                </select>
                @error('type') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="100" required>
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>

            <button class="btn" type="submit">Add category</button>
        </form>
    </div>
@endsection