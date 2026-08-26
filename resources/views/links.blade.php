<x-layout title="Links">

    <h1> Meine Links </h1>

    <ul>
    @foreach ($links as $link)
        <li> {{ $link }} </li>
    @endforeach
    </ul>
</x-layout>