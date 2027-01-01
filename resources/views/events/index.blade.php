@auth
    <p>Ingelogd als {{ auth()->user()->name }}</p>
    <form action="/logout" method="POST">
        @csrf
        <button type="submit">Uitloggen</button>
    </form>
@else
    <a href="/login">Inloggen</a>
@endauth

<h1>Events</h1>

@if (session('error'))
    <p>{{ session('error') }}</p>
@endif

@auth
    <a href="/events/create">Nieuw event</a>
@endauth

@can('admin')
    <a href="/admin/events">Admin</a>
@endcan

{{--voor elk event dat in de database staat--}}
@foreach ($events as $event)
    <h2>{{ $event->title }}</h2>
    <p>Categorie: {{ $event->category->name }}</p>
    <p>{{ $event->description }}</p>
    <p>{{ $event->city }}, {{ $event->starts_at }}</p>

{{--    telt hoeveel aanmeldingen er zijn--}}
    <p>Aanmeldingen: {{ $event->users->count() }}</p>

{{--    checkt de gebruiker en laat twee knoppen zien, gelinkt aan de functies om bij te wonen en weer te verwijderen--}}
    @auth
        <form action="/events/{{ $event->id }}/join" method="POST">
            @csrf

            @if ($event->users->contains(auth()->id()))
                    @method('DELETE')
                    <button type="submit">Afmelden</button>
            @else
                    <button type="submit">Aanmelden</button>
            @endif
        </form>
    @endauth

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
