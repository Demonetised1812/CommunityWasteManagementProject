@props(['title', 'description'])

<div class="page-heading">
    <div>
        <h1>{{ $title }}</h1>
        <p>{{ $description }}</p>
    </div>

    @isset($actions)
        <div class="page-actions">{{ $actions }}</div>
    @endisset
</div>
