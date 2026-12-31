<h1>Events</h1>

{{--voor elk event dat in de database staat--}}
@foreach ($events as $event)
    <h2>{{ $event->title }}</h2>
    <p>Categorie: {{ $event->category->name }}</p>
    <p>{{ $event->description }}</p>
    <p>{{ $event->city }}, {{ $event->starts_at }}</p>

{{--als de user na auth gecheckt wordt is dit de knop gelinkt aan de functie--}}
    @if ($event->user_id === auth()->id())
        <a href="/events/{{ $event->id }}/edit">Wijzigen</a>
        <form action="/events/{{ $event->id }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Verwijderen</button>
        </form>
    @endif
@endforeach
