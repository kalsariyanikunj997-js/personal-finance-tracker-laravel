@extends('layouts.dashboard')

@section('title', 'Rename category')

@section('content')
    <header class="page-header">
        <h1>Rename category</h1>
        <p class="muted">
            Type: <span class="badge badge-{{ $category->type }}">{{ ucfirst($category->type) }}</span>
            (the type cannot be changed)
        </p>
    </header>

    <div class="card form-card">
        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" maxlength="100" required>
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="inline-actions">
                <button class="btn" type="submit">Save name</button>
                <a href="{{ route('categories.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection