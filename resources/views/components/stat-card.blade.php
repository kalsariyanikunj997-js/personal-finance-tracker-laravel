@props(['label', 'value', 'note' => null, 'tone' => 'neutral'])

<article class="stat-card stat-{{ $tone }}">
    <h2 class="stat-label">{{ $label }}</h2>
    <p class="stat-value">{{ $value }}</p>
    @if ($note)
        <p class="stat-note">{{ $note }}</p>
    @endif
</article>