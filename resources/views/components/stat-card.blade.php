@props(['label', 'value', 'note', 'icon'])

<article class="stat-card">
    <div class="stat-icon stat-icon-{{ $icon }}" aria-hidden="true">
        @if ($icon === 'book') ▤ @elseif ($icon === 'clock') ◷ @else ☆ @endif
    </div>
    <div class="stat-copy">
        <p>{{ $label }}</p>
        <strong>{{ $value }}</strong>
        <span>{{ $note }}</span>
    </div>
</article>
