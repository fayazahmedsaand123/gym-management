@props([
    'image',
    'eyebrow' => null,
    'title' => null,
    'text' => null,
])

<div class="module-hero mb-4" style="background-image: url('{{ $image }}')">
    <div class="module-hero-body">
        @if ($eyebrow)
            <div class="hero-eyebrow">{{ $eyebrow }}</div>
        @endif

        @if ($title)
            <h2 class="module-hero-title">{{ $title }}</h2>
        @endif

        @if ($text)
            <p class="module-hero-text">{{ $text }}</p>
        @endif

        @if (isset($slot) && ! $slot->isEmpty())
            <div class="module-hero-actions">{{ $slot }}</div>
        @endif
    </div>
</div>
