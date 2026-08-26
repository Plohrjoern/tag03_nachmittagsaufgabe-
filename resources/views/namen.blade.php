@props([
    'vorname' => [],
    'nachname' => []
])

<x-layout title="Testseite">
    @if ($vorname == 'Max')
        <p>Dies ist nicht der korrekte Name</p>

    @endif
    <h1>Vorname</h1>
    @foreach ($vornamen as $vor)
        <p>{{ $vor }}</p>
    @endforeach

    <h1>Nachname</h1>
    @forelse ($nachnamen as $nach)
        <p>{{ $nach }}</p>
    @empty
        <p>Keine Namen gefunden</p>
    @endforelse
</x-layout>
