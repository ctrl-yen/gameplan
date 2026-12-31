<h1>Events</h1>

@foreach ($events as $event)
    <h2>{{ $event->title }}</h2>
    <p>Categorie: {{ $event->category->name }}</p>
    <p>{{ $event->description }}</p>
    <p>{{ $event->city }}, {{ $event->starts_at }}</p>

    @if ($event->user_id === auth()->id())
        <form action="/events/{{ $event->id }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Verwijderen</button>
        </form>
    @endif
@endforeach
