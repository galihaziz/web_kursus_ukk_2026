@props(['eyebrow' => null, 'title', 'description' => null])

<div class="page-heading">
    @if ($eyebrow)
        <p class="eyebrow">{{ $eyebrow }}</p>
    @endif
    <h1>{{ $title }}</h1>
    @if ($description)
        <p class="page-description">{{ $description }}</p>
    @endif
</div>
