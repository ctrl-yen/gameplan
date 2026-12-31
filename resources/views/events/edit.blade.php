<h1>Event wijzigen</h1>

@foreach($errors->all() as $error)
    <p>{{ $error }}</p>
@endforeach

<form action="/events/{{ $event->id }}" method="POST">
    @csrf
    @method('PUT')

    <p>Titel: <input type="text" name="title" value="{{ $event->title }}"></p>
    <p>Beschrijving: <textarea name="description">{{ $event->description }}</textarea></p>
    <p>Stad: <input type="text" name="city" value="{{ $event->city }}"></p>
    <p>Datum en tijd: <input type="datetime-local" name="starts_at" value="{{ date('Y-m-d\TH:i', strtotime($event->starts_at)) }}"></p>
    <p>Categorie:
        <select name="category_id">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($event->category_id === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </p>

    <button type="submit">Opslaan</button>
</form>
