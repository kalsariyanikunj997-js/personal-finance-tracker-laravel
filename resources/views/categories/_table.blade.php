<section class="card table-card category-section">
    <h2 class="table-title">{{ $title }}</h2>

    @forelse ($categories as $category)
        @if ($loop->first)
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Transactions</th>
                        <th scope="col">Budgets</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
        @endif

                    <tr>
                        <td data-label="Name">{{ $category->name }}</td>
                        <td data-label="Transactions">{{ $category->transactions_count }}</td>
                        <td data-label="Budgets">{{ $category->budgets_count }}</td>
                        <td data-label="Actions" class="row-actions">
                            <a href="{{ route('categories.edit', $category) }}">Rename</a>
                            <a href="{{ route('categories.confirm-delete', $category) }}">Delete</a>
                        </td>
                    </tr>

        @if ($loop->last)
                </tbody>
            </table>
        @endif
    @empty
        <p class="muted">No categories yet.</p>
    @endforelse
</section>
