<h1>Events beheren</h1>

@foreach($events as $event)
    <p>{{ $event->title }}: {{ $event->is_active ? 'Aan' : 'Uit' }}</p>

    <form action="/admin/events/{{ $event->id }}/toggle" method="POST">
        @csrf
        <button type="submit">{{ $event->is_active ? 'Uitzetten' : 'Aanzetten' }}</button>
    </form>

@endforeach
