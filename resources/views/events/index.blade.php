<h1>Events</h1>

@foreach ($events as $event)
    <h2>{{ $event->title }}</h2>
    <p>{{ $event->descripton }}</p>
    <p>{{ $event->city }}, {{ $event->starts_at }}</p>
@endforeach
