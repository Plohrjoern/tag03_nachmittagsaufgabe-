@props([
    'orte' => [],
    'fluesse' => []
])

<x-layout title="Orte und Flüsse">
    <h1>Orte</h1>

    @if(count($orte) > 3)
        <h2>Das wird eine lange Reise zu {{ count($orte) }} Orten</h2>
    @elseif(count($orte) == 0)
        <h2>Keine Reise geplant</h2>
    @else <h2> Reise zu {{ count($orte) }} Orten</h2>
    @endif

    <p>
    @foreach ($orte as $ort)
        {{ $ort }}@if(!$loop->last), @endif
    @endforeach
    </p>

    <h1>Flüsse</h1>
    @forelse ($fluesse as $fluss)
        <p>{{ $fluss }}</p>
    @empty
        <p>Keine Flüsse gefunden</p>
    @endforelse
</x-layout>


