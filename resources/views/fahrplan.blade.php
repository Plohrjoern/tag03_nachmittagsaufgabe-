<x-layout>
    <h1>Abfahrten: Hannover-Nordstadt</h1>
    <ul>
        @forelse($abfahrten as $zug)
            <li>
                <span class="zeit">{{ $zug['time'] ?? $zug['scheduledDeparture'] ?? '' }}</span>
                <span class="linie">{{ $zug['train'] ?? '' }}</span>
                <span class="ziel">{{ $zug['destination'] ?? '' }}</span>

                @if(!empty($zug['delay']) || !empty($zug['delayDeparture']))
                    <span class="verspaetung"> -> +{{ $zug['delay'] ?? $zug['delayDeparture'] }} Min</span>
                @endif

                @if(!empty($zug['isCancelled']))
                    <span class="ausfall">-> Fahrt fällt aus</span>
                @endif
            </li>
        @empty
            <li>Aktuell keine Abfahrten verfügbar.</li>
        @endforelse
    </ul>
</x-layout>